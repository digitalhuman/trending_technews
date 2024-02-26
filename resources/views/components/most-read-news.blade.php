<?php
use App\Models\TrendingNews;

if(!isset($year) || is_null($year)){
    $year = date("Y");
}
if(!isset($month) || is_null($month)){
    $month = date("m");
}

$monthName = function(int $maand) {
    /** @var \IntlDateFormatter $dformat */
    $dformat = TrendingNews::getPresentationDateFormatter("MMMM");
    $ts = datefmt_parse($dformat, $maand);
    return date("F", $ts);
};

$articles = TrendingNews::whereRaw("YEAR(published_at)={$year} AND MONTH(published_at)={$month}")
    ->orderBy("views", "DESC")
    ->get()
    ->take(20);
?>
@if(count($articles) > 0)
    <h2 class="h2">Meest gelezen tech nieuws {{$monthName($month)}}</h2>
    <ul class="keywords">
        @foreach($articles as $article)
            <li>
                <?php
                $url = route("show.nieuws.article", [
                    "id" => $article->id,
                    "title" => $article->slug,
                    "year" => $article->published_at->format("Y"),
                    "month" => $article->published_at->format("m"),
                ]);
                ?>
                <a class="text-dark" href="{{$url}}" title="{{$article->title}}">
                    <h3 class="h3">{{$article->title}}</h3>
                    <span class="label label-info"><?=TrendingNews::formatDate($article->published_at->format("Y-m-d H:i:s"))?></span>
                </a>
                <i class="fa-regular fa-eye"></i> {{$article->views}}
            </li>
        @endforeach
    </ul>
@endif

