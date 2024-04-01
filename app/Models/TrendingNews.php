<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use IntlDateFormatter;
use Illuminate\Database\Eloquent\Builder;
use App\Traits\CreateSlugTrait;

class TrendingNews extends Model
{
    use HasFactory;
    use CreateSlugTrait;

    protected $fillable = [
        "title",
        "description",
        "sources",
        "keywords",
        "link",
        "img_urls",
        "published_at",
        "signature",
        "views"
    ];

    protected $casts = [
        "published_at" => "datetime",
        "keywords" => "array",
        "img_urls" => "array",
        "sources" => "array"
    ];

    protected $appends = [
        "slug"
    ];

    public function getSlugAttribute():string
    {
        return $this->createSlug($this->title);
    }

    /**
     * @param Builder $query
     * @param int $month
     * @param int $year
     * @return void
     */
    public function scopeMonth(Builder $query, int $month = 0, int $year = 0)
    {
        if($month !== 0){
            $query->whereRaw("MONTH(published_at) = {$month} AND YEAR(published_at) = {$year}");
        }
    }
    public function scopeTag(Builder $query, string $tag)
    {
        $query->where("keywords", "LIKE", "%{$tag}%");
    }
    public function scopePopular(Builder $query)
    {
        $query->orderBy("views", "DESC");
    }

    /**
     * Format date to presentation
     * @param string $date
     * @param string $format
     * @return false|string
     */
    public static function formatDate(string $date, string $format = "EEEE, d MMMM H:mm"): ?string
    {
        setlocale(LC_ALL, "nl_NL");

        $formatter = self::getPresentationDateFormatter($format);
        $date = $formatter->format(
            strtotime($date)
        );

        return ($date !== false ? $date : null);
    }

    /**
     * Get date formatter
     * @return IntlDateFormatter|null
     */
    public static function getPresentationDateFormatter(string $format = "EEEE, d MMMM H:mm"): ?IntlDateFormatter
    {
        setlocale(LC_ALL, "nl_NL");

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
     * Fix single keyword record
     * @return array|mixed|string[]
     */
    public function getKeywordsAttribute()
    {
        $keywords = json_decode($this->attributes["keywords"], true);
        if(is_array($keywords) && count($keywords) > 1){
            return $keywords;
        }else{
            return preg_split("#,#", $keywords[0], -1, PREG_SPLIT_NO_EMPTY);
        }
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
