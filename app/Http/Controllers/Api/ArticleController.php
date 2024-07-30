<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateArticleRequest;
use App\Models\CustomNews;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;

class ArticleController extends Controller
{
    private array $allowed_ips = [
        "95.196.204.137",
        "127.0.0.1",
        "80.69.89.113",
        "2a01:7c8:bb0b:480:5054:ff:fe28:800b"
    ];

    /**
     * Create a custom article
     * @param CreateArticleRequest $request
     * @return void
     */
    public function store(CreateArticleRequest $request)
    {
        if($request->validated()){
            $article = CustomNews::create($request->validated());
            if(!$request->has("link")) {
                $article->update([
                    "link" => route("show.article", $article->id),
                ]);
            }
            $article->update([
                "published_at" => date("Y-m-d H:i:00")
            ]);

            return response(["id" => $article->id], 200);
        }
    }

    /**
     * Show article
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function show(Request $request, $id)
    {
        if(!in_array($request->getClientIp(), $this->allowed_ips)){
            \Log::info("Access denied for 'show': ". $request->getClientIp());
            return "Die";
        }

        $article = CustomNews::find($id);

        return view("internal-article")->with("article", $article);
    }

    /**
     * Show articles as RSS feed
     * @return Application|ResponseFactory|Response
     */
    public function index(Request $request)
    {
        if(!in_array($request->getClientIp(), $this->allowed_ips)){
            \Log::info("Access denied for 'index': ". $request->getClientIp());
            return "Die";
        }

        $items = CustomNews::orderBy("published_at", "DESC")->get();
        foreach($items as $item){
            $item->url = $item->link;
        }

        $xml = View::make('rss-feed', compact('items'))->render();

        return response($xml, 200, ['Content-Type' => 'application/rss+xml']);
    }
}