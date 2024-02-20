@extends("themes/main")
@section("body")

    @if(!$data)
        <div>Geen data</div>
    @endif
    <div class="transform-vcenter-container">
        <header class="bg_dark_orange w100 container-fluid">
            @if($last_observation)
            <?php
                $lat = $last_observation->latitude;
                $lng = $last_observation->longitude;
                if(!empty($lng) && !empty($lng)) {
                    $url = "https://www.google.com/maps/search/{$lat},{$lng}/@{$lat},{$lng},13z";
                }else{
                    $url = "#!";
                }
            ?>
            @endif
            <a class="text-dark" href="{{$url}}" title="Google Maps location of {{$last_observation->city}}" target="_blank">
                <h1 class="h1">Hoe warm is het in? {{$last_observation->city}}/{{$last_observation->country->country}}</h1>
            </a>
        </header>

        <div class="transform-absolute">
            @component("components/temp_min_max", ["data" => $data, "last" => $last_observation])
            @endcomponent
        </div>
    </div>
    <div class="container-fluid">
        <div class="row-fluid">
            <div class="col-sm-6">
                @component("components/city_year_alternatives", ["observation_years" => $icao_observation_years])
                @endcomponent
            </div>
            <div class="col-sm-6">
                @component("components/show_month_list")
                @endcomponent
            </div>
        </div>
    </div>
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-format="fluid"
         data-ad-layout-key="-fb+5w+4e-db+86"
         data-ad-client="ca-pub-8988498339215782"
         data-ad-slot="7500146379"></ins>

    <div class="container-fluid bg-light-orange">
        <div class="row-fluid">
            <div class="col-sm-6">
                @component("components/list_available_countries")
                @endcomponent
            </div>
            <div class="col-sm-6">
                @component("components.list_hotest_cities_country", ["stations" => $hottest, "country" => $country])
                @endcomponent
            </div>
        </div>
    </div>
@endsection
