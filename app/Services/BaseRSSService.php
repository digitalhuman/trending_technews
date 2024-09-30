<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\AskGPTTrait;
use App\Traits\CheckTitleExistsTrait;
use App\Traits\CleanStringTrait;
use App\Traits\DetectHandleCVE;
use App\Traits\GetOGImageTag;
use App\Traits\GoogleIndexTrait;
use App\Traits\PostToSocialMedia;
use App\Traits\RedditPost;
use App\Traits\IndexNowTrait;
use Illuminate\Support\Facades\Http;
use App\Traits\WriteArticleTraitV2;

class BaseRSSService implements RSSServiceInterface
{
    use CleanStringTrait;
    use AskGPTTrait;
    use IndexNowTrait;
    use CheckTitleExistsTrait;
    use GoogleIndexTrait;
    use DetectHandleCVE;
    use GetOGImageTag;
    use PostToSocialMedia;
    use RedditPost;
    use WriteArticleTraitV2;

    /**
     * Store feed results
     * @var array
     */
    public array $results = [];

    public function __construct()
    {
        $this->remove_tekst = file(storage_path("remove_tekst.txt"));
    }

    /**
     * Get URL and return results or false.
     * @param string $url
     * @return false|string
     */
    public function get_url(string $url): false|string
    {
        $response = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
        ])->get($url);
        if($response->successful()){
            return $response->body();
        }

        return false;
    }

    /**
     * Process the data
     * @return void
     */
    public function process()
    {
        $articles = [];

        foreach ($this->results as $article) {

            //Check signature here because of Google Trends
            $existing_item = TrendingNews::where("signature", $article["signature"])
                ->first();

            if (empty($existing_item) || $existing_item->exists === false) {

                sleep(rand(1,3)); //Sleep 3/7 seconds prevent rate limit

                //Get the source article
                $source_article = $this->getArticleByUrl($article["url"]);

                /** @var array $article */
                $new_article = $this->writeArticle($source_article);
                if (!empty($new_article) && is_array($new_article) && isset($new_article["titel"])) {

                    \Log::info("Article written: {$new_article["titel"]}");

                    //Check if title exists
                    $titleExists = $this->titleExists($new_article["titel"]);

                    $body = sprintf("%s\n\n%s\n\n%s\n\n%s",
                        $new_article["inleiding"],
                        $new_article["inhoud"],
                        $new_article["achtergrond"],
                        $new_article["conclusie"]
                    );

                    if ($titleExists !== true && !empty($body)) {

                        //Handles CVE detection and write article
                        if(!$this->handleCVE($body)){
                            $this->handleCVE($titleExists);
                        }

                        //Combine sources or single source
                        $sources = [$article["url"]];
                        if(isset($article["bronnen"]) && is_array($article["bronnen"])){
                            foreach ($article["bronnen"] as $source) {
                                $sources[] = $source["url"];
                            }
                        }

                        //Replace P tags
                        /* volgens mij nu onnodig.
                        $plain_body = str_replace([
                            "<p>",
                            "</p>"
                        ],[
                            "",
                            "\r\n\r\n"
                        ], $new_article["body"]);
                        */

                        $news = TrendingNews::create([
                            "title" => $titleExists,
                            "description" => $body,
                            "sources" => array_unique($sources),
                            "keywords" => (count($new_article["keywords"]) > 0 ? $new_article["keywords"] : ["TechNews"]),
                            "published_at" => $article["created"],
                            "signature" => $article["signature"],
                            "img_urls" => ($article["attachments"] ?? [])
                        ]);

                        foreach ($sources as $source) {
                            ArticleSignatures::firstOrCreate([
                                "url" => $source,
                                "signature" => hash("sha256", $source)
                            ]);
                        }

                        $articles[] = $news->id;

                        echo (string)$titleExists . "\r\n";
                    }
                }
            }else{
                \Log::info($article["title"]." | already exists. Source url: {$article["url"]}");
            }
        }//End foreach

        if (count($articles) > 0) {

            if(app()->environment(['local', 'staging'])){
                //We don't post on staging or local
                return 0;
            }

            $lucky_lot = rand(0, count($articles)-1);

            $this->handleSocials($articles[$lucky_lot]);

            //Send to search engines
            $this->indexNow($articles);
            $this->googleIndex($articles[$lucky_lot]);

            $this->postReddit($articles[$lucky_lot]);
        }
    }

    /**
     * Read the RSS feed
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "")
    {
        //implemented in extended class
    }

    /**
     * Get article by url
     * @param string $url
     * @return false|string
     */
    private function getArticleByUrl(string $url): false|string
    {
        $response = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
        ])
            ->get($url);
        if($response->successful()){

            $html_body = $this->cleanHtmlBody($response->body());

            //Grab only the <body> element to save data
            if(preg_match('/<body[^>]*>(.*?)<\/body>/is', $html_body, $matches)) {
                return trim(strip_tags((string)$matches[0]));
            }

            return strip_tags($html_body);
        }

        return false;
    }

    /**
     * Clean and fix HTML body
     * @param string $html
     * @return string
     */
    private function cleanHtmlBody(string $html = "")
    {
        $tidy_config = array(
            'output-xhtml' => true, // Zet de output om naar XML
            'input-xml' => false, // Gaat ervan uit dat de input HTML is
            'add-xml-decl' => true, // Voegt XML-declaratie toe aan het begin
            'indent' => true, // Netjes inspringen voor leesbaarheid
            'wrap' => 0 // Voorkomt wrapping om de leesbaarheid te verbeteren,
        );

        $tidy = new \Tidy();
        $tidy->parseString(
            $html,
            $tidy_config,
            'utf8'
        );
        $tidy->cleanRepair();
        return tidy_get_output($tidy);
    }

    public function readOnly(string $feed_url = "")
    {
        // TODO: Implement readOnly() method.
    }
}