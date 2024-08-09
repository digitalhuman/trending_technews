<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class PostMastodon extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'post:mastodon {article_id} {access_token?} {base_url?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Post to Mastodon';

    protected string $access_token = "";
    protected string $endpoint = "";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->access_token = $this->argument("access_token");
        if(empty($this->access_token)){
            $this->access_token = config("services.mastodon.access_token") ?? "";
            \Log::info("No valid access_token for Mastodon found.");
        }
        $this->endpoint = $this->argument("base_url") ?? "";
        if(empty($this->endpoint)){
            $this->endpoint = config("services.mastodon.base_url") ?? "";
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
        if(empty($this->access_token)){
            $this->access_token = $this->argument("access_token");
            if(empty($this->access_token)){
                \Log::info("Missing access token");
                die();
            }
        }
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
                    "status" => "{$article->title} {$url} {$hashtags}",
                    "visibility" => "public"
                ];
                try
                {
                    $req = Http::withToken($this->access_token)
                        ->withHeaders([
                            "Content-Type" => "application/json",
                            "Idempotency-Key" => $article->signature
                        ])
                        ->post("{$this->endpoint}/api/v1/statuses", $params);

                    if(!$req->successful()) {
                        \Log::info($req->json());
                    }

                }catch(\Exception $err)
                {
                    \Log::info($err->getTraceAsString());
                }
            }else{
                \Log::info("Article niet gevonden.");
            }

        }

        return 0;
    }
}
