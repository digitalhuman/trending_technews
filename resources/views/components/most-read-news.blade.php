<?php
use App\Models\TrendingNews;

if(!isset($limit)){
    $limit = 20;
}

if(isset($month_year)){
    $parts = explode(" ", $month_year);
    $dformat = new \IntlDateFormatter("nl_NL", \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, null, null, "MMMM");
    $ts = datefmt_parse($dformat, $month_year);
    $month = date("n", $ts);
    $year = (int)$parts[1];
}

if(!isset($year) || is_null($year)){
    $year = date("Y");
}
if(!isset($month) || is_null($month)){
    $month = date("n");
}

$monthName = function(int $maand)use($year) {
    /** @var \IntlDateFormatter $dformat */
    $dformat = TrendingNews::getPresentationDateFormatter("MMMM");
    $ts = datefmt_parse($dformat, $maand);
    return TrendingNews::formatDate(date("Y-m-d", $ts), "MMMM");
};

$articles = TrendingNews::whereRaw("YEAR(published_at)={$year} AND MONTH(published_at)={$month}")
    ->orderBy("views", "DESC")
    ->get()
    ->take($limit);
?>
@if(count($articles) > 0)
    <h2 class="h2">Meest gelezen tech nieuws {{$monthName($month)}} {{$year}}</h2>
    <ul class="keywords most-read">
        @foreach($articles as $article)
            <li class="most-read-item">
                <?php
                $url = route("show.nieuws.article", [
                    "id" => $article->id,
                    "title" => $article->slug,
                    "year" => $article->published_at->format("Y"),
                    "month" => $article->published_at->format("m"),
                ]);
                ?>
                <a class="text-dark" href="{{$url}}" title="{{$article->title}}">
                    @if(count($article->img_urls) > 0)
                        <img src="{{$article->img_urls[0]}}" alt="Article image" loading="lazy" title="{{$article->title}}" width="80" referrerpolicy="no-referrer" crossorigin="anonymous">
                    @else
                        <img src="/logo.webp" alt="Article image" height="50" loading="eager" title="{{$article->title}}" referrerpolicy="no-referrer" crossorigin="anonymous">
                    @endif
                    <h3 class="h3">{{$article->title}}</h3>
                </a>
                <span class="label published-at">
                        <?php
                        echo TrendingNews::formatDate($article->published_at->format("Y-m-d H:i:s"))." om ".$article->published_at->format("H:i");
                        ?>
                    </span>
                <i class="fa-regular fa-eye"> {{$article->views}}</i>
                <div class="clearfix"></div>
                <br/>
                @component("components/keywords", ["keywords" => $article->keywords])
                @endcomponent
            </li>
        @endforeach
    </ul>
    <br>
@endif

