<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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

        if(app()->environment("production")){
            $this->redirect_uri = str_replace("staging", "www", $this->redirect_uri);
        }
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     */
    public function delete(Request $request)
    {
        return response("User delete", 200);
    }

    public function index()
    {
        return view("facebook");
    }

    public function auth2()
    {
        $session_state = uniqid();
        session(["session_state" => $session_state]);

        $params = http_build_query([
            "client_id" => $this->client_id,
            "redirect_uri" => $this->redirect_uri,
            "state" => $session_state,
            "response_type" => "code",
            "scope" => "email,pages_show_list,business_management,pages_read_engagement,pages_manage_metadata,pages_read_user_content,pages_manage_posts"
        ]);
        return redirect("https://www.facebook.com/v19.0/dialog/oauth?".$params);
    }

    /**
     * Callback from Facebook
     * @param Request $request
     * @return void
     */
    public function callback(Request $request)
    {
        $params = [
            "client_id" => $this->client_id,
            "client_secret" => $this->client_secret,
            "redirect_uri" => $this->redirect_uri,
            "scope" => "email,pages_show_list,business_management,pages_read_engagement,pages_manage_metadata,pages_read_user_content,pages_manage_posts"
        ];
        if ($request->has("state")) {
            if($request->has("code")) {

                //Exchange code for access token
                $params["code"] = $request->get("code");

                $response = Http::get("https://graph.facebook.com/v19.0/oauth/access_token?" . http_build_query($params));
                $access_token = $response->json("access_token");

                $request->session()->put([
                    "access_token" => $access_token
                ]);

                //Exchange short-lived access token for long-lived
                $params = [
                    "client_id" => $this->client_id,
                    "client_secret" => $this->client_secret,
                    "grant_type" => "fb_exchange_token",
                    "fb_exchange_token" => $access_token
                ];
                $response = Http::get("https://graph.facebook.com/v19.0/oauth/access_token?" . http_build_query($params));
                $access_token = $response->json("access_token");

                //Get all pages from this account
                $response = Http::withToken($access_token)
                    ->get("https://graph.facebook.com/v19.0/me/accounts?fields=name,id,access_token");
                if($response->successful()){

                    //Find Trending Tech News page in the list
                    $pages = $response->json("data");
                    $trending_news = array_search(219516037919235, array_column($pages, "id"));
                    if($trending_news !== false){
                        $page = $pages[$trending_news];
                        \Log::info("Facebook access token:");
                        \Log::info($pages);
                    }
                }

            } else {
                \Log::info($request->all());
            }
        }

    }
}
