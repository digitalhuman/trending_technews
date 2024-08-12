<?php
$pubDate = \Illuminate\Support\Carbon::now(new DateTimeZone("Europe/Amsterdam"))->format("Y-m-d H:i:s");
?>
@extends("themes/general-theme")
@section("body")
    @component("components/navbar")
    @endcomponent
    <article class="container">
        <header class="page-header">
            <h3 class="h1">Het laatste trending tech nieuws</h3>
            Laatst bijgewerkt: <time datetime="{{$pubDate}}">{{$pubDate}}</time>
        </header>
        <section class="row-fluid front-page-article">
            <?php
            $last_article = $articles->first();
            ?>
            <h1 class="h2">{{$last_article->title}}</h1>
            <div class="row">
                <div class="col-xs-6">
                    @component("components/article-keywords", ["keywords" => $last_article->keywords])
                    @endcomponent
                </div>
                <div class="col-xs-6">
                    @if(count($last_article->img_urls) > 0)
                        <img src="{{$last_article->img_urls[0]}}" alt="Article image" loading="lazy" title="{{$last_article->title}}" height="100" referrerpolicy="no-referrer">
                    @else
                        <img src="/logo.webp" height="100" alt="Article image" loading="eager" title="{{$last_article->title}}" referrerpolicy="no-referrer">
                    @endif
                    <p>
                        <br />
                        <time datetime="{{$last_article->published_at}}">Gepubliceerd: {{$last_article->published_at->format("d, M Y")." om ".$last_article->published_at->format("H:i")}}</time>
                    </p>
                </div>
            </div>
            <div class="row-fluid text-center">
                <div class="col-xs-12 col-md-4 col-md-offset-4">
                    <?php
                    $url = route("show.nieuws.article", [
                        "id" => $last_article->id,
                        "title" => $last_article->slug,
                        "year" => $last_article->published_at->format("Y"),
                        "month" => $last_article->published_at->format("m"),
                    ]);
                    ?>
                    <a class="btn text-dark" style="font-weight: 600;" href="{{$url}}" title="{{$last_article->title}}">Lees meer</a>
                </div>
                <div class="clearfix"></div>
            </div>
        </section>
        <hr />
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