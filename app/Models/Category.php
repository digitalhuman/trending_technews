<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        "category"
    ];

    public function articleCategories(): HasMany
    {
        return $this->hasMany(ArticleCategory::class, "category_id", "id");
    }

    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(TrendingNews::class, 'article_categories', 'category_id', 'article_id');
    }
}
