<?php

namespace App\Http\Controllers;

use App\Traits\CreateSlugTrait;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Response;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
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
    use CreateSlugTrait;

    public function victor(Request $request, string $tag)
    {
        $article = TrendingNews::find(792);
        $keywords = array_map(function($item){
            $s_encoding = mb_detect_encoding($item);
            $d_encoding = mb_convert_encoding($item, "utf-8", $s_encoding);
            return strtolower(trim(preg_replace("#\P{L}+#u", "-", $d_encoding)));
        }, $article->keywords);

        echo "<pre>".print_r($keywords, true)."</pre>";

        //$tag = filter_var(html_entity_decode($tag), FILTER_SANITIZE_FULL_SPECIAL_CHARS|FILTER_SANITIZE_ENCODED);
        //$tag = html_entity_decode($tag);
        $article = TrendingNews::where("keywords", "LIKE", "%{$tag}%")->first();
        dd($article);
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