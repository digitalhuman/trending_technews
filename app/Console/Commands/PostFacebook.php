<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class PostFacebook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'post:facebook {article_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Post to Facebook';

    protected string $access_token = "";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->access_token = config("services.facebook.access_token") ?? "";
        if(empty($this->access_token)){
            \Log::info("No valid access_token for Facebook found.");
            die();
        }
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

                if(is_array($article->keywords)) {
                    $hashtags = array_map(function ($keyword) {
                        return "#{$keyword}";
                    }, $article->keywords);
                    $hashtags = join(" ", $hashtags)." #Trending #News #Nieuws";
                }else{
                    $hashtags = "#{$article->keywords} #Trending #News #Nieuws";
                }

                //Post to facebook page
                $params = [
                    "message" => "{$article->title} {$hashtags}",
                    "link" => $url,
                    "published" => "true"
                ];
                try {
                    $req = Http::withToken($this->access_token)
                        ->withHeaders([
                            "Content-Type" => "application/json"
                        ])
                        ->post("https://graph.facebook.com/v19.0/219516037919235/feed", $params);

                }catch(\Exception $err)
                {
                    //
                }
            }

        }

        return 0;
    }
}
