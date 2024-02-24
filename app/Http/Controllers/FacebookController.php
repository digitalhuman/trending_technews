<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FacebookController extends Controller
{
    protected string $client_id = "";
    protected string $client_secret = "";

    protected string $redirect_uri = "";

    protected string $oauth_access_token = "";

    protected string $fb_api_url = "https://graph.facebook.com";


    public function __construct()
    {
        $this->client_id = config("services.facebook.client_id");
        $this->client_secret = config("services.facebook.client_secret");
        $this->redirect_uri = config("services.facebook.redirect_uri");
    }

    public function auth2()
    {
        $session_state = uniqid();
        session(["session_state" => $session_state]);

        $params = http_build_query([
            "client_id" => $this->client_id,
            "redirect_uri" => $this->redirect_uri,
            "state" => $session_state
        ]);

        return redirect("https://www.facebook.com/v19.0/dialog/oauth?".$params);
    }

    public function callback(Request $request)
    {
        $params = [
            "client_id" => $this->client_id,
            "client_secret" => $this->client_secret,
            "redirect_uri" => $this->redirect_uri
        ];
        if($request->has("state")) {
            if($request->has("code")) {
                $params["code"] = $request->get("code");

                $response = Http::get("https://graph.facebook.com/v19.0/oauth/access_token?" . http_build_query($params));
                $access_token = $response->json("access_token");

                $params = [
                    "client_id" => $this->client_id,
                    "client_secret" => $this->client_secret,
                    "grant_type" => "fb_exchange_token",
                    "fb_exchange_token" => $access_token
                ];
                $response = Http::get("https://graph.facebook.com/v19.0/oauth/access_token?" . http_build_query($params));
                \Log::info("Facebook access token:");
                \Log::info($response->json("access_token"));

            }else {
                \Log::info($request->all());
            }
        }

    }
}
