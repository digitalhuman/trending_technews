<?php

namespace App\Repositories;

use App\Models\Country;
use App\Models\ICAOLocation;
use App\Models\Observation;
use Illuminate\Support\Facades\Cache;

class ObservationRepo
{
    private int $year = 2024;
    private int $month = 30;

    public function __construct()
    {
        $this->year = date("Y");
        $this->month = date("n");
    }

    /**
     * Get Country by name
     * @param string $str_country
     * @return Country
     */
    public function getCountryByName(string $str_country): Country
    {
        return Cache::remember("country_{$str_country}", new \DateTime("+1hour"), function()use($str_country) {
            $country = Country::where("code", $str_country)
                ->orWhere("country", "LIKE", "{$str_country}")
                ->first();
            if (!$country) {
                return Country::where("code", "NL")->first();
            }
            return $country;
        });
    }

    /**
     * Get latest observations by country
     * @param string $country
     * @return array
     */
    public function getLastObservationsByCountry(string $country): array
    {
        $country = $this->getCountryByName($country);
        $observations = [];
        foreach ($country->icao_locations as $station) {

            $record = Observation::with("icao")
                ->where("icao_id", $station->id)
                ->where("observation_year", $this->year)
                ->where("observation_month", $this->month)
                ->where("country_id", $country->id)
                ->get()
                ->last();
            if (!empty($record)) {
                $observations[] = $record;
            }
        }

        return $observations;
    }

    /**
     * Get the warmest cities by country
     * @param string $str_country
     * @return mixed
     */
    public function getWarmestCityByCountry(string $str_country)
    {
        try
        {
            $country = Country::has("observations")
                ->where("country", "LIKE", "%{$str_country}%")
                ->first();

            return Cache::remember("hottest_{$country->id}", new \DateTime("+5min"), function () use ($country) {
                $data = $country->observations()
                    ->select([
                        \DB::raw("DISTINCT city"),
                        "actual_temp",
                        "observation_datetime",
                    ])
                    ->where("observation_year", date("Y"))
                    ->where("observation_month", date("n"))
                    ->whereRaw("DAY(observation_datetime) = DAY(now())")
                    ->orderBy("actual_temp", "DESC")
                    ->orderBy("observation_datetime", "DESC")
                    ->get();
                return $data->unique("city");
            });

        }catch(\Exception $err)
        {
            \Log::error("Error getting warmest cities for country {$str_country}");
            \Log::error($err->getTraceAsString());
        }

        return null;
    }

    /**
     * Get ICAO location/station
     * @param string $icao
     * @return mixed
     */
    public function getICAOLocation(string $icao)
    {
        $icao = ICAOLocation::where("icao", strtoupper($icao))
            ->has("observations")
            ->first();
        if(!$icao){
            $icao = ICAOLocation::where("icao", "EHAM")->first();
        }

        return $icao;
    }

    /**
     * Get last known observation
     * @param string $icao
     * @param int $year
     * @param int $month
     * @return mixed
     */
    public function getLastObservation(string $icao = "", int $year = 0, int $month = 0)
    {
        $this->setYearMonth($year, $month);
        $icao = $this->getICAOLocation($icao);

        $obj = $this;
        return Cache::remember("observation_{$icao->id}_{$this->year}_{$this->month}", new \DateTime("+5min"), function()use($icao, $obj) {
            return Observation::with("icao")
                ->where("icao_id", $icao->id)
                ->where("observation_year", $obj->year)
                ->where("observation_month", $obj->month)
                ->where("country_id", $icao->country_id)
                ->get()
                ->last();
        });
    }

    /**
     * Set yeah month
     * @param int $year
     * @param int $month
     * @return void
     */
    private function setYearMonth(int $year = 0, int $month = 0): void
    {
        $this->year = ($year === 0 ? $this->year : $year);
        $this->month = ($month === 0 ? $this->month : $month);
    }

    /**
     * Get available years for ICAO
     * @param int $icao_id
     * @return mixed
     */
    public function getAvailableYears(int $icao_id = 0)
    {
        $icao = ICAOLocation::find($icao_id);
        return Cache::remember("{$icao_id}_available_years", new \DateTime("now +2h"), function()use($icao) {
            return $icao->observations()
                ->select("observation_year")
                ->get()
                ->unique("observation_year");
        });
    }

    /**
     * @param string $icao
     * @param int $year
     * @param int $month
     * @return array
     */
    public function getMonthAvgMaxByICAO(string $icao = "", int $year = 0, int $month = 0): array
    {
        $this->setYearMonth($year, $month);

        $icao = ICAOLocation::where("ICAO", strtoupper($icao))->first();
        if(!$icao){
            $icao = ICAOLocation::where("ICAO", "EHAM")->first();
        }
        if (!$icao->has("observations")) {
            \Log::info("{$icao->ICAO} does not have observations.");
            $icao = ICAOLocation::where("country_id", $icao->country_id)->first();
        }

        $obj = $this;
        return Cache::remember("month_year_average_{$icao->id}_{$year}_{$month}", new \DateTime("+10min"), function()use($icao, $obj) {
            $avg = \DB::select(\DB::RAW("
                        SELECT b.`name`,c.country,
                        AVG(a.actual_temp) as AVGTEMP_MONTH,
                        MAX(a.actual_temp) as MAXTEMP_MONTH
                        FROM weerinfo.observations a
                        INNER JOIN icao_locations b ON a.icao_id=b.id
                        INNER JOIN countries c ON a.country_id=c.id
                        WHERE a.observation_year={$obj->year} AND a.observation_month={$obj->month} AND a.country_id={$icao->country_id} AND a.icao_id={$icao->id}
                        GROUP BY a.icao_id,a.observation_year,a.observation_month
                "));
            return $avg;
        });
    }
}
