<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;

class TheRecordService extends BaseRSSService implements RSSServiceInterface
{
    /**
     * Read the feed and store them in $results
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "https://therecord.media/feed")
    {
        //Load content
        /*
         *
         *
         * Blocked our IP.
         *
         *
         *
         */
        $content = $this->get_url($feed_url);
        if($content === false){
            \Log::error("Can't load The Record RSS feed.");

            dd("die");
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

            $attr_count = (int)$item->enclosure->attributes()->count();
            if ($attr_count > 0) {
                $type = (string)$item->enclosure->attributes()["type"];
                $url = (string)$item->enclosure->attributes()["url"];
                if (stristr($type, "image")) {
                    $record["attachments"][] = $url;
                }
            }
            dd($record);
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