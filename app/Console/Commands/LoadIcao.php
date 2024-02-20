<?php

namespace App\Console\Commands;

use App\Models\Country;
use App\Models\ICAOLocation;
use Illuminate\Console\Command;

class LoadIcao extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'icao:load';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Read ICAO stations CSV';

    /**
     * New updated data
     * @var string
     */
    private string $airport_codes = "https://raw.githubusercontent.com/davidmegginson/ourairports-data/main/airports.csv";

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
    public function handle(): int
    {
        /**
         * New data-set
         * "id","ident","type","name","latitude_deg","longitude_deg","elevation_ft","continent","iso_country","iso_region","municipality","scheduled_service","gps_code","iata_code","local_code","home_link","wikipedia_link","keywords"
         */

        $lines = file($this->airport_codes);
        $columns = $lines[0];

        for($i = 1; $i<count($lines); $i++):

            $data = str_getcsv($lines[$i], ",", '"');

            $icao = strtoupper($data[1]); //ICAO code
            $country_code = strtoupper(trim($data[8]));
            if(strlen($icao) === 4) {

                $country = Country::where("code", $country_code)->first();
                if ($country) {

                    $name = $this->stripString($data[3]); //Name

                    try {
                        $station = ICAOLocation::where("country_id", $country->id)
                            ->where("ICAO", $icao)
                            ->delete();
                        $station = ICAOLocation::firstOrCreate([
                            "country_id" => $country->id,
                            "ICAO" => $icao
                        ]);
                        $station->update([
                            "name" => mb_convert_encoding($name, "UTF-8", "UTF-8"),
                            "latitude" => $data[4],
                            "longitude" => $data[5],
                            "elevation" => ($data[6] === "NA" ? null : $data[6])
                        ]);
                    }catch(\Exception $err)
                    {
                        \Log::error($err->getMessage());
                        \Log::info($err->getTraceAsString());
                        break;
                    }
                }else{
                    \Log::info("Country {$country_code} does not exists.");
                }
            }else{
                \Log::info("Invalid ICAO code {$icao} for country {$country_code}");
            }

        endfor;

        return 0;
    }

    /**
     * Strip string special chars
     * @param string $name
     * @return string
     */
    private function stripString(string $name): string
    {
        return str_replace([
            "/",
            "\\",
            "+",
            "&",
            "=",
            "(", ")",
            "%",
            "#",
            "'",
            ",",
            ".",
            ":",
            "|",
            "`",
            "~",
            "*",
            "$",
            "!",
            '"'
        ],"", $name);
    }
}
