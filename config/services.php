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
        "client_id" =>   "1456971698579399",
        "client_secret" => "340b56b3414aa43cfebcf63abaa67971",
        "client_token" => "6b197f2c25c2e66b9c9be97cda99bbc2",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/facebook/callback",
        "access_token" => env("FB_PAGE_ACCESS_TOKEN")
    ],
    'twitter' => [
        "oauth_access_token" => "1686649051125514240-pyX7uUkHmFoQw2rlgtVoUMclXXCojD",
        "oauth_access_secret" => "7QXmSdnz7RfQTQnq4JE0JsHabzFJh79XB847WKb3dlWAg",
        "api_key" => "rorPTgDG1cBBIUJuskwyfyRgN",
        "api_secret" => "5Xp3WwOjyPy9n09wv0ayDn0iKaEahzcylcWowTiv5Gy2JmYhzP",
        "client_id" => "U1NfVkU0clBkR2daYmNDRm9Pcy06MTpjaQ",
        "client_secret" => "l4dFCv8oTAPFWBRYoTy35tOWf0stl3uvQeb1Ome_QcpajLIhYU",
        "redirect_uri" => "https://www.trendingtech.news/oauth2/twitter/callback"
    ],
    "mastodon" => [
        "base_url" => "https://mastodon.social",
        "client_id" => "dsdaBkKZptDCS2r8xg3XYnlELUGC-abLZVmBJvtCg6M",
        "client_secret" => "d9jeDNciNNoMP-7z37vTG46MCYaTXBsZ2BYTwhg2CxQ",
        "toegangs_code" => "YlOym9SasX-GlUNDVnIUeD8FQcBJu3ifAwxXVIyk4Rk",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("MASTODON_ACCESS_TOKEN", "YlOym9SasX-GlUNDVnIUeD8FQcBJu3ifAwxXVIyk4Rk")
    ]

];
