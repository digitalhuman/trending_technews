<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
use App\Traits\IndexNowTrait;

class TheHackerNewsService extends BaseRSSService implements RSSServiceInterface
{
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
     * Read the feed and store them in $results
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "https://feeds.feedburner.com/TheHackersNews")
    {
        \Log::info("The Hacker News started");

        /** @var \SimpleXMLElement $xml */
        $xml = simplexml_load_string(file_get_contents($feed_url));
        $list = $xml->xpath("/rss/channel/item");
        foreach ($list as $item) {

            $record = [
                "title" => (string)$item->title,
                "description" => (string)$item->description,
                "created" => date("Y-m-d H:i:s", strtotime((string)$item->pubDate)),
                "url" => (string)$item->link,
                "signature" => hash("sha256", (string)$item->guid),
                "attachments" => []
            ];

            $attr_count = (int)$item->enclosure->attributes()->count();
            if ($attr_count > 0) {
                $type = (string)$item->enclosure->attributes()["type"];
                $url = (string)$item->enclosure->attributes()["url"];
                if (stristr($type, "image")) {
                    $record["attachments"][] = $url;
                }
            }
            $this->results[] = $record;
        }

        \Log::info("The Hacker News done!");

        return $this;
    }

    /**
     * @param string $url
     * @return string|null
     */
    private function getArticleSummary(string $url): ?string
    {
        $response = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
        ])
        ->get("{$url}?m=1");

        $message = "Lees dit artiekel en geef mij een korte samenvatting terug, in het Nederlands, zonder spel en grammatica fouten. Let op het correct gebruik van leestekens en hoofd- en kleine letters. Retourneer de samenvatting zonder extra tekst of toevoegingen. %s";
        $summary = $this->askChatGPT(
            sprintf($message, strip_tags($response->body()))
        );
        return trim(strip_tags($summary));
    }

    /**
     * Process data
     * @return void
     */
    public function process()
    {
        \Log::info("Processing The Hacker News");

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
                if(count($keywords) > 0){
                    $words = array_map(function($keyword)use($obj){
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
                $description = $this->getArticleSummary($article["url"]);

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

                    echo (string)$title."\r\n";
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

        \Log::info("Done processing The Hacker News");
    }
}