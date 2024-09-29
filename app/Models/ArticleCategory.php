<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleCategory extends Model
{
    protected $fillable = [
        "article_id",
        "category_id"
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(TrendingNews::class, "article_id", "id");
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, "category_id", "id");
    }
}
