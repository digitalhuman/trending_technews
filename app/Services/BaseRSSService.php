<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\AskGPTTrait;
use App\Traits\CleanStringTrait;
use Illuminate\Support\Facades\Artisan;
use App\Traits\IndexNowTrait;

class BaseRSSService implements RSSServiceInterface
{
    use CleanStringTrait;
    use AskGPTTrait;
    use IndexNowTrait;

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

                //Create keywords
                $str_keywords = $this->askChatGPT(
                    sprintf($this->q_seo_keywords,
                        $this->end_tekst,
                        $article["description"]
                    )
                );
                $keywords = explode(", ", trim($str_keywords));
                $words = [];

                $obj = $this;
                if (count($keywords) > 0) {
                    $words = array_map(function ($keyword) use ($obj) {
                        return $obj->cleanString($keyword);
                    }, $keywords);
                }

                //Create title
                $title = $this->askChatGPT(
                    sprintf($this->q_seo_title,
                        $this->end_tekst,
                        $article["title"]
                    )
                );

                //Create description
                $description = $this->askChatGPT(
                    sprintf($this->q_seo_description,
                        $this->end_tekst,
                        $article["description"]
                    )
                );

                if (!empty($title) && !empty($description)) {
                    $news = TrendingNews::create([
                        "title" => ucfirst(strtolower($title)),
                        "description" => $description,
                        "sources" => [
                            $article["url"]
                        ],
                        "keywords" => (count($words) > 0 ? $words : $keywords[0]),
                        "published_at" => $article["created"],
                        "signature" => $article["signature"],
                        "img_urls" => ($article["attachments"] ?? [])
                    ]);

                    ArticleSignatures::firstOrCreate([
                        "url" => $article["url"],
                        "signature" => $article["signature"]
                    ]);

                    $articles[] = $news->id;

                    echo (string)$title . "\r\n";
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
}