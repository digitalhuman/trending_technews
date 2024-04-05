<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait GetCVEDetailsTrait
{
    /**
     * Get CVE details
     * @param string $cve_code CVE-2023-23204
     * @return false
     */
    public function getCVEDetails(string $cve_code = "")
    {
        if(!empty($cve_code)) {
            //https://cve.mitre.org/cgi-bin/cvename.cgi?name=CVE-2023-23204
            //https://nvd.nist.gov/vuln/detail/CVE-2023-50333
            //https://www.cvedetails.com/cve/CVE-2024-23225/
            $response = Http::withHeaders([
                "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
            ])
                ->get("https://www.cvedetails.com/cve/{$cve_code}");
            if($response->successful()){
                return $this->getBody($response->body());
            }

        }
        return false;
    }

    /**
     * @param string $page
     * @return string
     */
    private function getBody(string $page): string
    {
        $html_body = $this->cleanHtmlBody($page);

        //Grab only the <body> element to save data
        if(preg_match('/<body[^>]*>(.*?)<\/body>/is', $html_body, $matches)) {
            return trim(strip_tags((string)$matches[0]));
        }

        return strip_tags($html_body);
    }

    /**
     * Clean and fix HTML body
     * @param string $html
     * @return string
     */
    private function cleanHtmlBody(string $html = "")
    {
        $tidy_config = array(
            'output-xhtml' => true, // Zet de output om naar XML
            'input-xml' => false, // Gaat ervan uit dat de input HTML is
            'add-xml-decl' => true, // Voegt XML-declaratie toe aan het begin
            'indent' => true, // Netjes inspringen voor leesbaarheid
            'wrap' => 0 // Voorkomt wrapping om de leesbaarheid te verbeteren,
        );

        $tidy = new \Tidy();
        $tidy->parseString(
            $html,
            $tidy_config,
            'utf8'
        );
        $tidy->cleanRepair();
        return tidy_get_output($tidy);
    }
}