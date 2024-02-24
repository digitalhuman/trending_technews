@extends("themes/general-theme")
@section("page-title", "Contact form | Trending tech nieuws")
<body>
@component("components/navbar")
@endcomponent
<article class="container-fluid">
    <header class="page-header">
        <h1 class="h1">Bedankt voor uw bericht!</h1>
    </header>
    <main class="media-body">
        <div class="row-fluid">
            <div class="col-sm-6">
                @component("components/most-read-news")
                @endcomponent
            </div>
            <div class="col-sm-6">&nbsp;</div>
        </div>
        <div class="clearfix"></div>
        <hr/>
        <p>
            <b>The Coding Company B.V.</b><br/>
            Den Haag - The Netherlands<br/>
            T: +31 55 302 0010
        </p>
        <br/>
        <hr/>
        <div class="row-fluid">
            <h2 class="h2">Het laatste tech nieuws</h2>
            @component("components/nieuws-article-list", ["articles" => $articles])
            @endcomponent
        </div>
    </main>
    @include("partitials/page-footer")
</article>
</body>
</html>