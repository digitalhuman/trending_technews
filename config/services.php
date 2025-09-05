<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'facebook' => [
        "client_id" =>   "****",
        "client_secret" => "****",
        "client_token" => "****",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/facebook/callback",
        "access_token" => env("FB_PAGE_ACCESS_TOKEN")
    ],
    'twitter' => [
        "oauth_access_token" => "****",
        "oauth_access_secret" => "****",
        "api_key" => "****",
        "api_secret" => "****",
        "client_id" => "****",
        "client_secret" => "****",
        "redirect_uri" => "https://www.trendingtech.news/oauth2/twitter/callback",
        "access_token" => env('TWITTER_ACCESS_TOKEN')
    ],
    "mastodon" => [
        "base_url" => "https://mastodon.social",
        "client_id" => "****",
        "client_secret" => "****",
        "toegangs_code" => "****",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("MASTODON_ACCESS_TOKEN", "****")
    ],
    "infosec_exchange" => [
        "base_url" => "https://infosec.exchange",
        "client_id" => "****",
        "client_secret" => "****",
        "toegangs_code" => "****",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("MASTODON_ACCESS_TOKEN")
    ],
    "newsmast" => [
        "base_url" => "https://newsmast.social",
        "client_id" => "****",
        "client_secret" => "****",
        "toegangs_code" => "****",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("NEWSMAST_ACCESS_TOKEN", "****")
    ],
    "mastodon_nl" => [
        "base_url" => "https://mastodon.nl",
        "client_id" => "****",
        "client_secret" => "****",
        "toegangs_code" => "****",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("MASTODONNL_ACCESS_TOKEN", "****")
    ],
    "linkedin" => [
        "access_token" => env("LI_ACCESS_TOKEN", "")
    ],
    "reddit" => [
        "base_url" => "https://www.reddit.com/api/v1",
        "client_id" => "****",
        "client_secret" => "****",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/reddit/callback",
        "mod_hash" => "****",
        "access_token" => "****"
    ]

];
