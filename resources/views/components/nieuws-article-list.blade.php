<?php
if (!isset($limit) ) {
    $limit = 10;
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
<ul class="keywords block most-read">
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
                    <img src="{{$article->img_urls[0]}}" alt="Article image" loading="lazy" title="{{$article->title}}" width="80" referrerpolicy="no-referrer">
                @else
                    <img src="/logo.webp" height="50" alt="Article image" loading="eager" title="{{$article->title}}" referrerpolicy="no-referrer">
                @endif
                <h3 class="h3">{{$article->title}}</h3>
            </a>
            <?php if(isset($peek) && $peek === true): ?>
            <p><?=substr($article->description,0, 255)?>...<a href="{{$url}}">lees meer</a></p>
            <?php endif; ?>
            <span class="label published-at">
                    <?=\App\Models\TrendingNews::formatDate($article->published_at->format("Y-m-d H:i:s"))." om ".$article->published_at->format("H:i")?>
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
