<?php

namespace App\Console\Commands;

use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\GoogleIndexTrait;
use App\Traits\IndexNowTrait;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use App\Traits\CleanStringTrait;
use App\Traits\AskGPTTrait;
use App\Traits\GetGoogleTrendTrait;
use App\Traits\CheckTitleExistsTrait;

class GetGoogleTrends extends Command
{
    use CleanStringTrait;
    use AskGPTTrait;
    use GetGoogleTrendTrait;
    use CheckTitleExistsTrait;
    use GoogleIndexTrait;
    use IndexNowTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'google:trends';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get Google Trends';

    private array $remove_tekst = [];

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->remove_tekst = file(storage_path("remove_tekst.txt"));
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \Log::info("Getting the latest news.");

        $records = $this->getTrendUrl("https://trends.google.com/trends/api/realtimetrends?hl=en-US&tz=-120&cat=t&fi=0&fs=0&geo=NL&ri=300&rs=20&sort=0");
        if($records){

            $lucky_lot = rand(0, 5);

            for($i = 0; $i<10; $i++){
                $storyId = $records["trendingStoryIds"][$i];
                $story = $this->getTrendUrl("https://trends.google.com/trends/api/stories/{$storyId}?hl=en-US&tz=-120");
                if ($story) {
                    if (!$this->titleExists(trim($story["title"]))) {

                        $tekst = $story["title"] . "\r\n";
                        $widgets = current($story["widgets"]);
                        if (isset($widgets["articles"])) {

                            $recent_article = current($widgets["articles"]); //First is most recent
                            $pubTime = new \DateTime(
                                "{$recent_article["time"]}",
                                new \DateTimeZone("Europe/Amsterdam")
                            );
                            $images = [];
                            $bronnen = [];

                            //Check for existing items
                            $signature = hash("sha256", $recent_article["url"]);
                            $existing_item = TrendingNews::where("signature", $signature)->first();

                            if ($widgets && $recent_article && empty($existing_item)) {

                                //Prevent duplicates
                                if (ArticleSignatures::where("signature", $signature)->first() === null) {

                                    //Create tekst (for keywords)
                                    foreach ($widgets["articles"] as $article) {
                                        $tekst .= $article["title"] . "\r\n";
                                        if (!empty($article["imageUrl"])) {
                                            $images[] = $article["imageUrl"];
                                        }

                                        //Keep track
                                        ArticleSignatures::firstOrCreate([
                                            "url" => $article["url"],
                                            "signature" => hash("sha256", $article["url"])
                                        ]);

                                        $bronnen[] = $article["source"];
                                    }

                                    $str_keywords = $this->askChatGPT("Geef me de 5 belangrijkste SEO keywords uit deze tekst, comma gescheiden, en retourneer deze zonder extra toevoegingen: {$tekst}");
                                    $keywords = explode(", ", trim($str_keywords));
                                    $words = [];

                                    \Log::info("Keywords generated.");
                                    \Log::info($keywords);
                                    $obj = $this;
                                    if (count($keywords) > 0) {
                                        $words = array_map(function ($keyword) use ($obj) {
                                            return $obj->cleanString($keyword);
                                        }, $keywords);
                                    }
                                    \Log::info($signature);
                                    \Log::info($recent_article["url"]);
                                    \Log::info("Bronnen");
                                    \Log::info($bronnen);

                                    $titles = array_column($widgets["articles"], "title");
                                    $title = $this->askChatGPT("Choose the best, SEO friendly title, in Dutch, from these titles and return only 1 without added text: " . join("\n", $titles));
                                    if (strpos($title, "would be the") !== false) {
                                        \Log::info("Title: {$title}");
                                    }
                                    $description = $this->askChatGPT("Write an SEO friendly summary in Dutch from these titles: " . join("\n", $titles));

                                    if (!empty($title) && !empty($description)) {
                                        $news = TrendingNews::create([
                                            "title" => $this->cleanString($title),
                                            "description" => $description,
                                            "link" => $recent_article["url"],
                                            "published_at" => $pubTime->format("Y-m-d H:i:s"),
                                            "keywords" => (count($words) > 0 ? $words : $keywords[0]),
                                            "sources" => $bronnen,
                                            "img_urls" => $images,
                                            "signature" => $signature
                                        ]);
                                        if ($i === $lucky_lot) {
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
                                        }
                                    }
                                }
                            }
                        }
                    } // If title exists
                }
            }
        }

        \Log::info("FINISHED Getting the latest news. Generating new sitemap");

        Artisan::call("sitemap:create");

        return 0;
    }
}
