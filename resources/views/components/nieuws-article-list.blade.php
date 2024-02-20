<?php
if(empty($articles)) {
    $articles = \App\Models\TrendingNews::whereRaw("YEAR(published_at)=".date("Y"))
        ->whereRaw("MONTH(published_at)=".date("m"))
        ->orderBy("published_at", "DESC")
        ->get()
        ->take(25);
}
?>
@if(count($articles) > 0)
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
