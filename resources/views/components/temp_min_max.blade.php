<div class="container-fluid text-dark">
    <div class="row">
        <label>Meest recente meting</label>
        <h1>{{$last->actual_temp}}&deg;C</h1>
        <span>Wind {{round($last->wind_spd,1)}} mi/h at {{(float)$last->wind_dir}}&deg;</span><br />
        Last updated: <time class="muted" datetime="{{$last->observation_datetime}}">{{$last->observation_datetime}}</time>
    </div>
    <hr/>
    <div class="row">
        <label>Gemiddeld deze maand</label>
        <h3>{{round($data->AVGTEMP_MONTH,0)}}&deg;C</h3>
        <label>Maximum deze maand</label>
        <h3>{{round($data->MAXTEMP_MONTH,0)}}&deg;C</h3>
    </div>
</div>
