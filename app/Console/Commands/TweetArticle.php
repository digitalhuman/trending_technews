<?php

namespace App\Console\Commands;

use App\Models\ApplicationAccessToken;
use App\Models\TrendingNews;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Noweh\TwitterApi\Client;
use TwitterAPIExchange;

class TweetArticle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'twitter:tweet_article {article_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tweet trending tech news article';

    protected $api_key = "";
    protected $api_secret = "";

    protected $redirect_uri = "";

    protected $client_id = "";
    protected $client_secret = "";

    protected $oauth_access_token = "";
    protected $oauth_access_secret = "";

    protected Client $client;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->client_id = config("services.twitter.client_id");
        $this->client_secret = config("services.twitter.client_secret");
        $this->redirect_uri = config("services.twitter.redirect_uri");
        $this->oauth_access_token = config("services.twitter.oauth_access_token");
        $this->oauth_access_secret = config("services.twitter.oauth_access_secret");
        $this->api_key = config("services.twitter.api_key");
        $this->api_secret = config("services.twitter.api_secret");
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $id = (int)$this->argument("article_id");
        if ($id > 0) {

            $article = TrendingNews::find($id);
            if (!empty($article)) {

                $url = route("show.nieuws.article", [
                    "year" => $article->published_at->format("Y"),
                    "month" => $article->published_at->format("m"),
                    "id" => $article->id,
                    "title" => rawurlencode(trim($article->slug))
                ]);

                $settings = [
                    "account_id" => "",
                    "access_token" => $this->oauth_access_token,
                    "access_token_secret" => $this->oauth_access_secret,
                    "consumer_key" => $this->api_key,
                    "consumer_secret" => $this->api_secret,
                    "bearer_token" => config("services.twitter.access_token") ?? "AAAAAAAAAAAAAAAAAAAAAMKwtAEAAAAAjuqvrp61xz3QKDK2RWE3D1dJmb8%3Dh6R4mvDBfFkoL22TDiHP9iEvIt2khVWYKUpeNaztyCbcuwXh6U"
                ];
                $this->client = new Client($settings);

                if(is_array($article->keywords)) {
                    $hashtags = array_map(function ($keyword) {
                        return "#{$keyword}";
                    }, $article->keywords);
                    $hashtags = join(" ", $hashtags)." #Trending #Tech #Nieuws";
                }else{
                    $hashtags = "#{$article->keywords}"." #Trending #Tech #Nieuws";
                }

                try
                {
                    $this->client->tweet()
                        ->create()
                        ->performRequest([
                            'text' => "{$article->title} {$url} {$hashtags}"
                        ]);

                }catch (\Exception $err)
                {
                    \Log::error($err->getMessage());
                }
            }
        }

        return 0;
    }
}
