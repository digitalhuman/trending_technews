<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait GetGoogleTrendTrait
{
    /**
     * Get Google Trend URL
     * @param string $url
     * @return array|false|null
     */
    private function getTrendUrl(string $url): ?array
    {
        $request = Http::get($url);
        if($request->successful()){
            $data = preg_split('#\n#', $request->body(), 2);
            if(count($data) === 2) {
                return json_decode($data[1], true);
            }
        }

        return null;
    }
}
