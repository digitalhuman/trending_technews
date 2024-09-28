<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ContentAPI extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bing:content_submit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bing Content API submission';

    /**
     * Bing Webmaster API key
     * @var string
     */
    protected string $api_key = "74b34cd2383149b2a0de5a42fd83d6dd";

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        \Log::info("Webmasters Content API start");

        $submit_urls = [];
        $articles = TrendingNews::orderBy("created_at", "DESC")
                ->orderBy("views", "DESC")
                ->take(5);
        foreach ($articles as $article) {
            //Creer jaar/maand land url
            $submit_urls[] = route("show.nieuws.article", [
                "year" => $article->published_at->format("Y"),
                "month" => $article->published_at->format("m"),
                "id" => $article->id,
                "title" => rawurlencode(trim($article->slug))
            ]);
        }

        $post = [
            "host" => "https://www.trendingtech.news",
            "urlList" => $submit_urls
        ];
        $response = Http::withHeaders([
                "Content-Type" => "application/json"
            ])
            ->post("https://ssl.bing.com/webmaster/api.svc/json/SubmitUrlbatch?apikey={$this->api_key}", $post);

        if(!$response->successful()){
            \Log::error("Can't index urls with Webmasters Content API.");
            \Log::error($response->status());
        }

        return 0;
    }
}
