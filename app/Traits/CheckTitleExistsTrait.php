<?php

namespace App\Traits;

use App\Models\TrendingNews;

trait CheckTitleExistsTrait
{
    /**
     * Check title exists
     * @param string $title Article title
     * @return bool|string
     */
    private function titleExists(string $title = ""): bool|string
    {
        //Prevent articles without a title to be added
        if(empty(trim($title))){
            return true;
        }

        $title = ucfirst(strtolower(trim($title)));
        $exists = TrendingNews::select("id")
            ->where("title", "LIKE", "%{$title}%")
            ->first();
        if(!empty($exists)){
            return true;
        }

        return $title;
    }
}