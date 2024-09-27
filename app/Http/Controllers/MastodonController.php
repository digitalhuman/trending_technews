<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MastodonController extends Controller
{
    protected string $client_id = "";
    protected string $client_secret = "";
    protected string $redirect_uri = "";

    protected string $base_url = "";

    public function __construct()
    {
        $this->base_url = config("services.mastodon_nl.base_url") ?? "";
        $this->client_id = config("services.mastodon_nl.client_id") ?? "";
        $this->client_secret = config("services.mastodon_nl.client_secret") ?? "";
        $this->redirect_uri = config("services.mastodon_nl.redirect_uri") ?? "";
        if(app()->environment("production")){
            $this->redirect_uri = str_replace("staging", "www", $this->redirect_uri);
        }

        /*
        $this->base_url = "https://mastodon.cloud";
        $this->client_id = "KDCOv-HahSRzcerA9paBQ5jH_gdGzRfcopncbCAF9mQ";
        $this->client_secret = "ehGGluGH9ESrHxQtUnx56Au0MsH5AfsDpokVS4aTVT0";
        $this->redirect_uri = config("services.mastodon.redirect_uri") ?? "";
        */

        //Infosec.exchange.
        /*
        $this->base_url = "https://infosec.exchange";
        $this->client_id = "D2vbCqyvcam1p-1jwdA96mefKt1Wu8iGpl4-Q2mnoxM";
        $this->client_secret = "diN1wzFb4xy8N6UmOMQjm6N1bu0W1OtHO5_Q9TvNaRU";
        $this->redirect_uri = "https://staging.trendingtech.news/oauth2/mastodon/callback";
        */
    }

    /**
     * Get authorization code
     * @return string|void
     */
    public function auth2()
    {
        $params = http_build_query([
            "response_type" => "code",
            "client_id" => $this->client_id,
            "redirect_uri" => $this->redirect_uri,
            "scope" => "read write"
        ]);

        return redirect("{$this->base_url}/oauth/authorize?".$params, 301);
    }

    /**
     * Callback function
     * @param Request $request
     * @return string
     */
    public function callback(Request $request)
    {
        $code = $request->get("code");
        $params = [
            "grant_type" => "authorization_code",
            "client_id" => $this->client_id,
            "client_secret" => $this->client_secret,
            "redirect_uri" => $this->redirect_uri,
            "scope" => "read write",
            "code" => $code
        ];

        $response = Http::post("{$this->base_url}/oauth/token", $params);
        if($response->successful()){
            \Log::info("Mastodon access_token");
            \Log::info($response->json("access_token"));
        }
    }
}
