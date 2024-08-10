<?php
$pubDate = \Illuminate\Support\Carbon::now(new DateTimeZone("Europe/Amsterdam"))->format("Y-m-d H:i:s");
?>
@extends("themes/general-theme")
@section("body")
    @component("components/navbar")
    @endcomponent
    <article class="container">
        <header class="page-header">
            <h1 class="h1">Het laatste trending tech nieuws</h1>
            Laatst bijgewerkt: <time datetime="{{$pubDate}}">{{$pubDate}}</time>
        </header>
        <div class="bg-light">
                <h2>Swipe door het actuele nieuws</h2>
            @component("components/horizontal-news-scroller", ["items" => $articles->take(35)])
            @endcomponent()
            <hr />
            <div class="row">
                <div class="col-sm-6">
                    @component("components/most-read-news")
                    @endcomponent
                </div>
                <div class="col-sm-6">
                    <h2 class="h2">Overzicht per maand</h2>
                    @component("components/nieuws-maand-list")
                    @endcomponent
                    <p><br></p>
                    <h2 class="h2">Nieuws artikelen bij #hashtag</h2>
                    <br/>
                    <div style="display: flex;">
                        <div style="align-content: center; justify-content: center; line-height: 2;">
                    @foreach(\App\Models\TrendingNews::popular()->select("keywords")->get()->take(15) as $article)
                        @component("components/keywords", ["keywords" => $article->keywords])
                        @endcomponent
                    @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <br/>
        </div>
    </article>
@endsection