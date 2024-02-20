<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait AskGPTTrait
{
    private $openai_access_token = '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';

    private $openai_model = 'gpt-3.5-turbo-16k-0613';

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
