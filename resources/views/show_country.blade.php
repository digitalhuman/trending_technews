@extends("themes/main")
@section("body")

    <div class="transform-vcenter-container">
        <header class="bg_dark_orange w100 container-fluid">
            <h1 class="h1">Hoe warm is het in? {{$country->country}}</h1>
        </header>
        <div class="container-fluid">
            @component("components/list_all_cities", ["observations" => $observations])
            @endcomponent
        </div>
    </div>
    <div class="container-fluid">
        <div class="row-fluid">
            <div class="col-sm-6">
                @component("components.list_country_cities", ["stations" => $country->icao_locations])
                @endcomponent
            </div>
            <div class="col-sm-6">
                @component("components.list_hotest_cities_country", ["stations" => $hottest, "country" => $country])
                @endcomponent
            </div>
        </div>
    </div>

@endsection
