<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait GetCVEDetailsTrait
{
    /**
     * Get CVE details
     * @param string $cve_code
     * @return false
     */
    public function getCVEDetails(string $cve_code = "")
    {
        if(!empty($cve_code)) {
            //https://cve.mitre.org/cgi-bin/cvename.cgi?name=CVE-2023-23204
            $response = Http::withHeaders([
                "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
            ])
                ->get("https://cve.mitre.org/cgi-bin/cvename.cgi?name={$cve_code}");


        }
        return false;
    }
}