<?php

namespace App\Console\Commands;

use App\Models\ApplicationAccessToken;
use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\CheckTitleExistsTrait;
use App\Traits\GoogleIndexTrait;
use App\Traits\IndexNowTrait;
use App\Traits\PostToSocialMedia;
use App\Traits\RedditPost;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Noweh\TwitterApi\Client;
use TwitterAPIExchange;

class WriteArticle extends Command
{
    use GoogleIndexTrait;
    use IndexNowTrait;
    use PostToSocialMedia;
    use CheckTitleExistsTrait;
    use RedditPost;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'article:write {topic}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schrijf een nieuws artiekel over een specifiek onderwerp';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $topic = (string)$this->argument("topic");
        if(!empty($topic)) {

            $id = date("YmdHis");
            //Create storage
            @mkdir(storage_path("articles"));
            $article_path = storage_path("articles")."/{$id}-article.json";

            $exec_path = realpath(app_path()."/../")."/ai";
            chdir($exec_path);

            exec("touch {$article_path}");
            $command = sprintf("/bin/bash write_article.sh %s >> %s",
                escapeshellarg($topic),
                $article_path
            );
            exec($command, $output, $retval);

            if($retval !== 0){
                \Log::error("Can't execute write article command.");
                return $retval;
            }

            $json = file_get_contents($article_path);
            //@unlink($article_path);

            $article = json_decode($json, true);
            if(empty($article)){
                \Log::error("Invalid JSON response when writing/parsing news article.");
                return -1;
            }

            if(($news_article = $this->createArticle($article)) !== false){

                if(app()->environment(['local', 'staging'])){
                    //We don't post on staging or local
                    return 0;
                }

                $this->postReddit($news_article);

                $this->handleSocials($news_article);

                //Send to search engines
                $this->indexNow([$news_article]);
                $this->googleIndex($news_article);
            }
        }
    }

    /**
     * Publish news article
     * @param array $article
     * @return mixed
     */
    public function createArticle(array $article): mixed
    {
        $bronnen = [];
        $body = sprintf("%s\n\n%s\n\n%s\n\n%s",
            $article["inleiding"],
            $article["inhoud"],
            $article["achtergrond"],
            $article["conclusie"]
        );

        //Images
        $attachments = [];
        if(isset($article["attachments"]) && is_array($article["attachments"]) && count($article["attachments"]) > 0) {
            foreach ($article["attachments"] as $image) {
                try
                {
                    if(is_array($image)){
                        $image = array_values($image)[0];
                    }
                    //Test if image exists
                    $test = file_get_contents($image);
                    $attachments[] = $image;

                }catch (\Exception $err)
                {
                    //
                }
            }
        }

        //Sources
        if(is_array($article["bronnen"]) && count($article["bronnen"]) > 0) {
            foreach ($article["bronnen"] as $source) {
                $bronnen[] = $source["url"];
            }
        }else{
            \Log::error("Article niet geplaats ivm geen bronnen.");
            return false;
        }

        //Create and check title
        $title = $this->titleExists($article["titel"]);
        if($title === true){
            \Log::error("Er betaat al een artikel met deze titel {$article["titel"]}.");
            return false;
        }
        $news = TrendingNews::create([
            "title" => $title,
            "description" => $body,
            "sources" => $bronnen,
            "keywords" => (count($article["keywords"]) > 0 ? $article["keywords"] : ["TechNews"]),
            "published_at" => date("Y-m-d H:i:00"),
            "signature" => hash("sha256", $title),
            "img_urls" => $attachments
        ]);
        foreach ($article["bronnen"] as $source) {
            ArticleSignatures::firstOrCreate([
                "url" => $source["url"],
                "signature" => hash("sha256", $source["url"])
            ]);
        }

        return $news->id;
    }
}
