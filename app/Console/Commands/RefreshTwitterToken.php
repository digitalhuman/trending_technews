<?php

namespace App\Console\Commands;

use App\Models\ApplicationAccessToken;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RefreshTwitterToken extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'twitter:refresh_token';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh Twitter access token';

    protected $client_id = "";
    protected $client_secret = "";

    protected $api_key = "";
    protected $api_secret = "";

    protected $redirect_uri = "https://www.trendingtech.news/oauth2/twitter/callback";

    protected $oauth_access_token = "";
    protected $oauth_access_secret = "";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->client_id = config("services.twitter.client_id");
        $this->client_secret = config("services.twitter.client_secret");
        $this->redirect_uri = config("services.twitter.redirect_uri");
        $this->oauth_access_token = config("services.twitter.oauth_access_token");
        $this->oauth_access_secret = config("services.twitter.oauth_access_secret");
        $this->api_key = config("services.twitter.api_key");
        $this->api_secret = config("services.twitter.api_secret");
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $token = ApplicationAccessToken::where("platform", "twitter")->first();
        if(!empty($token)){
            $params = [
                "refresh_token" => $token->refresh_token,
                "grant_type" => "refresh_token",
            ];
            $req = Http::asForm()
                ->withBasicAuth($this->client_id,$this->client_secret)
                ->post("https://api.twitter.com/2/oauth2/token", $params);
            if($req->successful()){
                $token->update([
                    "access_token" => $req->json("access_token"),
                    "refresh_token" => $req->json("refresh_token"),
                ]);
            }else{
                \Log::info("Refresh Twitter access_token failed.");
            }
        }

        return 0;
    }
}
