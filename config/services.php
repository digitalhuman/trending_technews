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
        "client_id" =>   "283029684631081",
        "client_secret" => "5da14e5d730329034837d08e923a00e4",
        "client_token" => "91f5027ca377c4c273ebcba9aa0465a9",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/facebook/callback"
    ],
    'twitter' => [
        "oauth_access_token" => "1686649051125514240-pyX7uUkHmFoQw2rlgtVoUMclXXCojD",
        "oauth_access_secret" => "7QXmSdnz7RfQTQnq4JE0JsHabzFJh79XB847WKb3dlWAg",
        "api_key" => "rorPTgDG1cBBIUJuskwyfyRgN",
        "api_secret" => "5Xp3WwOjyPy9n09wv0ayDn0iKaEahzcylcWowTiv5Gy2JmYhzP",
        "client_id" => "U1NfVkU0clBkR2daYmNDRm9Pcy06MTpjaQ",
        "client_secret" => "l4dFCv8oTAPFWBRYoTy35tOWf0stl3uvQeb1Ome_QcpajLIhYU",
        "redirect_uri" => "https://www.trendingtech.news/oauth2/twitter/callback"
    ]

];
