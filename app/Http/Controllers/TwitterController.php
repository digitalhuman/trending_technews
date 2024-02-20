<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Noweh\TwitterApi\Client;

class TwitterController extends Controller
{
    protected $client_id = "";
    protected $client_secret = "";

    protected $api_key = "";
    protected $api_secret = "";

    protected $redirect_uri = "";

    protected $oauth_access_token = "";
    protected $oauth_access_secret = "";

    protected Client $client;


    public function __construct()
    {
        $this->client_id = config("services.twitter.client_id");
        $this->client_secret = config("services.twitter.client_secret");
        $this->redirect_uri = config("services.twitter.redirect_uri");
        $this->oauth_access_token = config("services.twitter.oauth_access_token");
        $this->oauth_access_secret = config("services.twitter.oauth_access_secret");
        $this->api_key = config("services.twitter.api_key");
        $this->api_secret = config("services.twitter.api_secret");

        $settings = [
            "account_id" => "",
            "access_token" => $this->oauth_access_token,
            "access_token_secret" => $this->oauth_access_secret,
            "consumer_key" => $this->api_key,
            "consumer_secret" => $this->api_secret,
            "bearer_token" => ""
        ];
        $this->client = new Client($settings);
    }

    public function auth2()
    {
    }

    public function callback2(Request $request)
    {

    }
}
