<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\GetOGImageTag;

class TechWorldNews extends BaseRSSService implements RSSServiceInterface
{
    use GetOGImageTag;

    /**
     * Read the feed and store them in $results
     * @param string $feed_url RSS feed
     * @return void
     */
    public function read(string $feed_url = "https://www.technewsworld.com/rss-feed")
    {
        /** @var \SimpleXMLElement $xml */
        $xml = simplexml_load_string(file_get_contents($feed_url));
        $list = $xml->xpath("/rss/channel/item");
        foreach ($list as $item) {
            //If article is in Category Security

            $record = [
                "title" => (string)$item->title,
                "description" => trim(strip_tags((string)$item->description)),
                "created" => date("Y-m-d H:i:s", strtotime((string)$item->pubDate)),
                "url" => (string)$item->link,
                "signature" => hash("sha256", (string)$item->link),
                "attachments" => []
            ];

            $image = $this->getOgImage($item->link);

            //$record["attachments"][] = $url;
            $this->results[] = $record;
        }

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