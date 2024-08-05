<?php

namespace App\Traits;

use App\Models\TrendingNews;
use Illuminate\Support\Facades\Http;

trait RedditPost
{
    /**
     * Post article
     * @param TrendingNews|int $nieuws
     * @return bool
     */
    protected function postReddit(TrendingNews|int $nieuws): bool
    {
        $access_token = config("services.reddit.access_token") ?? "";
        $mod_hash = config("services.reddit.mod_hash") ?? "";

        if(is_numeric($nieuws)){
            $nieuws = TrendingNews::find($nieuws);
        }

        if(empty($nieuws)){
            return false;
        }

        $article = [
            $nieuws->title,
            substr($nieuws->description, 0, 250)."....",
            "**Tags:** ".join(", ", $nieuws->keywords),
            "[Lees meer op Trending Tech Nieuws]({$nieuws->perm_url})"
        ];

        $params = [
            "title" => $nieuws->title,
            "text" => join("\n\n", $article),
            "sr" => "technieuws",
            "kind" => "self",
            "uh" => $mod_hash
        ];

        //Post to Reddit
        $response = Http::withToken($access_token)
            ->withHeaders([
                "accept" => "application/json"
            ])
            ->asForm()
            ->post("https://oauth.reddit.com/api/submit", $params);

        if($response->json("success")){
            \Log::info("Successfully posted to Reddit r/technieuws");

            return true;
        }

        return false;
    }
}