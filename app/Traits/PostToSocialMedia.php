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
        $mastodon_access_token = "7yV76WduUS59Xg1lKePC4y8yRZ6sPqP26Y91M9hqcRw"; //For Mastodon.cloud

        //Tweet
        Artisan::call("twitter:tweet_article", ["article_id" => $article_id]);
        //LinkedIN
        Artisan::call("post:linkedin", ["article_id" => $article_id]);
        //Facebook
        Artisan::call("post:facebook", ["article_id" => $article_id]);
        //Mastodon
        Artisan::call("post:mastodon", ["article_id" => $article_id]);
        //Mastodon
        Artisan::call("post:mastodon", ["article_id" => $article_id, "access_token" => $mastodon_access_token]);
    }
}