@if(!empty($stations))
    <div class="ordered-list-container">
        <h1 class="h1">De warmste steden in {{$country->country}}</h1>
        <ul class="ordered-list-clear">
            @foreach($stations as $station)
                <?php
                    $link = route("weer.jaar.maand.land.plaats", [
                        "year" => date("Y"),
                        "month" => date("n"),
                        "country" => urldecode($country->country),
                        "city" => urldecode($station->city)
                    ]);
                ?>
                <li>
                    <a href="{{$link}}" title="In {{$station->city}} is het nu {{$station->actual_temp}}&deg;C">
                        <h2>In {{$station->city}} is het nu {{$station->actual_temp}}&deg;C</h2>
                        <p class="year-label fl">
                            <span class="label">TEMPERATUUR</span>
                        </p>
                        <time class="text-muted fr" datetime="{{$station->observation_datetime}}">
                            <small>{{$station->observation_datetime}}</small>
                        </time>
                        <div class="clearfix"></div>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
