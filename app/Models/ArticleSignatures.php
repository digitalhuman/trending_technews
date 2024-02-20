<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleSignatures extends Model
{
    use HasFactory;

    protected $fillable = [
        "signature",
        "url"
    ];
}
