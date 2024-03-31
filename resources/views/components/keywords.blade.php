@if(count($keywords) > 1)
    @foreach($keywords as $word)
            <?php
                $url = "#";
            try {
                if(!stristr($word, "{") && stristr($word, "}")) {
                    $url = route("nieuws-overzicht-by-tag", ["tag" => $word]);
                }
            }catch (\Exception $err)
            {
                echo print_r($keywords, true)."<br/>";
                dd($err->getTraceAsString());
            }
    ?>
        <a class="badge" href="{{$url}}"
           title="Hashtag {{$word}}">{{$word}}</a>
    @endforeach
@endif