<?php

namespace App\Jobs;

use App\Models\Observation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use MetarDecoder\Entity\Value;
use MetarDecoder\MetarDecoder;

class ProcessCurrentMetar implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private string $endpoint = "";
    private Collection $stations;

    /**
     * 1 m/s == mile per hour
     * @var float
     */
    private float $ms_mh = 2.2369362920544;


    /**
     * Create a new job instance.
     * @param string $endpoint
     * @param Collection $stations
     * @return void
     */
    public function __construct(string $endpoint, Collection $stations)
    {
        $this->endpoint = $endpoint;
        $this->stations = $stations;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->stations as $station) {
            $url = sprintf($this->endpoint, strtoupper($station->ICAO));
            $metar_data = @file($url);
            if ($metar_data !== false) {

                $decoder = new MetarDecoder();
                $decoded = $decoder->parse($metar_data[1]);

                if ($decoded->isValid()) {
                    try {

                        //Date time
                        $observation_ts = strtotime($metar_data[0]);

                        //wind
                        $wind = $decoded->getSurfaceWind();
                        $wind_spd = $wind->getMeanSpeed()->getValue();
                        $wind_spd = number_format(($wind_spd * $this->ms_mh), 2, ".", "");
                        if ($wind->getMeanDirection()) {
                            $wind_dir = $wind->getMeanDirection()->getValue();
                        } else {
                            $wind_dir = null;
                        }
                        //temp
                        $temp = $decoded->getAirTemperature();
                        $tempc = (new Value($temp, Value::DEGREE_CELSIUS))->getValue();
                        //clouds
                        $clouds = $decoded->getClouds();

                        Observation::firstOrCreate([
                            "icao_id" => $station->id,
                            "city" => $station->name,
                            "observation_datetime" => date("Y-m-d H:i:s", $observation_ts),
                            "observation_year" => date("Y", $observation_ts),
                            "observation_month" => date("n", $observation_ts),
                            "actual_temp" => ($tempc ? $tempc->getValue() : null),
                            "country_id" => $station->country_id,
                            "wind_spd" => $wind_spd,
                            "wind_dir" => $wind_dir,
                            "clouds" => (isset($clouds[0]) ? $clouds[0]->getAmount() : null)
                        ]);

                    } catch (\Exception $err) {
                        \Log::error($err->getMessage());
                        \Log::info($err->getTraceAsString());
                    }

                } else {
                    \Log::info("Invalid METAR data for {$station->ICAO}");
                }
            }
        }
    }
}
