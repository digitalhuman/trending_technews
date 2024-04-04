<?php

namespace App\Http\Controllers;

use App\Providers\RSSServiceProvider;
use App\Services\GoogleTrendService;
use App\Services\TechCrunchService;
use App\Services\TechNewsWorld;
use App\Services\TechRadar;
use App\Services\TechWorldNews;
use App\Services\TheRecordService;
use App\Services\WiredService;
use App\Services\YahooNews;
use App\Traits\CreateSlugTrait;
use App\Traits\GetCVEDetailsTrait;
use App\Traits\WriteArticleTrait;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\TrendingNews;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use App\Traits\AskGPTTrait;
use Illuminate\Support\Facades\Artisan;
use Google\Client as GoogleClient;
use GuzzleHttp\Client as HttpClient;

class GeneralController extends Controller
{
    use AskGPTTrait;
    use CreateSlugTrait;
    use GetCVEDetailsTrait;
    use WriteArticleTrait;

    public function victor(Request $request)
    {
        $service = new GoogleTrendService();
        $service->read();
    }

    //Index page
    public function homepage()
    {
        $items = TrendingNews::orderBy("published_at", "DESC")
            ->get()
            ->take(35);
        return view("homepage")->with([
            "articles" => $items
        ]);
    }

    /**
     * @return Application|Factory|View
     */
    public function privacy()
    {
        return view("privacy_policy");
    }

    /**
     * @return Application|Factory|View
     */
    public function terms()
    {
        return view("terms_conditions");
    }

    public function aboutUs()
    {
        $articles = TrendingNews::orderBy("published_at", "DESC")
            ->get()
            ->take(15);

        return view("about-us")->with([
            "articles" => $articles
        ]);
    }

    public function getContact()
    {
        return view("contact-form")->with(["articles" => []]);
    }

    /**
     * @param ContactFormRequest $request
     * @return void
     */
    public function postContact(ContactFormRequest $request)
    {
        $articles = TrendingNews::orderBy("published_at", "DESC")
            ->get()
            ->take(15);
        return view("thanks")->with(["articles" => $articles]);
    }
}