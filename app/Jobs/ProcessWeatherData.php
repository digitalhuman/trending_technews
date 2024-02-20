<?php

namespace App\Jobs;

use App\Models\Country;
use App\Models\ICAOLocation;
use App\Models\Observation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessWeatherData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Run as long as it takes
     * @var int
     */
    public int $timeout = 0;

    private array $data = [];
    private string $country = "";

    private array $cities = [
        "EDDT" => "Berlin Tegel",
        "EDDB" => "Berlin Schönefeld",
        "EDDW" => "Bremen",
        "EDHI" => "Hamburg Finkenwerder",
        "LEVC" => "Valencia",
        "LEAL" => "Alicante/Elche",
        "GCTS" => "Tenerife",
        "LEBL" => "Barcelona–El Prat",
        "GCFV" => "Fuerteventura",
        "LPFR" => "Faro",
        "LPPR" => "Porto",
        "LPPT" => "Lisabon",
        "LPBJ" => "Beja",
        "LPAZ" => "Vila do Porto",
        "LPPD" => "Ponta Delgada",
        "LEMO" => "Seville",
        "GCLP" => "Las Palmas",
        "LERT" => "Cadiz",
        "LEMH" => "Menorca",
        "LEAM" => "Almeria",
        "GCXO" => "Tenerife (North)",
        "LEMD" => "Madrid",
        "LETO" => "Madrid",
        "GCLA" => "La Palma",
        "EHEH" => "Eindhoven",
        "EHDL" => "Arnhem",
        "EHVK" => "Volkel",
        "EHRD" => "Rotterdam",
        "EHGG" => "Groningen",
        "EHBK" => "Maastricht",
        "EHGR" => "Gilze Rijen",
        "EHAM" => "Amsterdam",
        "EHSC" => "Goeree",
        "EHWO" => "Bergen",
        "ESCM" => "Uppsala",
        "ESNN" => "Sundsvall",
        "ESGJ" => "Jonkoping",
        "ESGP" => "Gotenborg",
        "ESOK" => "Karlstad",
        "ESNZ" => "Ostersund",
        "ESSB" => "Stockholm",
        "ESGG" => "Gotenborg",
        "ESMQ" => "Kalmar",
        "ESMV" => "Varnamo",
        "LIEO" => "Olbia",
        "LIEB" => "Cape Bellavista",
        "LIEC" => "Cape Corbonara",
        "LIED" => "Decimomannu",
        "LIEE" => "Cagliari",
        "LIEA" => "Alghero",
        "LEGE" => "Gerona",
        "LERS" => "Reus",
        "LELL" => "Sabadell",
        "LEDA" => "Lleida",
        "EHJA" => "J6-A HELIPAD OIL PLATFORM",
        "EHVL" => "Vlieland",
        "EHJR" => "K13-A",
        "EHKV" => "K14-FA-1C",
        "EHMA" => "AWG-1",
        "EHMG" => "L9-FF-1",
        "EHPG" => "P11-B De Ruyter",
        "EHSA" => "Euro Platform",
        "EHHW" => "Buitengaats",
        "EHFS" => "Vlissingen",
        "EHLW" => "Leeuwarden",
        "EHAK" => "A12-CPP HELIPAD OIL PLATFORM",
        "EHDV" => "D15-FA-1 HELIPAD OIL PLATFORM",
        "EHFD" => "F3 - NETHERLANDS",
        "EHKD" => "De Kooy",
        "EHLE" => "Lelystad",
    ];

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $data = [], string $country = "NL")
    {
        $this->data = $data;
        $this->country = $country;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try
        {
            $total_records = count($this->data);
            $records = [];

            \Log::info("Processing weather data for {$this->country}. Total records: {$total_records}");
            //station,valid,lon,lat,elevation,tmpc,drct,sped,gust_mph,p01m

            //First line is column names
            for ($i = 1; $i < $total_records; $i++) {
                $line = $this->data[$i];

                if (!isset($line[1])) {
                    break;
                }

                $ts = strtotime($line[1]);
                $year = date("Y", $ts);
                $month = date("n", $ts);
                $lng = $line[2];
                $lat = $line[3];

                $elevation = ($line[4] === "M" ? null : $line[4]);
                $temp = ($line[5] === "M" ? null : $line[5]);
                $wind_dir = ($line[6] === "M" ? null : $line[6]);
                $wind_spd = ($line[7] === "M" ? null : $line[7]);
                $gust = ($line[8] === "M" ? null : $line[8]);
                $participation = ($line[9] === "M" ? null : $line[9]);

                $country = Country::select("id")->where("code", $this->country)->first();
                $icao_location = ICAOLocation::where("ICAO", $line[0])->first();

                $records[] = [
                    "icao_id" => $icao_location->id,
                    "observation_datetime" => date("Y-m-d H:i:s", $ts),
                    "observation_year" => $year,
                    "observation_month" => $month,
                    "latitude" => $lat,
                    "longitude" => $lng,
                    "city" => $icao_location->name,
                    "actual_temp" => $temp,
                    "wind_dir" => $wind_dir,
                    "wind_spd" => $wind_spd,
                    "country_id" => $country->id,
                    "elevation" => $elevation,
                    "wind_gust" => $gust,
                    "participation" => $participation
                ];
            }

            \Log::info("Records processed. Now inserting them.");

            $chunks = array_chunk($records, 10000);
            foreach ($chunks as $chunk) {
                dispatch(new InsertObservationData($chunk));
            }

            \Log::info("Insert jobs dispatched.");

        }catch(\Exception $err)
        {
            \Log::error($err->getMessage());
            \Log::info($err->getTraceAsString());
            \Log::info("Processing FAILED for country {$this->country}.");
            die();
        }

        \Log::info("Processing done for country {$this->country}.");
    }
}
