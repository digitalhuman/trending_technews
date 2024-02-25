<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait AskGPTTrait
{
    private $openai_access_token = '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';

    private $openai_model = 'gpt-4-turbo-preview';

    /**
     * Get article summary from URL
     * @param string $url
     * @return string|null
     */
    public function getArticleSummary(string $url): ?string
    {
        $response = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
        ])
            ->get("{$url}");

        $message = "Lees dit artiekel en geef mij een korte samenvatting terug, in het Nederlands, zonder spel en grammatica fouten. Let op het correct gebruik van leestekens en hoofd- en kleine letters. Retourneer de samenvatting zonder extra tekst of toevoegingen. %s";
        $summary = $this->askChatGPT(
            sprintf($message, strip_tags($response->body()))
        );
        return trim(strip_tags($summary));
    }

    /**
     * Ask ChatGPT
     * @param string $question
     * @return array|false|mixed
     */
    public function askChatGPT(string $question): ?string
    {
        $params = [
            "model" => $this->openai_model,
            "messages" => [
                [
                    "role" => "user",
                    "content" => $question
                ]
            ]
        ];
        $request = Http::withToken($this->openai_access_token)
            ->withHeaders([
                "Content-Type" => "application/json"
            ])
            ->post("https://api.openai.com/v1/chat/completions", $params);

        if($request->successful()){
            $response = current($request->json()["choices"]);
            return (trim($response["message"]["content"]) ?? null);
        }else{
            $error = $request->json("error")["type"];
            switch($error){
                case "billing_not_active":
                case "insufficient_quota":
                    @mail("vangelier@hotmail.com,victor@thecodingcompany.se", "Trending Tech", "OpenAI payment reminder!",
                        null, "-f no-reply@trendingtech.news");
                    break;
            }
            \Log::error($request->json("error"));
        }

        return null;
    }

    /**
     * Get OpenAI models
     * @return array|false|mixed
     */
    private function getOpenAIModels()
    {
        $req = Http::withToken($this->openai_access_token)
            ->get("https://api.openai.com/v1/models");
        if($req->successful()){
            return $req->json();
        }

        return false;
    }
}
