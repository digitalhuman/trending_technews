<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class IndexNow extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bing:indexnow {urls}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bing Indexnow';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $urls = $this->argument("urls");
        if(str_contains($urls, ",")){
            $urls = explode(",", $urls);
        }else{
            $urls = [
                $urls
            ];
        }

        \Log::info("IndexNow start");

        $post = [
            "host" => "www.trendingtech.news",
            "key" => "4c8bada9542e4b6da9150bf766634701",
            "keyLocation" => "https://www.trendingtech.news/4c8bada9542e4b6da9150bf766634701.txt",
            "urlList" => $urls
        ];
        $response = Http::withHeaders([
                "Content-Type" => "application/json"
            ])
            ->post("https://api.indexnow.org/IndexNow", $post);

        if(!$response->successful()){
            \Log::error("Can't index urls with IndexNow.");
            \Log::error($response->status());
        }

        return 0;
    }
}
