<?php
$stations = \App\Models\ICAOLocation::has("observations")
    ->get()
    ->unique("country_id");
?>
@if(!empty($stations))
<div class="ordered-list-container">
    <h1 class="h1">Temperatuur in land</h1>
    <ul class="ordered-list-clear">
        @foreach($stations as $station)
        <li>
            <a href="{{route("weer.land", $station->country->country)}}" title="Wat is de temperatuur in {{$station->country->country}}">
                <h2>De temperatuur in {{$station->country->country}}</h2>
                <p class="year-label">
                    <span class="label">LAND</span>
                </p>
            </a>
        </li>
        @endforeach
    </ul>
</div>
@endif
