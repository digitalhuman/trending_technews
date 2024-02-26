<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\CheckTitleExistsTrait;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
use App\Traits\IndexNowTrait;

class TheHackerNewsService extends BaseRSSService implements RSSServiceInterface
{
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
                "url" => (string)$item->link."?m=1",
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
     * Process data
     * @return void
     */
    public function process()
    {
        parent::process();
    }
}