<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\CustomNews;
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
        if(app()->environment("local")){
            $feed_url = "https://staging.trendingtech.news/api/articles";
        }
        $response = Http::get($feed_url);
        if($response->successful()) {

            /** @var \SimpleXMLElement $xml */
            $xml = simplexml_load_string($response->body());
            $list = $xml->xpath("/rss/channel/item");
            foreach ($list as $item) {

                Artisan::call("article:write", [
                    "topic" => (string)$item->title
                ]);

                //Remove article to prevent double content
                $this->removeArticle($item->link);
            }

            return $this;
        }else{
            \Log::info("Can't get RSS feed for ".__CLASS__);
        }
    }

    /**
     * Remove article after processing.
     * @param string $url
     * @return void
     */
    private function removeArticle(string $url): void
    {
        try
        {
            $url_parts = parse_url($url);
            if(is_array($url_parts) && isset($url_parts["path"])){
                if(preg_match("#\d#", $url_parts["path"], $result)){
                    $id = (int)$result[0];
                    $article = CustomNews::find($id);
                    if(!empty($article)){
                        $article->delete();
                    }
                }
            }else{
                \Log::info("Cant remove article: {$url}");
            }
        }catch (\Exception $err)
        {
            //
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