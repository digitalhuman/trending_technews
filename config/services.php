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
        "oauth_access_token" => "1686649051125514240-Dmi6AuYeAPyOnoDoeKKPUtCctVJ7yZ",
        "oauth_access_secret" => "09k9Anv3lBEZTwUDobpMyk79jfwDKeZiv7INVs8KZvOpY",
        "api_key" => "QCavtYrJCMBVJUVx4OXbMKRjd",
        "api_secret" => "ovtyAqewzDeEL0h4P3sXDgDeB9kRRt3YPGymMgfFLyK6eL8ysa",
        "client_id" => "Vm5DaW80Mk1OeXRnZlZkT1ZEU0Q6MTpjaQ",
        "client_secret" => "sVGt1SgmPj-0hlAP3TATPfIoI7lj9XNXkx_hFkwdQ5xk8AOsbK",
        "redirect_uri" => "https://www.trendingtech.news/oauth2/twitter/callback",
        "access_token" => env('TWITTER_ACCESS_TOKEN')
    ],
    "mastodon" => [
        "base_url" => "https://mastodon.social",
        "client_id" => "dsdaBkKZptDCS2r8xg3XYnlELUGC-abLZVmBJvtCg6M",
        "client_secret" => "d9jeDNciNNoMP-7z37vTG46MCYaTXBsZ2BYTwhg2CxQ",
        "toegangs_code" => "YlOym9SasX-GlUNDVnIUeD8FQcBJu3ifAwxXVIyk4Rk",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("MASTODON_ACCESS_TOKEN", "YlOym9SasX-GlUNDVnIUeD8FQcBJu3ifAwxXVIyk4Rk")
    ],
    "infosec_exchange" => [
        "base_url" => "https://infosec.exchange",
        "client_id" => "D2vbCqyvcam1p-1jwdA96mefKt1Wu8iGpl4-Q2mnoxM",
        "client_secret" => "diN1wzFb4xy8N6UmOMQjm6N1bu0W1OtHO5_Q9TvNaRU",
        "toegangs_code" => "M_Kk9v6VV_2KiAVrCTwQkkMtn5YzuJV0V9AL0xDwhqw",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("MASTODON_ACCESS_TOKEN")
    ],
    "newsmast" => [
        "base_url" => "https://newsmast.social",
        "client_id" => "5sArojRu5wVMgWyr06ysuG_kaOnVRZ4iRqugleqmUYM",
        "client_secret" => "rxig5pSwYVvza5lkFvjG9wjKKYDeFrwZYgSpJVxxTbg",
        "toegangs_code" => "DfQ5ZTa2xV9XwzW5fi8z7HTmhWyIElaqPNTT9XsFmJ4",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("NEWSMAST_ACCESS_TOKEN", "DfQ5ZTa2xV9XwzW5fi8z7HTmhWyIElaqPNTT9XsFmJ4")
    ],
    "mastodon_nl" => [
        "base_url" => "https://mastodon.nl",
        "client_id" => "mA7etVn-pDvYjHyQCdoESdnBcZHn8anEJehpp_-COfE",
        "client_secret" => "u4tKS8yLxkn5EeAkYK0Wg9Kf37yzPBIfDdRH4He3_mM",
        "toegangs_code" => "HAJddPo8ZsRpOoo8m_C_bdCh4_LMB3ETsukGB868Uqw",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/mastodon/callback",
        "access_token" => env("MASTODONNL_ACCESS_TOKEN", "HAJddPo8ZsRpOoo8m_C_bdCh4_LMB3ETsukGB868Uqw")
    ],
    "linkedin" => [
        "access_token" => env("LI_ACCESS_TOKEN", "")
    ],
    "reddit" => [
        "base_url" => "https://www.reddit.com/api/v1",
        "client_id" => "W_8W9LCTo70rcKCdI0rINA",
        "client_secret" => "gaDJitvQbb7ZpVg3q8HttOFp6zvy4w",
        "redirect_uri" => "https://staging.trendingtech.news/oauth2/reddit/callback",
        "mod_hash" => "q8k0uvo5l245dcc36ee56a0db74d0a9c6d8dee6e991c450409",
        "access_token" => "eyJhbGciOiJSUzI1NiIsImtpZCI6IlNIQTI1NjpzS3dsMnlsV0VtMjVmcXhwTU40cWY4MXE2OWFFdWFyMnpLMUdhVGxjdWNZIiwidHlwIjoiSldUIn0.eyJzdWIiOiJ1c2VyIiwiZXhwIjoxNzIyOTQ1MDI3LjIzOTUwMiwiaWF0IjoxNzIyODU4NjI3LjIzOTUwMiwianRpIjoiQnhCR3ItckRmbEdsbmVjQm5oWFZRS0MyQnQ5NWNBIiwiY2lkIjoiV184VzlMQ1RvNzByY0tDZEkwcklOQSIsImxpZCI6InQyXzE2MHozNWtveTIiLCJhaWQiOiJ0Ml8xNjB6MzVrb3kyIiwibGNhIjoxNzIyODU0NjE3NjU0LCJzY3AiOiJlSnlLVmlvdVRjck5MRkdLQlFRQUFQX19FNk1Ea1EiLCJyY2lkIjoiTF9ZelY2Q3JjbTQ3RDlFcEc0azloX1V1R1cxSkN2d1V2S2xodGhycUx6cyIsImZsbyI6OH0.dLEmsAU8rCQGpd_-nD5B75Cr-ybUHvKzwTXzagITN_y8UIsCuUNis30HT8WCpn9N9GCiRq4TZAgIi7-bRGhPRM7BSjRb25iRja3jLOaoxl14fejkiAtc79vN3xvR56XARVBs7EA3t4dXmjIrV0GSY6QoEEaGcOcVGKng1tfN49wT0HtLjL8vzRYExwDY6foHOQxj2NNEgAfwn2pohrKPROOeCCKbghgaIiPRBgMItPIeCXbNR2ifu7IDVq95838a4cIWy-A6SgNi3-ZQxrZzOk5Q2q7qjVSjMmQKZ_uAf2UB2We4RU4lPAVpH3RTDuwaqt2F3U2zthdWQXWKhcQgpA"
    ]

];
