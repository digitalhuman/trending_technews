<?php

namespace App\Console\Commands;

use App\Providers\RSSServiceProvider;
use App\Services\ArsTechnicaService;
use App\Services\BleepingComputerService;
use App\Services\CSOOnlineService;
use App\Services\DarkReadingService;
use App\Services\GoogleTrendService;
use App\Services\NSCSNLService;
use App\Services\SecurityMagazinService;
use App\Services\KrebsOnSecurityService;
use App\Services\TechCrunchService;
use App\Services\TechNewsWorld;
use App\Services\TechRadar;
use App\Services\TechWorldNews;
use App\Services\TheHackerNewsService;
use App\Services\TheRecordService;
use App\Services\TheVerge;
use App\Services\TomsHardwareService;
use App\Services\TrendingTechNewsService;
use App\Services\WiredService;
use App\Services\YahooNews;
use Illuminate\Console\Command;

class ReadRSS extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rss:read {provider}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Read RSS feed';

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
        $provider = $this->argument("provider");
        \Log::info("Reading RSS feed {$provider}.");

        switch($provider){
            case "securitymag":
                $service = new SecurityMagazinService();
                break;
            case "krebsonsec":
                $service = new KrebsOnSecurityService();
                break;
            case "thehackernews":
                $service = new TheHackerNewsService();
                break;
            case "therecord":
                $this->info("Heeft ons IP geblocked.");
                break;
            case "csoonline":
                $service = new CSOOnlineService();
                break;
            case "darkreading":
                $service = new DarkReadingService();
                break;
            case "tomshardware":
                $service = new TomsHardwareService();
                break;
            case "arstechnica":
                $service = new ArsTechnicaService();
                break;
            case "techcrunch":
                $service = new TechCrunchService();
                break;
            case "ncsc-nl":
                $service = new NSCSNLService();
                break;
            case "wired" :
                $service = new WiredService();
                break;
            case "techradar":
                $service = new TechRadar();
                break;
            case "techworldnews":
                $service = new TechWorldNews();
                break;
            case "yahoonews":
                $service = new YahooNews();
                break;
            case "googletrends":
                $service = new GoogleTrendService();
                break;
            case "trendingtechnews":
                $service = new TrendingTechNewsService();
                break;
            case "theverge":
                $service = new TheVerge();
                break;
            case "bleepingcomputer":
                $service = new BleepingComputerService();
                break;
        }
        $provider = new RSSServiceProvider($service);
        $provider->read();

        \Log::info("END reading RSS feed {$provider}.");

        return 0;
    }
}
