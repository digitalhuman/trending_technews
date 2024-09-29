<?php
use Jenssegers\Agent\Agent;
$agent = new Agent();

$pubDate = \Illuminate\Support\Carbon::now(new DateTimeZone("Europe/Amsterdam"))->format("Y-m-d H:i:s");
?>
@extends("themes/general-theme")
@section("body")
    @component("components/navbar")
    @endcomponent
    <article class="container">
        <header class="page-header">
            <h3 class="h1">Het laatste nieuws en updates over {{$category}}</h3>
            Laatst bijgewerkt: <time datetime="{{$pubDate}}">{{$pubDate}}</time>
        </header>
        <?php
        $img_url = "";
        $last_article = $articles->first();
        if(!empty($last_article)) {
            if (count($last_article->img_urls) > 0) {
                $img_url = $last_article->img_urls[0];
            }
        }
        ?>
        <style>
            .front-page-article {
                background-image: url('<?php echo $img_url; ?>');
                background-size: cover; /* Zorgt ervoor dat de afbeelding de hele achtergrond vult */
                background-position: center; /* Plaatst de afbeelding in het midden */
                background-repeat: no-repeat; /* Voorkomt dat de afbeelding herhaalt */
                height: 50vh; /* Instellen van de hoogte op 100% van het zichtbare venster */
                width: 100%; /* Zorgt dat de sectie de volledige breedte van de pagina inneemt */
                position: relative; /* Houdt de inhoud binnen de sectie correct gepositioneerd */
                padding: 0px 5px 5px 5px;
                color: <?php echo (empty($img_url) ? "" : "#fff");?>;
            }
            .article-h2 {
                background-color: aliceblue;
                opacity: 90%;
                padding: 5px;
                border: solid 1px #145971;
                border-radius: 4px;
                color: black;
                position: relative;
                bottom: 0px;
            }
        </style>
        <section class="row-fluid front-page-article">
            <h1 class="h2 article-h2">{{$last_article->title}}</h1>
            <div class="row">
                <div class="col-xs-6">
                    @component("components/article-keywords", ["keywords" => $last_article->keywords])
                    @endcomponent
                </div>
                <div class="col-xs-6 text-right">
                    <b>
                        <time datetime="{{$last_article->published_at}}">Gepubliceerd: {{$last_article->published_at->format("d, M Y")." om ".$last_article->published_at->format("H:i")}}</time>
                    </b>
                </div>
            </div>
            <div class="row">
                <p class="col-xs-12">
                    <br/>
                    <?=substr($last_article->description, 0, 255)?>...
                </p>
            </div>
            <div class="row">
                <br />
                <div class="col-xs-12">
                    <?php
                    $url = route("show.nieuws.article", [
                        "id" => $last_article->id,
                        "title" => $last_article->slug,
                        "year" => $last_article->published_at->format("Y"),
                        "month" => $last_article->published_at->format("m"),
                    ]);
                    ?>
                    <a class="btn text-white" style="font-weight: 800; background-color: #145971; text-decoration: underline;" href="{{$url}}" title="{{$last_article->title}}">Lees meer</a>
                </div>
                <div class="clearfix"></div>
            </div>
        </section>
        <div class="clearfix"></div>
        <hr />
        <div class="bg-light">

            @if($agent->isMobile())
                <h2 class="h2">Swipe door {{$category}} nieuws</h2>
                @component("components/horizontal-news-scroller", ["items" => $articles->take(35)])
                @endcomponent()
            @else
                <h2>Meer {{$category}} nieuws</h2>
                @component("components/nieuws-article-list", ["articles" => $articles->take(45), "peek" => true])
                @endcomponent
            @endif

            <div class="row">
                <div class="col-sm-6">
                    <h2 class="h2">Meest gelezen nieuws in {{$category}}</h2>
                    @component("components/nieuws-article-list", ["articles" => $articles->sortByDesc("views")])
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