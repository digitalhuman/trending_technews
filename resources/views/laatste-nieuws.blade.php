@extends("themes/article")
<?php
    if(!is_array($news->keywords)) {
        $keywords = preg_split('#\n#', $news->keywords);
    }else{
        $keywords = $news->keywords;
    }
?>
@section("title", $news->title)
@section("description", $news->description)
@section("pubDate", $news->published_at)
@section("link", $news->link)
@section("sources")
    @if(!is_array($news->sources))
        @php($news->sources = explode(",", str_replace(["]", "[", '"'], "", $news->sources)))
    @endif
    @if(count($news->sources) > 0)
        <ul class="keywords">
            @foreach($news->sources as $source)
                <li>
                    <h3>
                        <span class="label label-default">{{$source}}</span>
                    </h3>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
@section("seo_keywords", join(",", $keywords))
@if(count($news->img_urls) > 0)
    <?php
        list($width, $height) = getimagesize($news->img_urls[0]);
    ?>
    @section("seo_image", $news->img_urls[0])
    @section("seo_image_width", $width)
    @section("seo_image_height", $height)
@endif
@section("images")
    @if(count($news->img_urls) > 0)
        @foreach($news->img_urls as $url)
            <div class="col-sm-2">
                <img height="100%" width="100%" class="img-responsive img-rounded" alt="{{$url}}" src="{{$url}}" />
            </div>
        @endforeach
    @endif
@endsection
@section("keywords")
    @if(count($keywords) > 0)
    <ul class="keywords">
        @foreach($keywords as $keyword)
            <li>
                <h3>
                    <span class="label label-default">{{$keyword}}</span>
                </h3>
            </li>
        @endforeach
    </ul>
    @endif
@endsection
