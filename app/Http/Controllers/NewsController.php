<?php

namespace App\Http\Controllers;

use App\Models\TrendingNews;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $articles = TrendingNews::orderBy("published_at", "DESC")
            ->get()
            ->take(15);

        return view("laatste-nieuws-overzicht")
            ->with("articles", $articles);
    }

    /**
     * @param Request $request
     * @param int $year
     * @param int $month
     * @param int $id
     * @return Application|Factory|View
     */
    public function show(Request $request, int $year = 0, int $month = 0, int $id = 0)
    {
        if ($year !== 0 && $month !== 0 && $id === 0) {
            $articles = TrendingNews::whereRaw("MONTH(published_at)={$month}")
                ->whereRaw("YEAR(published_at)={$year}")
                ->orderBy("views", "DESC")
                ->orderBy("published_at", "DESC")
                ->get()
                ->take(10);

            return view("laatste-nieuws-overzicht")
                ->with("articles", $articles);
        } elseif($year !== 0 && $id === 0) {
            $articles = TrendingNews::whereRaw("YEAR(published_at)={$year}")
                ->orderBy("views", "DESC")
                ->orderBy("published_at", "DESC")
                ->get()
                ->take(10);
            return view("laatste-nieuws-overzicht")
                ->with("articles", $articles);
        }

        $news = TrendingNews::find($id);
        $news->increaseViews();

        return view("laatste-nieuws")
            ->with("news", $news);
    }
}
