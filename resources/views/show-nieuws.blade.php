<?php
use Illuminate\Support\Facades\Auth;
?>
@extends("themes/article")
<?php
    if(!is_array($news->keywords)) {
        $keywords = preg_split('#\n#', $news->keywords);
    }else{
        $keywords = $news->keywords;
    }
?>
@if(Auth::check())
    @section("admin_actions")
        <div class="row">
            <a href="{{route("news.delete", $news->id)}}" class="btn btn-danger" data-name="{{Auth::user()->email}}">Delete</a>
        </div>
        <hr />
    @endsection
@endif
@section("seo_title", substr($news->title,0,69))
@section("seo_description", substr($news->description,0,159))
@section("title", $news->title)
@section("description", $news->description)
@section("pubDate", $news->published_at->format(\DateTime::W3C))
@section("updated_at", $news->updated_at->format(\DateTime::W3C))
@section("publish_datetime", $news->published_at->format("d, M Y")." om ".$news->published_at->format("H:i"))
@section("link", $news->link)
@section("permaurl", $news->url)
@section("views", $news->views)
@section("related_news")
    @if(is_array($news->related_articles?->related_articles) && count($news->related_articles?->related_articles) > 0)
        <div class="row-fluid">
            <h2>Gerelateerd nieuws</h2>
            @component("components/nieuws-article-list", ["articles" => \App\Models\TrendingNews::whereIn("id", $news->related_articles?->related_articles)->get()])
            @endcomponent
        </div>
    @endif
@endsection
@section("sources")
    @if(!is_array($news->sources))
        @php($news->sources = explode(",", str_replace(["]", "[", '"'], "", $news->sources)))
    @endif
    @if(count($news->sources) > 0)
        <ul class="keywords">
            @foreach($news->sources as $source)
                @php($parts = parse_url($source))
                <li>
                    <span>
                        <span class="label label-default">
                            @if(isset($parts["host"]))
                            <a class="text-white" href="{{$source}}" title="{{$parts["host"]}}" target="_blank">{{$parts["host"]}}</a>
                            @else
                                <span class="text-white">{{$source}}</span>
                            @endif
                        </span>
                    </span>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
@section("seo_keywords", join(",", $keywords))
@if(is_array($news->img_urls) && count($news->img_urls) >= 1)
    <?php
        list($width, $height) = @getimagesize(current($news->img_urls));
    ?>
    @section("seo_image", $news->img_urls[0])
    @section("seo_image_width", $width ?? 0)
    @section("seo_image_height", $height ?? 0)
@endif
@section("images")
    @if(count($news->img_urls) > 0)
        @foreach($news->img_urls as $url)
            <div class="col-sm-2 col-md-4">
                <img style="width:100%;height:100%;" height="100%" width="100%"
                     class="img-responsive img-rounded"
                     alt="Article image"
                     title="{{$url}}"
                     src="{{$url}}"
                     loading="lazy"
                     referrerpolicy="no-referrer"
                >
            </div>
        @endforeach
    @endif
@endsection
@section("keywords")
    @component("components/article-keywords", ["keywords" => $keywords])
    @endcomponent
@endsection
