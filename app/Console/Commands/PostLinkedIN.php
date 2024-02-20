<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class PostLinkedIN extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'post:linkedin {article_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Post to LinkedIN';

    protected $access_token = "AQX5pySGAKpc9JGWr2R6jRQ5-qVH12yHWgyQIgg-_HybRhttknSMcErHtPuPH_-KrLtIKISOdnIiEcWeoQYwP1cf6oPPyjEcXgmtG7asqvk5QgHHSzfVA4VujJQsFnCshIr2ZkgWWMpXmDyInGTnrFxHYJ2h9KvV6BoQi5jmNBZSmrT0clZiGTQRS8gES7Dsop-O1lby1Rz_-TSOcJYDC7sF5F9nJY8_foBT0Tkpo6GysBYc0Cp7o3MVsZuCeoj0Hgs4cyxdCkiIrf7jDj5rfsL8Ti9ziZXbHocAQtf78EVYKqeIfPTTCawG7yaPoVIIPgGRuUSQ11ItowqQQXuvBO71CjbXBQ";

    protected $urn = "S3LA0Owzn1";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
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
                    "title" => rawurlencode(trim($article->title))
                ]);

                if(is_array($article->keywords)) {
                    $hashtags = array_map(function ($keyword) {
                        return "#{$keyword}";
                    }, $article->keywords);
                    $hashtags = join(" ", $hashtags)." #Trending #News #Nieuws";
                }else{
                    $hashtags = "#{$article->keywords} #Trending #News #Nieuws";
                }

                $params = [
                    "author" => "urn:li:person:{$this->urn}",
                    "lifecycleState" => "PUBLISHED",
                    "specificContent" => [
                        "com.linkedin.ugc.ShareContent" => [
                            "shareCommentary" => [
                                "text" => "{$article->title} $url {$hashtags}"
                            ],
                            "shareMediaCategory" => "ARTICLE",
                            "media" => [
                                [
                                    "status"=> "READY",
                                    "description"=> [
                                        "text" => "{$article->description} {$hashtags}"
                                    ],
                                    "originalUrl"=> $url,
                                    "title"=> [
                                        "text"=> "$article->title"
                                    ]
                                ]
                            ],
                        ],
                    ],
                    "visibility" => [
                        "com.linkedin.ugc.MemberNetworkVisibility" => "PUBLIC"
                    ]
                ];


                $req = Http::withToken($this->access_token)
                    ->withHeaders([
                        "X-Restli-Protocol-Version" => "2.0.0"
                    ])
                    ->post("https://api.linkedin.com/v2/ugcPosts", $params);
            }

        }

        return 0;
    }

    /**
     * Return user profile
     * @return array|null
     */
    private function getProfile(): ?array
    {
        $req = Http::withToken($this->access_token)
            ->get("https://api.linkedin.com/v2/me");
        if($req->successful()){
            return $req->json();
        }

        return null;
    }
}
