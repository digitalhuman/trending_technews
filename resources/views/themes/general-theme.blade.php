<?php
$pubDate = \Illuminate\Support\Carbon::now(new DateTimeZone("Europe/Amsterdam"))->format("Y-m-d H:i:s");
?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include("partitials/dns-preload")

    <link rel="canonical" href="{{request()->url()}}" />
    <link rel="alternate" type="application/rss+xml" href="//www.trendingtech.news/feed" />

    <meta property="fb:app_id" content="283029684631081">
    <meta property="fb:admins" content="203805466323736">
    <meta name="facebook-domain-verification" content="vg4cxb5zdlecfev6uqg8s95xldhofb" />
    <meta name="google-site-verification" content="-WPTE_q4xq2Vkl1RbgmIRLV5cFh-qM2duYrjLrO2NwA" />
    <meta name="yandex-verification" content="793916e9356525d0" />

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#165e6f" />

    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>@yield("page-title", "Trending tech nieuws")</title>
    <meta name="description" content="Het laatste tech nieuws. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws van Nederland." />
    <meta name="keywords" content="trending nieuws, breaking nieuws, laatste nieuws, actuele nieuws, wat is trending in Nederland" />
    <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="revised" content="{{$pubDate}}" />
    <meta name="dateModified" content="{{$pubDate}}" />

    <meta name="csrf-token" content="<?=csrf_token();?>" />
    <meta name="googlebot" content="NOODP" />

    <meta property="og:title" content="Trending tech nieuws  | Actueel tech nieuws, trending, breaking" />
    <meta property="og:description" content="Het laatste trending tech nieuws. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws van Nederland." />
    <meta property="og:url" content="{{request()->url()}}" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Het laatste, trending tech nieuws" />
    <meta property="og:locale" content="nl_NL" />
    <meta property="og:image:width" content="1024" />
    <meta property="og:image:height" content="1024" />
    <meta property="og:image" content="https://www.trendingtech.news/logo.png" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Trending tech nieuws | Actueel tech nieuws, trending, breaking">
    <meta name="twitter:description" content="Het laatste trending tech nieuws. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws van Nederland.">
    <meta name="twitter:image" content="@yield("seo_image")">

    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "NewsMediaOrganization",
          "name": "Tech Nieuws",
          "url": "https://www.trendingtech.news",
          "logo": {
            "@type": "ImageObject",
            "url": "https://www.trendingtech.news/logo.webp"
          },
          "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "klantenservice",
            "telephone": "+31-55-3020010",
            "email": "info@trendingtech.news"
          }
        }
    </script>

    <!-- Styles -->
    <link rel="stylesheet" href="<?=asset("css/app.min.css")."?".time()?>" media="all" />
    <style>
        @import url("//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/fontawesome.min.css");
        @import url("//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/solid.min.css");
    </style>
    <?php
        /*
        <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/fontawesome.min.css" integrity="sha512-d0olNN35C6VLiulAobxYHZiXJmq+vl+BGIgAxQtD5+kqudro/xNMvv2yIHAciGHpExsIbKX3iLg+0B6d0k4+ZA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/solid.min.css" integrity="sha512-pZlKGs7nEqF4zoG0egeK167l6yovsuL8ap30d07kA5AJUq+WysFlQ02DLXAmN3n0+H3JVz5ni8SJZnrOaYXWBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        */
    ?>
</head>
<body>
    @yield("body")
    @include("partitials/page-footer")
</body>