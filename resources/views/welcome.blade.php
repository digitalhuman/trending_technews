@extends('themes/main')

@section("body")
    <div class="transform-vcenter-container">
        <header class="bg_dark_orange w100 container-fluid">
            <h1>Hoe warm is het in? {{$data->name}}/{{$data->country}}</h1>
        </header>
        <div class="transform-absolute border rounded">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        @component("components/temp_min_max", ["data" => $data, "last" => $last_observation])
                        @endcomponent
                    </div>
                </div>
            </div>
        </div>
        <ins class="adsbygoogle"
             style="display:block; text-align:center;"
             data-ad-layout="in-article"
             data-ad-format="fluid"
             data-ad-client="ca-pub-8988498339215782"
             data-ad-slot="4523463396"></ins>
    </div>
    <div class="container-fluid">
        <div class="row-fluid">
            @component("components/list_all_cities", ["observations" => $observations])
            @endcomponent
        </div>
    </div>
    <div class="container-fluid">
        <div class="col-sm-6">
            @component("components/list_available_countries")
            @endcomponent
        </div>
        <div class="col-sm-6"></div>
    </div>
@endsection
