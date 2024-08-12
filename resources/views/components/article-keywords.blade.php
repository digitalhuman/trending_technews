@if(count($keywords) > 0)
    <ul class="keywords">
        @foreach($keywords as $keyword)
            <li>
                <span class="badge badge-pill">
                    <a class="text-white"
                       href="{{route("nieuws-overzicht-by-tag", ["tag" => $keyword])}}"
                       title="Hashtag {{$keyword}}">
                        {{$keyword}}
                    </a>
                </span>
            </li>
        @endforeach
    </ul>
@endif