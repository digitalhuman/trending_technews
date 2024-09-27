<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class RelatedArticles extends Model
{
    protected $table = "related_articles";
    protected $fillable = [
        "id",
        "related_articles",
        "related_keywords"
    ];

    protected $casts = [
        "related_articles" => "array",
        "related_keywords" => "array"
    ];

    protected function article()
    {
        return $this->belongsTo(TrendingNews::class, "id", "id");
    }
}
