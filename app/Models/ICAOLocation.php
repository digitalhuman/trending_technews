<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ICAOLocation extends Model
{
    use HasFactory;

    protected $table = "icao_locations";

    protected $fillable = [
        "ICAO",
        "name",
        "latitude",
        "longitude",
        "elevation",
        "start_year",
        "country_id"
    ];

    public function observations(): HasMany
    {
        return $this->hasMany(Observation::class,"icao_id", "id");
    }

    public function country(): HasOne
    {
        return $this->hasOne(Country::class, "id", "country_id");
    }
}
