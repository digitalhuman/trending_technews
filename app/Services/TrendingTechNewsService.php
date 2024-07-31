<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

class TrendingTechNewsService extends BaseRSSService implements RSSServiceInterface
{
    /**
     * Read the feed and store them in $results
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "https://www.trendingtech.news/api/articles")
    {
        $response = Http::get($feed_url);
        if($response->successful()) {

            /** @var \SimpleXMLElement $xml */
            $xml = simplexml_load_string($response->body());
            $list = $xml->xpath("/rss/channel/item");
            foreach ($list as $item) {
                Artisan::call("article:write", [
                    "topic" => (string)$item->title
                ]);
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
        //Do nothing. We use new AI implementation
    }
}