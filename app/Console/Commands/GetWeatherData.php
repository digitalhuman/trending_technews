<?php

namespace App\Console\Commands;

use App\Jobs\DownloadWeatherData;
use App\Models\Country;
use App\Models\ICAOLocation;
use Illuminate\Console\Command;

class GetWeatherData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'weather:get_country_data
                            {country : 2 letter country}
                            {month? : Month}
                            {year? : Year}
                            {day? : Day}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Get weather country data <country> <month> <year>";

    private string $endpoint_url = "https://mesonet.agron.iastate.edu/cgi-bin/request/asos.py?";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $country = $this->argument("country");
        if($this->hasArgument("month")) {
            $month = (int)$this->argument("month");
        }else{
            $month = date("n");
        }
        if($this->hasArgument("year")) {
            $year = (int)$this->argument("year");;
        }else{
            $year = date("Y");
        }

        //If we have day specified
        $day = 0;
        if($this->hasArgument("day")) {
            $day = (int)$this->argument("day");;
        }

        //Get all weather stations
        $country = Country::where("code", $country)->first();
        $stations = ICAOLocation::select("ICAO")
            ->where("country_id", $country->id)
            ->get()
            ->unique("ICAO")
            ->pluck("ICAO");

        $station_count = $stations->count();
        $url_stations = "";
        foreach($stations as $icao){
            $url_stations .= "station={$icao}&";
        }
        $url_stations = substr($url_stations, 0, -1);

        //Add the stations to the URL
        $this->endpoint_url .= $url_stations;
        $this->endpoint_url .= "&data=tmpc&data=drct&data=sped&data=gust_mph&data=&data=p01m&tz=Etc%2FUTC&format=onlycomma&latlon=yes&elev=yes&missing=M&trace=T&direct=yes";
        $this->endpoint_url .= "&report_type=1&report_type=3&report_type=4";

        /**
         * year1=2023&month1=1&day1=1&year2=2023&month2=7&day2=20
         */
        $dateObj   = \DateTime::createFromFormat('!m', $month);
        $monthName = $dateObj->format('F');

        $lastDate = new \DateTime('last day of '.$monthName." {$year}");
        $firstDate = new \DateTime('first day of '.$monthName." {$year}");

        $url_args = [
            "year1" => $year,
            "month1" => $firstDate->format("n"),
            "day1" => ($day === 0 ? $firstDate->format("j") : $day),
            "year2" => $year,
            "month2" => $lastDate->format("n"),
            "day2" => ($day === 0 ? $lastDate->format("j") : $day)
        ];
        //5 minute data :)
        $endpoint = $this->endpoint_url . "&" . http_build_query($url_args);

        \Log::info("Grabbing data for {$country->country}, total {$station_count} stations. Periode: {$monthName}/{$year}");

        dispatch(new DownloadWeatherData($endpoint, $country->code));

        return 0;
    }
}
