<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use Illuminate\Support\Facades\Http;

class TrendingTechNewsService extends BaseRSSService implements RSSServiceInterface
{
    /**
     * Read the feed and store them in $results
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "https://staging.trendingtech.news/api/articles")
    {
        $response = Http::get($feed_url);
        if($response->successful()) {

            /** @var \SimpleXMLElement $xml */
            $xml = simplexml_load_string($response->body());
            $list = $xml->xpath("/rss/channel/item");
            foreach ($list as $item) {
                $record = [
                    "title" => (string)$item->title,
                    "description" => trim(strip_tags((string)$item->description)),
                    "created" => date("Y-m-d H:i:s", strtotime((string)$item->pubDate)),
                    "url" => (string)$item->link,
                    "signature" => hash("sha256", (string)$item->link),
                    "attachments" => []
                ];

                /*
                $attr_count = (int)$item->enclosure->attributes()->count();
                if ($attr_count > 0) {
                    $type = (string)$item->enclosure->attributes()["type"];
                    $url = (string)$item->enclosure->attributes()["url"];
                    if (stristr($type, "image")) {
                        $record["attachments"][] = $url;
                    }
                }
                */
                $this->results[] = $record;
            }

            return $this;
        }else{
            \Log::info("Can't get RSS feed for ".__CLASS__);
        }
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