<?php
$pubDate = \Illuminate\Support\Carbon::now(new DateTimeZone("Europe/Amsterdam"))->format("Y-m-d H:i:s");
?>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{request()->url()}}" />
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Trending tech nieuws in Nederland | Actueel tech nieuws, trending, breaking</title>
    <meta name="description" content="Het laatste trending tech nieuws van Nederland. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws van Nederland." />
    <meta name="keywords" content="trending nieuws, breaking nieuws, laatste nieuws, actuele nieuws, wat is trending in Nederland" />
    <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="revised" content="{{$pubDate}}" />
    <meta name="dateModified" content="{{$pubDate}}" />

    <meta name="csrf-token" content="<?=csrf_token();?>" />
    <meta name="googlebot" content="NOODP" />
    <meta name="google-site-verification" content="y7BZlY-pdEHiFSJxeaTDsIHxWPPuSD0R1d2VVonAo5Y" />
    <meta name="msvalidate.01" content="FF2F26E62464F73B4772FD89301CB57E" />

    <meta property="og:title" content="Trending tech nieuws in Nederland | Actueel tech nieuws, trending, breaking" />
    <meta property="og:description" content="Het laatste trending tech nieuws van Nederland. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws van Nederland." />
    <meta property="og:url" content="{{request()->url()}}" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Het laatste, trending tech nieuws in Nederland" />
    <meta property="og:locale" content="nl_NL" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Trending tech nieuws in Nederland | Actueel tech nieuws, trending, breaking">
    <meta name="twitter:description" content="Het laatste trending tech nieuws van Nederland. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws van Nederland.">
    <meta name="twitter:image" content="@yield("seo_image")">


    <!-- Styles -->
    <link rel="stylesheet" href="<?=asset("css/app.min.css")?>" as="style" media="all" />
    <style>
        ul.keywords
        {
            list-style-type: none;
            display: block;
            width: 100%;
            margin: 0px;
            padding: 0px;
        }
        ul.keywords li
        {
            display: inline-block;
            margin-right: 10px;
        }
        body
        {
            background-color: #165E6F;
            height: 100%;
            width: auto;
        }
        h1.h1
        {
            color: black !important;
        }
        .label-info {
            background-color: #145971 !important;
        }
        article
        {
            margin: 5px auto;
            border: solid 5px lightgray;
            border-radius: 5px;
            background-color: #fff;
            min-height: 400px;
            display: block;
            color: black;
        }
        .label-default
        {
            background-color: #555 !important;
        }
    </style>
</head>
<body>
<article class="container">
    <?php $maand_string = \App\Models\TrendingNews::formatDate(date("Y-m-d"), "MMMM yyyy"); ?>
    <header class="page-header">
        <h1>Het laatste trending nieuws in Nederland | {{ucfirst($maand_string)}}</h1>
        Laatst gewijzigd: <time datetime="{{$pubDate}}">{{$pubDate}}</time>
    </header>
    <main class="media-body">
        <div class="container-fluid">
            <h2 class="row">Het laatste trending nieuws</h2>
            <div class="row">
                @component("components/nieuws-article-list", ["articles" => $articles])
                @endcomponent
            </div>
        </div>
    </main>
    <hr />
    <div class="row">
        <div class="col-sm-6">
            @component("components/most-read-news")
            @endcomponent
        </div>
        <div class="col-sm-6">
            @component("components/most-read-news", ["year" => date("Y"), "month" => date("m", mktime(0,0,0,date("m")-1,1,date("Y")))])
            @endcomponent
        </div>
    </div>
    <hr />
    <footer class="media-bottom">
        Tags: <ul class="keywords">
                <li>
                    <h3>
                        <span class="label label-default">Actueel nieuws</span>
                    </h3>
                </li>
                <li>
                    <h3>
                        <span class="label label-default">Trending nieuws</span>
                    </h3>
                </li>
                <li>
                    <h3>
                        <span class="label label-default">Laatste nieuws</span>
                    </h3>
                </li>
                <li>
                    <h3>
                        <span class="label label-default">Breaking nieuws</span>
                    </h3>
                </li>
            </ul>
    </footer>
    <hr/>
    <div class="row">
        <p class="text-center">Copyright © 2023, Het laatste, trending nieuws in Nederland.</p>
    </div>
</article>
</body>
