<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\ICAOLocation;
use App\Repositories\ObservationRepo;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    /**
     * @param Request $r
     * @param string $country
     * @return void
     */
    public function getTemp(Request $r, string $country)
    {
        $repo = new ObservationRepo();
        $icao = ICAOLocation::where("country_id", 149)->first();
        dd($icao);

    }
}