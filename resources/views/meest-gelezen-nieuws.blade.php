@extends("themes/general-theme")
@section("page-title", "Meest gelezen nieuws | Trending tech nieuws")
<?php
use App\Models\TrendingNews;
use Jenssegers\Agent\Agent;

$agent = new Agent();

$pubDate = \Illuminate\Support\Carbon::now(new DateTimeZone("Europe/Amsterdam"))->format("Y-m-d H:i:s");

$monthName = function(int $maand) {
    /** @var \IntlDateFormatter $dformat */
    $dformat = TrendingNews::getPresentationDateFormatter("MMMM");
    $ts = datefmt_parse($dformat, $maand);
    return date("F", $ts);
};

$maand = $monthName(date("n", strtotime($pubDate)));
?>
@section('body')
@component("components/navbar")
@endcomponent
<article class="container">
    <header class="page-header">
        <h1 class="h1">Meest gelezen nieuws</h1>
    </header>
    <div class="bg-light">

        @if($agent->isMobile())
            <h2 class="h2">Swipe door het meest gelezen nieuws</h2>
            @component("components/horizontal-news-scroller", ["items" => $articles])
            @endcomponent()
        @else
            <h2>Meest gelezen nieuws</h2>
            @component("components/nieuws-article-list", ["articles" => $articles, "peek" => true])
            @endcomponent
        @endif

    </div>

    <main class="media-body">
        <div class="row">
            <div class="col-sm-6">
                <h2 class="h2">Het nieuws van {{$maand}}</h2>
                @component("components/nieuws-article-list", ["limit" => 20])
                @endcomponent
            </div>
            <div class="col-sm-6">
                <h2 class="h2">Overzicht per maand</h2>
                @component("components/nieuws-maand-list")
                @endcomponent
            </div>
        </div>
        <br />
    </main>
</article>
@endsection()