@if($stations->count() > 0)
    <div class="ordered-list-container">
        <h1 class="h1">Temperatuur in Stad</h1>
        <ul class="ordered-list-clear">
            @foreach($stations as $station)
                @if($station->country && $station->name)
                <li>
                    <?php
                        $link = route("weer.jaar.maand.land.plaats", [
                            "year" => date("Y"),
                            "month" => date("n"),
                            "country" => urldecode($station->country->country),
                            "city" => urldecode($station->name)
                        ]);
                    ?>
                    <a href="{{$link}}" title="Wat is de temperatuur in {{$station->name}}">
                        <h2>Wat is de temperatuur in {{$station->name}}</h2>
                        <p class="year-label">
                            <span class="label">STAD</span>
                        </p>
                    </a>
                </li>
                @endif
            @endforeach
        </ul>
    </div>
@endif
