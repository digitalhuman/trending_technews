<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LinkedInController extends Controller
{
    protected $client_id = "773oftyzcu4u2t";

    protected $client_secret = "Voy4KqEXfS2aPG4q";

    protected $redirect_uri = "https://www.trendingtech.news/oauth/linkedin/callback";

    /**
     * Get authorization code
     * @return string|void
     */
    public function auth()
    {
        $state = uniqid();

        $url = http_build_query([
            "response_type" => "code",
            "client_id" => $this->client_id,
            "redirect_uri" => $this->redirect_uri,
            "state" => $state,
            "scope" => "w_member_social openid profile r_liteprofile rw_organization_admin w_organization_social r_organization_social"
        ]);

        return redirect("https://www.linkedin.com/oauth/v2/authorization?".$url, 301);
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
            ->post("https://www.linkedin.com/oauth/v2/accessToken", [
            "grant_type" => "authorization_code",
            "code" => $code,
            "client_id" => $this->client_id,
            "client_secret" => $this->client_secret,
            "redirect_uri" => $this->redirect_uri
        ]);
        if($req->successful()){

            $access_token = $req->json("access_token");
            \Log::info($access_token);

            return "Done";
        }
        return "Failed";
    }
}
