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

    protected $access_token = "AQVgkUlN84oIdYLAHTtmPzLiIXRokFT3odSbt5PTcOZhozk_6r5HupJhik--JJEtqFY8ACS9IoTAPBgJo7E1ezx46BY81ptgbma9nnC9hGbKPvYaKe3E6fVwxhu1iRPuXLffc_WY8QsQz5URT2nIj75YFoA8vn8Oh2fnpVgBXsLii-B2TepRB7LUoY8jfRHNWBVp47DjB7eWAvJ5aiW_zVR_XJ1k76IMVlPtzejN615dANg8BDdgfxrjPZZbsZRSu6mIWCUB6_cMo5j-TpJGpklBrWk7yoIKvMh-KyXyl-werIUAWI_i5R4XsYJbs3iOzr0CrBW6UQDCo1vByO-hpXTloYvaIA";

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

                $params = [
                    "author" => "urn:li:person:{$this->urn}",
                    "lifecycleState" => "PUBLISHED",
                    "specificContent" => [
                        "com.linkedin.ugc.ShareContent" => [
                            "shareCommentary" => [
                                "text" => "{$article->title} {$hashtags}"
                            ],
                            "shareMediaCategory" => "ARTICLE",
                            "media" => [
                                [
                                    "status"=> "READY",
                                    //"description"=> [
                                    //    "text" => "{$article->description} {$hashtags}"
                                    //],
                                    "originalUrl" => "{$url}",
                                    //"title"=> [
                                    //    "text"=> "{$article->title}"
                                    //]
                                ]
                            ],
                        ],
                    ],
                    "visibility" => [
                        "com.linkedin.ugc.MemberNetworkVisibility" => "PUBLIC"
                    ]
                ];

                try {
                    $req = Http::withToken($this->access_token)
                        ->withHeaders([
                            "X-Restli-Protocol-Version" => "2.0.0"
                        ])
                        ->post("https://api.linkedin.com/v2/ugcPosts", $params);

                }catch(\Exception $err)
                {
                    //
                }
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
