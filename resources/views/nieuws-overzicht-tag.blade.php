@extends("themes/general-theme")
@section("page-title", "Nieuws overzicht {$tag} | Trending tech nieuws")
<body>
@component("components/navbar")
@endcomponent
<article class="container-fluid">
    <header class="page-header">
        <h1 class="h1">{{ucfirst($tag)}} nieuws overzicht</h1>
    </header>
    <main class="media-body">
        <div class="row">
            <div class="col-sm-6">
                <h2 class="h2">Het nieuws voor tag <span class="bage">#{{$tag}}</span></h2>
                @component("components/nieuws-article-list", ["articles" => $articles])
                @endcomponent
            </div>
            <div class="col-sm-6">
                @component("components/most-read-news")
                @endcomponent
            </div>
        </div>
    </main>
    @include("partitials/page-footer")
</article>
</body>
</html>