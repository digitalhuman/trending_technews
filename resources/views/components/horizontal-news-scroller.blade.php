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
                    <a href="{{$item->url}}" title="{{$item->title}}">Lees meer</a> | <i class="fa-regular fa-eye"></i> {{$item->views}}
                </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>