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
            @component("components/horizontal-news-scroller", ["items" => $articles])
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
                </div>
            </div>
            <br/>
        </div>
    </article>
@endsection