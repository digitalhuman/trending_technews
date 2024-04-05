<?php

namespace App\Jobs;

use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\AskGPTTrait;
use App\Traits\CheckTitleExistsTrait;
use App\Traits\GetCVEDetailsTrait;
use App\Traits\GoogleIndexTrait;
use App\Traits\IndexNowTrait;
use App\Traits\WriteArticleTrait;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;

class WriteCVEArticle implements ShouldQueue
{
    use AskGPTTrait;
    use GetCVEDetailsTrait;
    use WriteArticleTrait;
    use IndexNowTrait;
    use GoogleIndexTrait;
    use CheckTitleExistsTrait;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Run as long as it takes
     * @var int
     */
    public int $timeout = 0;

    /**
     * CVE id
     * @var string
     */
    private string $cve = "";

    /**
     * Don't post or index
     * @var bool
     */
    private bool $pretend = false;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(string $cve = "", bool $pretend = false)
    {
        $this->cve = $cve;
        if(empty(trim($cve))){
            exit;
        }
        $this->pretend = $pretend;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try
        {
            sleep(rand(1,3)); //Sleep 3/7 seconds prevent rate limit

            $details = $this->getCVEDetails($this->cve);
            if(stristr($details, "Unknown CVE ID") !== false) {
                \Log::info("Unknown. CVE {$this->cve}");
                return;
            }

            /** @var array $article */
            $new_article = $this->writeCVEArticle($details);
            if (!empty($new_article)) {

                $new_article["signature"] = hash("sha256", $new_article["title"]);
                $new_article["created"] = date("Y-m-d H:i");

                \Log::info("Article written: {$new_article["title"]}");

                //Only show what we created
                if($this->pretend === true)
                {
                    dd($new_article);
                }

                //Check if title exists
                $titleExists = $this->titleExists($new_article["title"]);

                if ($titleExists !== true && isset($new_article["body"])) {

                    $news = TrendingNews::create([
                        "title" => $titleExists,
                        "description" => $new_article["body"],
                        "sources" => [
                            "https://cve.mitre.org/cgi-bin/cvename.cgi?name={$this->cve}",
                            "https://nvd.nist.gov/vuln/detail/{$this->cve}",
                            "https://www.cvedetails.com/cve/{$this->cve}/"
                        ],
                        "keywords" => (count($new_article["keywords"]) > 0 ? $new_article["keywords"] : ["TechNews"]),
                        "published_at" => $new_article["created"],
                        "signature" => $new_article["signature"],
                        "img_urls" => ($new_article["attachments"] ?? [])
                    ]);
                    ArticleSignatures::firstOrCreate([
                        "url" => "https://nvd.nist.gov/vuln/detail/{$this->cve}",
                        "signature" => $new_article["signature"]
                    ]);
                    ArticleSignatures::firstOrCreate([
                        "url" => "https://www.cvedetails.com/cve/{$this->cve}/",
                        "signature" => $new_article["signature"]
                    ]);
                    ArticleSignatures::firstOrCreate([
                        "url" => "https://cve.mitre.org/cgi-bin/cvename.cgi?name={$this->cve}",
                        "signature" => $new_article["signature"]
                    ]);

                    //Test without posting or indexinf
                    if($this->pretend === false) {

                        //Tweet
                        Artisan::call("twitter:tweet_article", ["article_id" => $news->id]);
                        //LinkedIN
                        Artisan::call("post:linkedin", ["article_id" => $news->id]);
                        //Facebook
                        Artisan::call("post:facebook", ["article_id" => $news->id]);
                        //Mastodon
                        Artisan::call("post:mastodon", ["article_id" => $news->id]);

                        //Send to search engines
                        $this->indexNow($news->id);
                        $this->googleIndex($news->id);

                        Artisan::call("sitemap:create");
                    }
                }
            }else{
                \Log::info("Could not write article for CVE {$this->cve}");
            }

        }catch(\Exception $err)
        {
            \Log::error($err->getMessage());
            \Log::info($err->getTraceAsString());
            \Log::info("Processing FAILED for CVE {$this->cve}.");
        }

        \Log::info("Processing done for CVE {$this->cve}.");
    }
}
