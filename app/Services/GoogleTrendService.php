<?php

namespace App\Services;

use App\Interfaces\RSSServiceInterface;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\CheckTitleExistsTrait;
use App\Traits\CleanStringTrait;
use App\Traits\GetGoogleTrendTrait;

class GoogleTrendService extends BaseRSSService implements RSSServiceInterface
{
    use CheckTitleExistsTrait;
    use GetGoogleTrendTrait;
    use CleanStringTrait;

    /**
     * Read the feed and store them in $results
     * @param string $feed_url
     * @return void
     */
    public function read(string $feed_url = "https://trends.google.com/trends/api/realtimetrends?hl=en-US&tz=-120&cat=t&fi=0&fs=0&geo=NL&ri=300&rs=20&sort=0")
    {
        $max = 10;
        $records = $this->getTrendUrl($feed_url);
        if(is_array($records) && count($records) > 0) {

            for ($i = 0; $i < count($records); $i++) {
                $storyId = $records["trendingStoryIds"][$i];
                $story = $this->getTrendUrl("https://trends.google.com/trends/api/stories/{$storyId}?hl=en-US&tz=-120");
                if ($story) {

                    if (!$this->titleExists(trim($story["title"]))) {

                        $articles = current($story["widgets"]);
                        if (isset($articles["articles"])) {

                            $recent_article = current($articles["articles"]); //First is most recent
                            $pubTime = new \DateTime(
                                "{$recent_article["time"]}",
                                new \DateTimeZone("Europe/Amsterdam")
                            );

                            //Get all sources and images from all articles
                            list($images, $sources) = $this->getImagesAndSources($articles);

                            $record = [
                                "title" => $this->cleanString($story["title"]),
                                "description" => "",
                                "created" => $pubTime->format("Y-m-d H:i:s"),
                                "url" => (string)$recent_article["url"],
                                "signature" => hash("sha256", $recent_article["url"]),
                                "attachments" => $images,
                                "sources" => $sources
                            ];

                            $this->results[] = $record;

                            die($this->results);

                            //Max records
                            if($i === count($this->results) || $i === $max){
                                break;
                            }
                        }
                    }
                }
            } // End for

        }//End is_array

        die("Die");
        return $this;
    }

    /**
     * Get all images and sources
     * @param $articles
     * @return array[]
     */
    private function getImagesAndSources($articles): array
    {
        $images = [];
        $sources = [];
        foreach ($articles as $article) {
            if (!empty($article["imageUrl"])) {
                $images[] = $article["imageUrl"];
            }
            if(!empty($article["source"])) {
                $sources[] = $article["source"];
            }

            //Keep track of all articles to prevent duplicates
            ArticleSignatures::firstOrCreate([
                "url" => $article["url"],
                "signature" => hash("sha256", $article["url"])
            ]);
        }
        return [$images, $sources];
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