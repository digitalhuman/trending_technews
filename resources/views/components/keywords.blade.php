@foreach($keywords as $word)
<a class="badge" href="{{route("nieuws-overzicht-by-tag", ["tag" => $word])}}" title="Hashtag {{$word}}">{{$word}}</a>
@endforeach