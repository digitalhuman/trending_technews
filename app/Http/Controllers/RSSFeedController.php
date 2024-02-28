<?php

namespace App\Http\Controllers;

use App\Models\TrendingNews;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;

class RSSFeedController extends Controller
{
    public function index()
    {
        $items = Cache::remember("rss-feed", now()->addMinutes(15), function() {
            return TrendingNews::orderBy("published_at", "DESC")
                ->get()
                ->take(50);
        });

        foreach($items as $article){
            //Creer jaar/maand land sity
            $url = route("show.nieuws.article", [
                "year" => $article->published_at->format("Y"),
                "month" => $article->published_at->format("m"),
                "id" => $article->id,
                "title" => rawurlencode(trim($article->slug))
            ]);
            $article->url = $url;
        }

        // Genereer de RSS XML
        $xml = View::make('rss-feed', compact('items'))->render();

        // Return de response met de juiste content-type
        return response($xml, 200, ['Content-Type' => 'application/rss+xml']);
    }
}
