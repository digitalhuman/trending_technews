<?php

namespace App\Http\Controllers;

use App\Models\TrendingNews;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RedditController extends Controller
{
    protected string $client_id = "";
    protected string $client_secret = "";
    protected string $redirect_uri = "";

    protected string $base_url = "";
    protected string $access_token = "";
    protected string $mod_hash = "";

    public function __construct()
    {
        $this->base_url = config("services.reddit.base_url") ?? "";
        $this->client_id = config("services.reddit.client_id") ?? "";
        $this->client_secret = config("services.reddit.client_secret") ?? "";
        $this->redirect_uri = config("services.reddit.redirect_uri") ?? "";
        $this->access_token = config("services.reddit.access_token") ?? "";
        $this->mod_hash = config("services.reddit.mod_hash") ?? "";

        if (app()->environment("production")) {
            $this->redirect_uri = str_replace("staging", "www", $this->redirect_uri);
        }
    }

    public function test()
    {
        $nieuws = TrendingNews::orderBy("id", "DESC")->first();

        $article = [
            $nieuws->title,
            substr($nieuws->description, 0, 250)."....",
            "Tags: ".join(", ", $nieuws->keywords),
            "[Lees meer op Trending Tech Nieuws]({$nieuws->perm_url})"
        ];

        $params = [
            "title" => "Maak uw huisinrichting gemakkelijker met de nieuwe meta quest 3 layout app",
            "text" => join("\n\n", $article),
            "sr" => "technieuws",
            "kind" => "self",
            "uh" => $this->mod_hash
        ];

        $response = Http::withToken($this->access_token)
            ->withHeaders([
                "accept" => "application/json"
            ])
            ->asForm()
            ->post("https://oauth.reddit.com/api/submit", $params);

        if($response->json("success")){
            echo "<pre>";
            echo "Success<br/><br/>>";
            print_r($response->json("jquery"));
            echo "</pre>";
            die();
        }
        echo "<pre>";
        echo "False<br/><br/>";
        print_r($response->json("jquery"));

        die();
    }

    public function auth2()
    {
        $state = uniqid("reddit");
        //https://oauth.reddit.com/api/v1/authorize?client_id=CLIENT_ID&response_type=TYPE&
        //    state=RANDOM_STRING&redirect_uri=URI&duration=DURATION&scope=SCOPE_STRING

        $this->base_url = "https://oauth.reddit.com/api/v1";

        $params = http_build_query([
            "response_type" => "code",
            "client_id" => $this->client_id,
            "redirect_uri" => $this->redirect_uri,
            "scope" => "submit",
            "state" => $state,
            "duration" => "permanent"
        ]);

        return redirect("{$this->base_url}/authorize?".$params, 301);
    }

    public function callback(Request $request)
    {
        $this->base_url = "https://oauth.reddit.com/api/v1";

        $code = $request->get("code");
        $params = [
            "grant_type" => "authorization_code",
            "redirect_uri" => $this->redirect_uri,
            "code" => $code
        ];

        $response = Http::withBasicAuth($this->client_id, $this->client_secret)
            ->asForm()
            ->post($this->base_url."/access_token", $params);

        if($response->successful()){
            \Log::info("Reddit access_token");
            \Log::info($response->json("access_token"));
        }
    }
}