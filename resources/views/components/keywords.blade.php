@if(count($keywords) > 1)
    @foreach($keywords as $word)
            <?php
                $url = "#";
            try {
                if(stristr($word, "{") === false || stristr($word, "}") === false) {
                    $url = route("nieuws-overzicht-by-tag", ["tag" => urlencode($word)]);
                }
            }catch (\Exception $err)
            {
                \Log::info($err->getTraceAsString());
            }
    ?>
        <a class="label label-info hashtag" href="{{$url}}"
           title="Hashtag {{$word}}">{{$word}}</a>
    @endforeach
@endif