<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        "country",
        "code",
        "lang"
    ];

    public function observations(): HasMany
    {
        return $this->hasMany(Observation::class);
    }

    public function icao_locations(): HasMany
    {
        return $this->hasMany(ICAOLocation::class);
    }
}
