<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;

class WiredService extends BaseRSSService implements RSSServiceInterface
{
    /**
     * Read the feed and store them in $results
     * @param string $feed_url RSS feed
     * @return void
     */
    public function read(string $feed_url = "https://www.wired.com/feed/rss")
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
            //If article is in Category Security
            foreach ($item->category as $cat) {
                if (stristr((string)$cat, "security") || stristr((string)$cat, "hack") ||
                    stristr((string)$cat, "technology")) {

                    $record = [
                        "title" => (string)$item->title,
                        "description" => trim(strip_tags((string)$item->description)),
                        "created" => date("Y-m-d H:i:s", strtotime((string)$item->pubDate)),
                        "url" => (string)$item->link,
                        "signature" => hash("sha256", (string)$item->link),
                        "attachments" => []
                    ];
                    $namespaces = $item->getNameSpaces(true);
                    $media = $item->children($namespaces['media']);
                    if($media->thumbnail && $media->thumbnail->attributes()->count() > 0) {
                        $record["attachments"][] = (string)$media->thumbnail->attributes()["url"];
                    }
                    $this->results[] = $record;
                }
            }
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