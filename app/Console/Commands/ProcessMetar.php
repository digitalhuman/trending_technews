<?php

namespace App\Console\Commands;

use App\Jobs\ProcessCurrentMetar;
use App\Models\ICAOLocation;
use App\Models\Observation;
use Illuminate\Console\Command;
use MetarDecoder\Entity\Value;
use MetarDecoder\MetarDecoder;

class ProcessMetar extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'metar:process {icao?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Download and process meta';

    /**
     * NOAA metar data
     * Alternative: https://nam.aviationweather.gov/cgi-bin/data/metar.php?ids=EHAM&format=raw
     * @var string
     * VIDP
     */
    private string $endpoint_url = "https://tgftp.nws.noaa.gov/data/observations/metar/stations/%s.TXT";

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
        $icao = $this->argument("icao");
        if ($icao) {

            $station = ICAOLocation::where("ICAO", strtoupper($icao))->first();
            if ($station) {
                dispatch(new ProcessCurrentMetar($this->endpoint_url, [$station]));
            }

        } else {
            $stations = ICAOLocation::all();
            \Log::info("Processing " . $stations->count()." stations.");
            $batches = $stations->chunk(10000);
            foreach ($batches as $batch) {
                dispatch(new ProcessCurrentMetar($this->endpoint_url, $batch));
            }
            \Log::info($stations->count() . " METAR stations queued.");
        }

        return 0;
    }
}
