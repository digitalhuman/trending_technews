
<div class="container-fluid" style="background-color: #f8f8f8; margin-top: 10px;">
    @component("components/tags")
    @endcomponent

    <div class="container-fluid">
        <footer class="media-bottom">
            <script async src="https://cse.google.com/cse.js?cx=017676318030009279754:ovpm8xghst8">
            </script>
            <div class="gcse-search"></div>
            <hr/>
            <div class="row mt5">
                <p class="text-center">Copyright © 2023-2024, Het laatste, actuele tech nieuws.</p>
            </div>
        </footer>
    </div>
</div>
<script type='application/ld+json'>
{
    "@context":"https://schema.org",
    "@type":"WebSite",
    "url":"https://www.trendingtech.news",
    "name":"Trending Tech News",
    "description":"Trending Tech News de nummer 1 website voor nieuws over technologie, cybersecurity, informatie beveiliging, tech & gadgets."
}
</script>
<script type='application/ld+json'>
{
    "@context":"https://schema.org",
    "@type":"Organization",
    "url":"https://www.trendingtech.news",
    "name":"Trending Tech News",
    "logo":"https://www.trendingtech.news/logo.webp"
}
</script>
<script async src="<?=asset("js/app.min.js")?>" defer="defer"></script>

<!-- Google tag (gtag.js) -->
<script async src="//www.googletagmanager.com/gtag/js?id=G-0HDQJ977GN"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-0HDQJ977GN');
</script>
@component("components/pwa")
@endcomponent