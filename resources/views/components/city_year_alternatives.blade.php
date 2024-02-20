<div class="ordered-list-container">
    <h1 class="h1">Temperatuur per jaar</h1>
    <ul class="ordered-list-clear">
<?php
    $month = request()->segment(3, date("n"));
    $country = request()->segment(4);
    $city = request()->segment(5);
?>
    @foreach($observation_years as $year)
            @if((int)$year->observation_year !== (int)date("Y"))
            <li>
                <a href="/weather/{{$year->observation_year}}/{{$month}}/{{$country}}/{{$city}}" title="Hoe warm was het vandaag in {{$city}} in {{$year->observation_year}}">
                    <h2>Hoe warm was het vandaag in {{$city}} in {{$year->observation_year}}</h2>
                    <p class="year-label">
                        <span class="label">JAAR</span>
                    </p>
                </a>
            </li>
            @endif
        @endforeach
    </ul>
</div>
