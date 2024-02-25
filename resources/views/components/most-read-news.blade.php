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
    ->take(20);
$date = new DateTime("1-{$month}-{$year}");

?>
@if(count($articles) > 0)
    <h2 class="h2">Meest gelezen trending nieuws</h2>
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
                    <span class="label label-info"><?=\App\Models\TrendingNews::formatDate($article->published_at->format("Y-m-d H:i:s"))?></span>
                </a>
                <i class="fa-regular fa-eye"></i> {{$article->views}}
            </li>
        @endforeach
    </ul>
@endif

