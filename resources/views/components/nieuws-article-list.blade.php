<?php
if (!isset($limit) ) {
    $limit = 20;
}
if (empty($articles)) {
    $articles = \App\Models\TrendingNews::whereRaw("YEAR(published_at)=".date("Y"))
        ->whereRaw("MONTH(published_at)=".date("m"))
        ->orderBy("published_at", "DESC")
        ->get()
        ->take($limit);
}
?>
@if(count($articles) > 0)
<ul class="keywords block">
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
            </a>
            <span class="label label-info rounded"><?=\App\Models\TrendingNews::formatDate($article->published_at->format("Y-m-d H:i:s"))?></span>
            <i class="fa-regular fa-eye"></i> {{$article->views}}
            @component("components/keywords", ["keywords" => $article->keywords])
            @endcomponent
        </li>
    @endforeach
</ul>
    <br>
@endif
