<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="canonical" href="{{request()->url()}}" />
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>@yield('title')</title>
    <meta name="description" content="@yield("description")" />
    <meta name="keywords" content="@yield("seo_keywords")" />
    <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />

    <meta name="revised" content="@yield('pubDate')" />
    <meta name="dateModified" content="@yield('pubDate')" />
    <meta name="article:updated_time" content="@yield('pubDate')" />
    <meta name="article:published_time" content="@yield('pubDate')" />
    <meta name="distribution" content="global" />

    <meta name="csrf-token" content="<?=csrf_token();?>" />
    <meta name="googlebot" content="NOODP" />
    <meta name="google-site-verification" content="y7BZlY-pdEHiFSJxeaTDsIHxWPPuSD0R1d2VVonAo5Y" />
    <meta name="msvalidate.01" content="FF2F26E62464F73B4772FD89301CB57E" />

    <meta property="og:title" content="@yield("title")" />
    <meta property="og:description" content="@yield("description")" />
    <meta property="og:url" content="{{request()->url()}}" />
    <meta property="og:image:width" content="@yield("seo_image_width")" />
    <meta property="og:image:height" content="@yield("seo_image_height")" />
    <meta property="og:image" content="@yield("seo_image")" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Het laatste, trending tech nieuws in Nederland" />
    <meta property="og:locale" content="nl_NL" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Trending tech nieuws in Nederland | Actueel tech nieuws, trending, breaking">
    <meta name="twitter:description" content="Het laatste trending tech nieuws van Nederland. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws van Nederland.">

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
        h2.h3
        {
            font-weight: 400 !important;
            line-height: 32px !important;
        }
        h1.h1
        {
            color: black !important;
        }
        .label-info {
            background-color: #145971 !important;
        }
        body
        {
            background-color: #165E6F;
            height: 100%;
            width: auto;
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
        <header class="page-header">
            <h1>@yield("title")</h1>
            <span class="fl">
            Laatst gewijzigd: <time datetime="@yield('pubDate')">@yield('pubDate')</time>
            </span>
            <span class="fr"><a href="{{route("home")}}" title="Home" class="btn btn-default">Terug</a></span>
            <div class="clearfix"></div>
        </header>
        <main class="media-body">
            <div class="container-fluid">
                <div class="row">
                    <h2 class="h3">
                        @yield("description")
                    </h2>
                </div>
                <hr />
                <div class="row">
                    @yield("images")
                </div>
            </div>
        </main>
        <hr />
        <footer class="media-bottom">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        Tags: @yield("keywords")
                    </div>
                    <div class="col-sm-6">
                        Bronnen: @yield("sources")
                    </div>
                </div>
            </div>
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
        </footer>
        <hr />
        <h2>Meer actueel, trending nieuws</h2>
        @component("components/nieuws-article-list")
        @endcomponent
        <hr/>
        <div class="row">
            <p class="text-center">Copyright © 2023, Het laatste, trending nieuws in Nederland.</p>
        </div>
    </article>
</body>
