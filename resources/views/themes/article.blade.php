<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include("partitials/dns-preload")

    <link rel="canonical" href="@yield("permaurl")" />

    <link rel="alternate" type="application/rss+xml" href="//www.trendingtech.news/feed" />

    <meta property="fb:app_id" content="283029684631081">
    <meta property="fb:admins" content="203805466323736">
    <meta name="facebook-domain-verification" content="vg4cxb5zdlecfev6uqg8s95xldhofb" />
    <meta name="google-site-verification" content="-WPTE_q4xq2Vkl1RbgmIRLV5cFh-qM2duYrjLrO2NwA" />
    <meta name="yandex-verification" content="793916e9356525d0" />

    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#165e6f" />

    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>@yield('seo_title')</title>
    <meta name="description" content="@yield("seo_description")" />
    <meta name="keywords" content="@yield("seo_keywords")" />
    <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />

    <meta name="revised" content="@yield('pubDate')" />
    <meta name="author" content="V.A. (Victor) Angelier BSCyS" />
    <meta name="publish_date" property="og:publish_date" content="@yield('pubDate')" />
    <meta name="dateModified" content="@yield('pubDate')" />
    <meta name="article:updated_time" content="@yield('pubDate')" />
    <meta name="article:published_time" content="@yield('pubDate')" />
    <meta name="distribution" content="global" />

    <meta name="csrf-token" content="<?=csrf_token();?>" />
    <meta name="googlebot" content="NOODP" />

    <meta property="og:title" content="@yield("seo_title")" />
    <meta property="og:description" content="@yield("seo_description")" />
    <meta property="og:url" content="@yield("permaurl")" />
    @hasSection("seo_image")
        <meta property="og:image:width" content="@yield("seo_image_width")" />
        <meta property="og:image:height" content="@yield("seo_image_height")" />
        <meta property="og:image" content="@yield("seo_image")" />
    @else
        <meta property="og:image:width" content="1024" />
        <meta property="og:image:height" content="1024" />
        <meta property="og:image" content="https://www.trendingtech.news/logo.png" />
    @endif
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Het laatste, trending tech nieuws" />
    <meta property="og:locale" content="nl_NL" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Trending tech nieuws | Actueel tech nieuws, trending, breaking">
    <meta name="twitter:description" content="Het laatste trending tech nieuws. Breaking tech nieuws. Het meest actuele tech nieuws vind je hier. Meest gelezen tech nieuws.">

    <!-- Bestaande head-elementen -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "NewsArticle",
            "headline": "@yield("title")",
            "url": "@yield("permaurl")",
            "articleBody": "@yield("description")",
            "author": {
                "@type": "Person",
                "name": "V.A. (Victor) Angelier BSCyS",
                "url": "https://www.linkedin.com/in/victorangelier/"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Tech Nieuws",
                "logo": {
                    "@type": "ImageObject",
                    "url": "https://www.trendingtech.news/logo.webp"
                }
            },
            "isAccessibleForFree": true,
            "image": ["@yield("seo_image")"],
            "datePublished": "@yield('pubDate')",
            "dateModified": "@yield('updated_at')"
        }
    </script>
    <script type="text/javascript">
        if(navigator.share){
            function shareLink() {
                navigator.share({
                    title: "@yield('title')",
                    url: "@yield('permaurl')",
                }).then(() => {
                    //
                }).catch(e => {
                    //
                });
            }
        }else{
            alert('Dit apparaat biedt geen ondersteuning.');
        }
    </script>

    <!-- Styles -->
    <link rel="stylesheet" href="<?=asset("css/app.min.css")?>" media="all" />
    <style>
        pre.article_text
        {
            text-align: left !important;
            border: none !important;
            background-color: inherit !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: inherit !important;
            font-size: inherit !important;
            font-weight: inherit !important;
            white-space: pre-line !important;
            word-break: auto-phrase !important;
        }
    </style>
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/fontawesome.min.css" integrity="sha512-d0olNN35C6VLiulAobxYHZiXJmq+vl+BGIgAxQtD5+kqudro/xNMvv2yIHAciGHpExsIbKX3iLg+0B6d0k4+ZA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/solid.min.css" integrity="sha512-pZlKGs7nEqF4zoG0egeK167l6yovsuL8ap30d07kA5AJUq+WysFlQ02DLXAmN3n0+H3JVz5ni8SJZnrOaYXWBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
@component("components/navbar")
@endcomponent
<article class="container">
    <header class="page-header">
        <h1>@yield("title")</h1>
        Laatst gewijzigd: <time datetime="@yield('updated_at')">@yield('updated_at')</time><br/>
        Auteur: <a href="https://www.linkedin.com/in/victorangelier/" target="_blank" title="V.A. (Victor) Angelier BSCyS">V.A. (Victor) Angelier BSCyS</a><br/>
        Gelezen: <i class="fa-regular fa-eye"></i> @yield("views")<br/>
    </header>
    <article class="row-fluid">
        <div class="media-body">
            <div class="container-fluid">
                <div class="row">
                    <pre class="article_text">
                        @yield("description")
                    </pre>
                    <div class="row visible-xs">
                        <div class="col-xs-4">
                            <button style="margin-top: 10px;" class="btn btn-info" onclick="shareLink();">
                                <i class="fa-solid fa-share-nodes"></i> Delen
                            </button>
                        </div>
                        <div class="clearfix"></div>
                    </div>
                </div>
                <hr />
                <div class="row">
                    @yield("images")
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
        <hr />
        <footer>
            <div class="row">
                <div class="col-sm-6">
                    Tags: @yield("keywords")
                </div>
                <div class="col-sm-6">
                    Bronnen: @yield("sources")
                </div>
            </div>
            <hr />
            <div class="row">
                <div class="col-sm-6">
                    <h2>Meer actueel trending nieuws</h2>
                    @component("components/nieuws-article-list")
                    @endcomponent
                </div>
                <div class="col-sm-6">
                    @component("components/most-read-news")
                    @endcomponent
                </div>
            </div>
        </footer>
    </article>
    <br/>
</article>
@include("partitials/page-footer")
</body>
