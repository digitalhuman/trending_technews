<?php

namespace App\Traits;

use Illuminate\Support\Facades\Artisan;

trait PostToSocialMedia
{
    /**
     * Handle Social Posting
     * @param int $article_id
     * @return void
     */
    public function handleSocials(int $article_id = 0): void
    {
        //Tweet
        Artisan::call("twitter:tweet_article", ["article_id" => $article_id]);
        //LinkedIN
        Artisan::call("post:linkedin", ["article_id" => $article_id]);
        //Facebook
        Artisan::call("post:facebook", ["article_id" => $article_id]);
        //Mastodon
        Artisan::call("post:mastodon", [
            "article_id" => $article_id,
            "access_token" => "****", //For Mastodon.social
            "base_url" => "https://mastodon.social"
        ]);
        //Mastodon Mastodon.cloud
        $mastodon_access_token = "****"; //For Mastodon.cloud
        Artisan::call("post:mastodon", [
            "article_id" => $article_id,
            "access_token" => $mastodon_access_token,
            "base_url" => "https://mastodon.cloud"
        ]);
        //Mastodon InfoSec.exchange
        $mastodon_access_token = "****"; //For InfoSec.exchange
        Artisan::call("post:mastodon", [
            "article_id" => $article_id,
            "access_token" => $mastodon_access_token,
            "base_url" => "https://infosec.exchange"
        ]);
        $newsmast_access_token = "****"; //Newsmast.social
        Artisan::call("post:mastodon", [
            "article_id" => $article_id,
            "access_token" => $newsmast_access_token,
            "base_url" => "https://newsmast.social"
        ]);
        $mastodonnl_access_token = "****"; //mastodon.nl
        Artisan::call("post:mastodon", [
            "article_id" => $article_id,
            "access_token" => $mastodonnl_access_token,
            "base_url" => "https://mastodon.nl"
        ]);
    }
}