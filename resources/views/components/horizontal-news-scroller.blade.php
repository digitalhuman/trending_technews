<div class="container-fluid">
    <div class="row">
        <div class="horizontal-scroller" id="wrapper">
            <ul>
                @foreach($items as $item)
                <li>
                    <h3>{{$item->title}}</h3>
                    <p>
                        <?=substr($item->description, 0, 155)?>...
                    </p>
                    <?php
                        //Create permanlink URL
                        $url = route("show.nieuws.article", [
                            "year" => $item->published_at->format("Y"),
                            "month" => $item->published_at->format("m"),
                            "id" => $item->id,
                            "title" => rawurlencode(trim($item->slug))
                        ]);
                    ?>
                    <a href="{{$url}}" title="{{$item->title}}">Lees meer</a> | <i class="fa-regular fa-eye"></i> {{$item->views}}
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>