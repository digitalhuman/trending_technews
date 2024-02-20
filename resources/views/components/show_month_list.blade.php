<?php
$year = request()->segment(2, date("Y"));
$month = request()->segment(3, date("n"));
$country = request()->segment(4);
$city = request()->segment(5);
$country = \App\Models\Country::where("country", "LIKE", $country)->first();
?>
<div class="ordered-list-container">
    <h1 class="h1">Temperatuur per maand</h1>
    <ul class="ordered-list-clear">
        @for($i = 1; $i<=12; $i++)
        <?php
            $dateObj   = \DateTime::createFromFormat('!m', $i);
            $monthName = $dateObj->format('F');
            if(!empty($country)){

                $station = \App\Models\ICAOLocation::where("country_id", $country->id)
                    ->where("name", "LIKE", "%{$city}%")
                    ->first();

                if($station){

                    $available = \App\Models\Observation::where("observation_month", $i)
                    ->where("observation_year", $year)
                    ->where("country_id", $country->id)
                        ->where("icao_id", $station->id)
                    ->first();

                if(!empty($available)):
        ?>
        <li>
            <a class="text-blue-dark" href="/weather/{{$year}}/{{$i}}/{{$country->country}}/{{$city}}" title="Wat is de temperatuur in {{$city}} in de maand {{$monthName}}?">
                <h2>Temperatuur in {{$monthName}}</h2>
                <p class="year-label">
                    <span class="label">TEMPERATUUR</span>
                </p>
            </a>
        </li>
        <?php  endif; }} ?>
        @endfor
    </ul>
</div>
