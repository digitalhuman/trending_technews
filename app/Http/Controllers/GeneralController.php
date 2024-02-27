<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use App\Models\TrendingNews;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use App\Traits\AskGPTTrait;
use Illuminate\Support\Facades\Artisan;
use Google\Client as GoogleClient;
use GuzzleHttp\Client as HttpClient;

class GeneralController extends Controller
{
    use AskGPTTrait;

    public function victor()
    {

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