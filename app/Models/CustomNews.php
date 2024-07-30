<?php

namespace App\Models;

use App\Traits\CreateSlugTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomNews extends Model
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
     * Fix single keyword record
     * @return array|mixed|string[]
     */
    public function getKeywordsAttribute()
    {
        $keywords = json_decode($this->attributes["keywords"], true);
        if(is_array($keywords) && count($keywords) > 1){
            return $keywords;
        }elseif(!empty($keywords)){
            return preg_split("#,#", $keywords[0], -1, PREG_SPLIT_NO_EMPTY);
        }else{
            return [];
        }
    }
}
