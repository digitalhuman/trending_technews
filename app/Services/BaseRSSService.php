<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\AskGPTTrait;
use App\Traits\CheckTitleExistsTrait;
use App\Traits\CleanStringTrait;
use Illuminate\Support\Facades\Artisan;
use App\Traits\IndexNowTrait;
use Illuminate\Support\Facades\Http;

class BaseRSSService implements RSSServiceInterface
{
    use CleanStringTrait;
    use AskGPTTrait;
    use IndexNowTrait;
    use CheckTitleExistsTrait;

    /**
     * Ask for SEO keywords
     * @var string
     */
    private string $q_seo_keywords = "Geef me de 5 belangrijkste unieke SEO sleutelwoorden uit de volgende tekst, comma gescheiden %s: %s";

    private string $q_seo_title = "Schrijf een SEO vriendelijke titel in het Nederlands, voor de volgende tekst, letop spel- en grammatica fouten %s: %s";

    private string $q_seo_description = "Herschrijf de volgende tekst in het Nederlands, letop spel- en grammatica fouten, zorg ervoor dat er ook een introductie one-liner bij zit, %s: %s";

    private string $end_tekst = "en retourneer het antwoord zonder extra text of andere toevoegingen";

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
     * Process the data
     * @return void
     */
    public function process()
    {
        $articles = [];

        foreach ($this->results as $article) {

            $existing_item = TrendingNews::where("signature", $article["signature"])
                ->first();

            if (empty($existing_item) || $existing_item->exists === false) {

                sleep(rand(3,7)); //Sleep 3/7 seconds prevent rate limit

                /** @var array $article */
                $new_article = $this->writeArticle($article["url"]);
                if (!empty($new_article)) {

                    \Log::info("Article written: {$new_article["title"]}");

                    //Check if title exists
                    $titleExists = $this->titleExists($new_article["title"]);

                    if ($titleExists !== true && isset($new_article["body"])) {
                        $news = TrendingNews::create([
                            "title" => $titleExists,
                            "description" => $new_article["body"],
                            "sources" => [
                                $article["url"]
                            ],
                            "keywords" => (count($new_article["keywords"]) > 0 ? $new_article["keywords"] : ["TechNews"]),
                            "published_at" => $article["created"],
                            "signature" => $article["signature"],
                            "img_urls" => ($article["attachments"] ?? [])
                        ]);

                        ArticleSignatures::firstOrCreate([
                            "url" => $article["url"],
                            "signature" => $article["signature"]
                        ]);

                        $articles[] = $news->id;

                        echo (string)$titleExists . "\r\n";
                    }
                }
            }
        }//End foreach

        if (count($articles) > 0) {
            $lucky_lot = rand(0, count($articles));
            //Tweet
            Artisan::call("twitter:tweet_article", ["article_id" => $articles[$lucky_lot]]);
            //LinkedIN
            Artisan::call("post:linkedin", ["article_id" => $articles[$lucky_lot]]);

            //Send to search engines
            $this->indexNow($articles[$lucky_lot]);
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
     * Write article and return title, body, keywords
     * @param string $link
     * @return array|null
     */
    public function writeArticle(string $link): ?array
    {
        \Log::info("Writing article for {$link}");

        $article = $this->getArticleByUrl($link);

        $question = "Schrijf een korte samenvatting van het volgende artiekel in het Nederlands. ";
        $question .= "Denk aan het correct gebruiken van hoofdletters, kleine letters en leestekens. ";
        $question .= "De samenvatting moet SEO vriendelijk zijn en bedenk er direct een goede title. Geef me ook 5 unieke SEO keywords terug. ";
        $question .= "Geef je response terug als een JSON, zonder verdere tekst of andere toevoegingen. Gebruik ";
        $question .= "de volgende keys in de JSON structuur: title, body, keywords. Hier is het artiekel: %s";

        $result = $this->askChatGPT(
            sprintf($question, $article)
        );
        $clean_result = str_replace(['```json', '```'], "", $result);

        return json_decode($clean_result, true);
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
            return strip_tags(htmlentities($response->body(), ENT_QUOTES, 'utf-8'));
        }

        return false;
    }
}