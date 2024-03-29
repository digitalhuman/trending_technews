<?php

namespace App\Traits;

use App\Models\TrendingNews;

trait CheckTitleExistsTrait
{
    /**
     * Check title exists
     * @param string $title Article title
     * @return bool
     */
    private function titleExists(string $title = "")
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