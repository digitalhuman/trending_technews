<?php

namespace App\Traits;

use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\Http;

trait GetOGImageTag
{
    /**
     * Get the OG image tag
     * @param $url De URL to the page
     * @return false|string
     */
    protected function getOgImage($url): false|string
    {
        // Gebruik de Http facade om de HTML-inhoud van de URL op te halen
        $response = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
        ])->get($url);

        // Controleer of het verzoek succesvol was
        if ($response->successful()) {
            $html = $response->body();

            try
            {
                // Gebruik de DomCrawler component om door de HTML te navigeren
                $crawler = new Crawler($html);

                // Zoek naar de og:image meta tag
                $ogImage = $crawler->filter('meta[property="og:image"]')->attr('content');

                // Controleer of de og:image tag is gevonden
                if (!empty($ogImage)) {
                    return $ogImage;
                }

            }catch (\Exception $err)
            {
                //
            }
        }

        return false;
    }
}