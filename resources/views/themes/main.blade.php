<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <title>Hoe warm was/is het in {{$country->country}}? | Meteo weer en temperatuur observatiedata</title>
    <meta name="description" content="Hoe warm was het in {{$country->country}}?. Hier vind je historische en actuele temperaturen in {{$country->country}}! Betrouwbaar en altijd up to date." />
    <meta name="robots" content="max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="revised" content="{{date("Y-m-d H:i:s")}}" />
    <meta name="dateModified" content="{{date("Y-m-d H:i:s")}}" />

    <meta name="csrf-token" content="<?=csrf_token();?>" />
    <meta name="googlebot" content="NOODP" />
    <meta name="google-site-verification" content="y7BZlY-pdEHiFSJxeaTDsIHxWPPuSD0R1d2VVonAo5Y" />
    <meta name="msvalidate.01" content="FF2F26E62464F73B4772FD89301CB57E" />

    <meta property="og:title" content="Hoe warm was/is het in {{$country->country}}?" />
    <meta property="og:description" content="Hoe warm was het in {{$country->country}}?. Hier vind je historische en actuele temperaturen in {{$country->country}}!" />
    <meta property="og:url" content="{{request()->url()}}" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="Hoe warm was/is het" />
    <meta property="og:locale" content="nl_NL" />

    <!-- Styles -->
    <link rel="stylesheet" href="<?=asset("css/app.min.css")?>" as="style" media="all" />
</head>
<body>
    <article class="pos-relative">
        <main>
            @yield("body")
        </main>
        <footer class="container-fluid bg_dark_orange w100 p5">
            <div class="row">
                <p class="text-center">Copyright © 2023</p>
            </div>
        </footer>
    </article>

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8988498339215782"
            crossorigin="anonymous" defer="defer"></script>
    <script>
        (adsbygoogle = window.adsbygoogle || []).push({
            google_ad_client: "pub-8988498339215782",
            enable_page_level_ads: true
        });
    </script>
</body>
