<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShakeSpearNieuws extends Model
{
    use HasFactory;

    protected $fillable = [
        "title",
        "description",
        "sources",
        "images",
        "keywords",
        "signature",
        "published_at",
        "views"
    ];

    protected $casts = [
        "sources" => "array",
        "images" => "array",
        "keywords" => "array",
        "published_at" => "datetime"
    ];

    /**
     * Get date formatter
     * @return IntlDateFormatter|null
     */
    public static function getPresentationDateFormatter(string $format = "EEEE, d MMMM H:mm"): ?IntlDateFormatter
    {
        return datefmt_create(
            'nl-NL',
            IntlDateFormatter::FULL,
            IntlDateFormatter::FULL,
            'Europe/Amsterdam',
            IntlDateFormatter::GREGORIAN,
            $format
        );
    }

    /**
     * Increase view counter
     * @return void
     */
    public function increaseViews()
    {
        $this->update([
            "views" => ($this->views+1)
        ]);
        $this->refresh();
    }
}
