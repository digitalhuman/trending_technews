<?php

namespace App\Traits;

use App\Models\TrendingNews;
use Google\Client as GoogleClient;
use GuzzleHttp\Psr7\Response;

trait GoogleIndexTrait
{
    /**
     * Send to Google
     * @param string $url
     * @return bool
     */
    public function googleIndex(int $article_id = 0): bool
    {
        $article = TrendingNews::find($article_id);
        if (!empty($article)) {
            \Log::info("Google Index start");

            //Create URL
            $url = route("show.nieuws.article", [
                "year" => $article->published_at->format("Y"),
                "month" => $article->published_at->format("m"),
                "id" => $article->id,
                "title" => rawurlencode(trim($article->slug))
            ]);

            $client = new GoogleClient();
            $client->setAuthConfig(app_path("/../config/google_service.json"));
            $client->addScope('https://www.googleapis.com/auth/indexing');
            $httpClient = $client->authorize();
            $endpoint = 'https://indexing.googleapis.com/v3/urlNotifications:publish';
            $content = [
                "url" => $url,
                "type" => "URL_UPDATED"
            ];
            /** @var Response $response */
            $response = $httpClient->post($endpoint, ['body' => json_encode($content)]);
            if ($response->getStatusCode() === 200) {
                $content = $response->getBody()
                    ->getContents();
                $response_json = json_decode($content, true);
                if (isset($response_json["urlNotificationMetadata"])) {
                    \Log::info($response_json);
                    \Log::info("Google Index voltooid.");
                    return true;
                }
            } else {
                $content = $response->getBody()->getContents();
                \Log::info("Google Index failed.");
                \Log::info($content);
            }
        }

        return false;
    }
}