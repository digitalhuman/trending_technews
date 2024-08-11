<?php

namespace App\Traits;

use App\Models\TrendingNews;
use Illuminate\Support\Facades\Artisan;

trait IndexNowTrait
{
    /**
     * Index now
     * @param array $articles
     * @return void
     */
    public function indexNow(array $articles = [])
    {
        $urls = [];
        $articles = TrendingNews::whereIn("id", $articles)->get();
        try
        {
            foreach($articles as $article) {
                $urls[] = route("show.nieuws.article", [
                    "year" => $article->published_at->format("Y"),
                    "month" => $article->published_at->format("m"),
                    "id" => $article->id,
                    "title" => rawurlencode(trim($article->slug))
                ]);
            }

            Artisan::call("bing:indexnow", ["urls" => join(",", $urls)]);

        }catch(\Exception $err)
        {
            \Log::info($err->getMessage());
        }
    }
}