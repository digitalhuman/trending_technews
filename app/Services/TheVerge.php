<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use Illuminate\Support\Facades\Http;

class TheVerge extends BaseRSSService implements RSSServiceInterface
{
    private array $images = [];


    /**
     * Read the feed and store them in $results
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "https://www.theverge.com/rss/index.xml")
    {
        $response = Http::get($feed_url);
        if ($response->successful()) {

            /** @var \SimpleXMLElement $xml */
            $xml = simplexml_load_string($response->body());
            $xml->registerXPathNamespace('ns', 'http://www.w3.org/2005/Atom');
            $list = $xml->xpath("/ns:feed/ns:entry");
            foreach ($list as $item) {
                $record = [
                    "title" => (string)$item->title,
                    "description" => trim(strip_tags((string)$item->content)),
                    "created" => date("Y-m-d H:i:s", strtotime((string)$item->published)),
                    "url" => (string)$item->id,
                    "signature" => hash("sha256", (string)$item->id),
                    "attachments" => []
                ];

                $this->getImages((string)$item->content);
                if(count($this->images) > 0){
                    foreach($this->images as $img){
                        $record["attachments"][] = $img;
                    }
                }

                $this->results[] = $record;
            }

            return $this;
        }else{
            \Log::info("Can't get RSS feed for ".__CLASS__);
        }
    }

    /**
     * Get images
     * @param string $content
     * @return void
     */
    private function getImages(string $content): void
    {
        $content = (string)$content;
        $dom = new \DOMDocument();

        libxml_use_internal_errors(true);
        $dom->loadHTML($content);
        libxml_clear_errors();

        $images = $dom->getElementsByTagName('img');
        foreach ($images as $img) {
            $this->images[] = $img->getAttribute("src");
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