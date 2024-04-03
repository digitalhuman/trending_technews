<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;

class DarkReadingService extends BaseRSSService implements RSSServiceInterface
{
    /**
     * Read the feed and store them in $results
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "https://www.darkreading.com/rss.xml")
    {
        $content = $this->get_url($feed_url);
        if($content === false) {
            \Log::error("Can't load RSS feed. " . __CLASS__);
            return $this;
        }

        /** @var \SimpleXMLElement $xml */
        $xml = simplexml_load_string($content);
        $list = $xml->xpath("/rss/channel/item");
        foreach ($list as $item) {
            $record = [
                "title" => (string)$item->title,
                "description" => trim(strip_tags((string)$item->description)),
                "created" => date("Y-m-d H:i:s", strtotime((string)$item->pubDate)),
                "url" => (string)$item->link,
                "signature" => hash("sha256", (string)$item->guid),
                "attachments" => []
            ];

            $media = $item->xpath("media:thumbnail/@url");
            if(!empty($media)) {
                $record["attachments"][] = (string)$media[0]->url;
            }
            $this->results[] = $record;
        }

        echo count($this->results)." articles found.";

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