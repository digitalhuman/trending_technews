<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Observation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        "city",
        "icao_id",
        "observation_datetime",
        "actual_temp",
        "max_temp",
        "avg_temp",
        "latitude",
        "longitude",
        "country_id",
        "observation_year",
        "observation_month",
        "elevation",
        "wind_dir",
        "wind_spd",
        "participation",
        "wind_gust",
        "country_id",
        "clouds"
    ];

    /**
     * Observations by country
     * @param Builder $query
     * @param string $country
     * @return Builder
     */
    public function scopeByCountry(Builder $query, string $country = "NL"): Builder
    {
        return $query->whereHas("country", static function($sql)use($country) {
            $sql->where("country", $country)
                ->orWhere("code", $country);
        });
    }

    /**
     * Observations by ICAO
     * @param Builder $query
     * @param string $ICAO
     * @return Builder
     */
    public function scopeByICAO(Builder $query, string $sICAO = "DEL"): Builder
    {
        $icao = ICAOLocation::where("ICAO", $sICAO)->first();

        return $query->whereHas("icao_id", static function($sql)use($icao) {
            $sql->where("icao_id", $icao->id);
        });
    }

    protected $casts = [
        "actual_temp" => "float",
        "max_temp" => "float",
        "avg_temp" => "float",
        "observation_datetime" => "datetime:Y-m-d H:i:s"
    ];

    /**
     * Convert date/time to Europe
     * @param $value
     * @return string
     */
    public function getObservationDatetimeAttribute($value): string
    {
        return \Carbon\Carbon::parse($value)->setTimezone('Europe/Amsterdam')->toDateTimeString();
    }

    /**
     * Country relation
     * @return BelongsTo
     */
    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, "country_id", "id");
    }

    /**
     * ICAO station id
     * @return BelongsTo
     */
    public function icao(): BelongsTo
    {
        return $this->belongsTo(ICAOLocation::class, "icao_id", "id");
    }
}
