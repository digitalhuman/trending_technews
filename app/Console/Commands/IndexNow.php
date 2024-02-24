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
    protected $signature = 'bing:indexnow {url}';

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
        $url = $this->argument("url");

        $post = [
            "host" => "www.trendingtech.news",
            "key" => "4c8bada9542e4b6da9150bf766634701",
            "keyLocation" => "https://www.trendingtech.news/4c8bada9542e4b6da9150bf766634701.txt",
            "urlList" => [
                $url
            ]
        ];
        $response = Http::withHeaders([
                "Content-Type" => "application/json"
            ])
            ->post("https://api.indexnow.org/IndexNow", $post);

        return 0;
    }
}
