@if(count($observations) > 0)
<table class="table">
    <caption>
        <h3 style="margin-left: 5px;">
            Observatie datum/tijd
            <time datetime="{{$observations[0]->observation_datetime}}">{{$observations[0]->observation_datetime}}</time>
        </h3>
    </caption>
    <tbody>
    <tr>
        <th>#</th>
        <th><h4>Temp (&deg;C)</h4></th>
        <th><h4>Wind (mi/h)</h4></th>
    </tr>
    @foreach($observations as $observation)
        @if($observation)
        <tr>
            <td>
                <?php
                    $link = route("weer.jaar.maand.land.plaats", [
                        "year" => date("Y"),
                        "month" => date("n"),
                        "country" => urldecode($observation->country->country),
                        "city" => urldecode($observation->icao->name)
                    ]);
                ?>
                <a class="text-blue-dark" href="{{$link}}" title="In {{$observation->icao->name}} is het nu {{(float)$observation->actual_temp}} graden.">{{$observation->icao->name}}</a>
            </td>
            <td>{{(float)$observation->actual_temp}}&deg;C</td>
            <td>{{(float)$observation->wind_spd}}/{{(int)$observation->wind_dir}}</td>
        </tr>
        @endif
    @endforeach
    </tbody>
</table>
@endif
