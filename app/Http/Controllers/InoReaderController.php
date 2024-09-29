<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class InoReaderController extends Controller
{
    protected $client_id = "1000002750";

    protected $client_secret = "ZLOc1eCl9zlJzsmautbdJYpKbAydMOkj";

    protected $redirect_uri = "https://staging.trendingtech.news/oauth2/inoreader/callback";

    /**
     * Get authorization code
     * @return string|void
     */
    public function auth2()
    {
        $state = uniqid();

        $url = http_build_query([
            "response_type" => "code",
            "client_id" => $this->client_id,
            "redirect_uri" => $this->redirect_uri,
            "state" => $state,
            "scope" => "read write"
        ]);

        return redirect("https://www.inoreader.com/oauth2/auth?".$url, 301);
    }

    /**
     * Callback function
     * @param Request $request
     * @return string
     */
    public function callback(Request $request)
    {
        $code = $request->get("code");
        $state = $request->get("state");

        $req = Http::asForm()
            ->post("https://www.inoreader.com/oauth2/token", [
            "grant_type" => "authorization_code",
            "code" => $code,
            "client_id" => $this->client_id,
            "client_secret" => $this->client_secret,
            "redirect_uri" => $this->redirect_uri
        ]);
        if($req->successful()){

            $access_token = $req->json("access_token");
            \Log::info("InoReader access token");
            \Log::info($access_token);

            return "Done";
        }
        return "Failed";
    }
}
