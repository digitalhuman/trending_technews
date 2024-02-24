<?php

namespace App\Traits;

use App\Models\TrendingNews;
use Illuminate\Support\Facades\Artisan;

trait IndexNowTrait
{
    /**
     * Index now
     * @param int $article_id
     * @return void
     */
    public function indexNow(int $article_id = 0)
    {
        $article = TrendingNews::find($article_id);
        try
        {
            $url = route("show.nieuws.article", [
                "year" => $article->published_at->format("Y"),
                "month" => $article->published_at->format("m"),
                "id" => $article->id,
                "title" => rawurlencode(trim($article->slug))
            ]);
            Artisan::call("bing:indexnow", ["url" => $url]);

        }catch(\Exception $err)
        {
            \Log::info($err->getMessage());
        }
    }
}