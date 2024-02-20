<?php
if(!isset($year) || is_null($month)){
    $year = date("Y");
}
if(!isset($month) || is_null($month)){
    $month = date("m");
}

$articles = \App\Models\TrendingNews::whereRaw("YEAR(published_at)={$year}")
    ->whereRaw("MONTH(published_at)={$month}")
    ->orderBy("views", "DESC")
    ->get()
    ->take(15);
$date = new DateTime("1-{$month}-{$year}");

$maand_string = \App\Models\TrendingNews::formatDate($date->format("Y-m-d"), "MMMM yyyy");
?>
@if(count($articles) > 0)
    <h2>Meest gelezen trending nieuws van {{$maand_string}}</h2>
    <ul class="keywords">
        @foreach($articles as $article)
            <li>
                    <?php
                    $url = route("show.nieuws.article", [
                        "id" => $article->id,
                        "title" => $article->title,
                        "year" => $article->published_at->format("Y"),
                        "month" => $article->published_at->format("m"),
                    ]);
                    ?>
                <a class="text-dark" href="{{$url}}" title="{{$article->title}}">
                    <h1 class="h1">{{$article->title}}</h1>
                    <span class="label label-info"><?=\App\Models\TrendingNews::formatDate($article->published_at->format("Y-m-d H:i:s"))?></span>
                </a>
            </li>
        @endforeach
    </ul>
@endif

