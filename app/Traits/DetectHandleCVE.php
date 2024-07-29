<?php

namespace App\Traits;

use App\Jobs\WriteCVEArticle;

trait DetectHandleCVE
{
    /**
     * Detect and write CVE articles
     * @param string $text
     * @return bool
     */
    protected function handleCVE(string $text): bool
    {
        $regex = '/CVE-\d{4}-\d{4,}/';

        if(preg_match_all($regex, $text, $matches)){
            foreach($matches[0] as $CVE){
                dispatch(new WriteCVEArticle($CVE));
                return true;
            }
        }

        return false;
    }
}