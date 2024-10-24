<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TrendingNews;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Nieuws by category
     * @param Request $request
     * @param string $category
     * @return void
     */
    public function byCategory(Request $request, string $category)
    {
        if(empty($category)){
            abort(404);
        }

        $category = urldecode($category);
        $category = filter_var($category, FILTER_SANITIZE_FULL_SPECIAL_CHARS|FILTER_SANITIZE_ENCODED);
        $category = html_entity_decode($category);
        $category = Category::where("category", "LIKE", $category)->first();
        if(!empty($category) && $category->articles->count() > 0){
            return view("category-news")
                ->with("category", $category->category)
                ->with("articles", $category->articles);
        }else{
            return "Geen nieuws gevonden in {$category}";
        }
    }

    /**
     * @param Request $request
     * @param string $tag
     * @return void
     */
    public function byTag(Request $request, string $tag)
    {
        if(empty($tag)){
            abort(404);
        }

        $tag = urldecode($tag);
        $tag = filter_var($tag, FILTER_SANITIZE_FULL_SPECIAL_CHARS|FILTER_SANITIZE_ENCODED);
        $tag = html_entity_decode($tag);

        $articles = TrendingNews::tag($tag)
            ->orderBy("published_at", "DESC")
            ->get()
            ->take(35);

        return view("nieuws-overzicht-tag")
                ->with("tag", $tag)
                ->with("articles", $articles);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function all(Request $request, string $maand = "", int $year = 0)
    {
        //Set year
        $year = ($year > 0 ? $year : date("Y"));

        if(empty($maand)){
            $maand = date("n");
            $ts = time();
        }else {
            /** @var \IntlDateFormatter $dformat */
            $dformat = datefmt_create(
                'en-US',
                \IntlDateFormatter::FULL,
                \IntlDateFormatter::FULL,
                'Europe/Amsterdam',
                \IntlDateFormatter::GREGORIAN,
                "MMMM dd"
            );
            $ts = datefmt_parse($dformat, $maand." 1");
            $maand = date("n", $ts);
        }
        $maand_string = TrendingNews::formatDate(date("Y-m-d", $ts), "MMMM")." ".$year;

        $articles = TrendingNews::month($maand, $year)
            ->orderBy("published_at", "DESC")
            ->get()
            ->take(35);

        if($articles->count() === 0){
            $articles = TrendingNews::month($maand, date("Y"))
                ->orderBy("published_at", "DESC")
                ->get()
                ->take(35);
        }

        return view("nieuws-overzicht")
            ->with("articles", $articles)
            ->with("maand", $maand_string);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $articles = TrendingNews::orderBy("published_at", "DESC")
            ->get()
            ->take(35);

        return view("laatste-nieuws-overzicht")
            ->with("articles", $articles);
    }

    /**
     * Meest gelezen nieuws
     * @param Request $request
     * @return Application|Factory|View
     */
    public function mostRead(Request $request)
    {
        $articles = TrendingNews::whereRaw("MONTH(published_at)=MONTH(now())")
            ->whereRaw("YEAR(published_at)=YEAR(now())")
            ->orderBy("views", "DESC")
            ->orderBy("published_at", "DESC")
            ->get()
            ->take(35);

        return view("meest-gelezen-nieuws")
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
                ->take(35);

            return view("laatste-nieuws-overzicht")
                ->with("articles", $articles);
        } elseif($year !== 0 && $id === 0) {
            $articles = TrendingNews::whereRaw("YEAR(published_at)={$year}")
                ->orderBy("views", "DESC")
                ->orderBy("published_at", "DESC")
                ->get()
                ->take(35);
            return view("laatste-nieuws-overzicht")
                ->with("articles", $articles);
        }

        $news = TrendingNews::find($id);

        if(!empty($news)) {
            $news->increaseViews();
        }else{
            abort(404);
        }

        //Fix HTML
        $news->description = html_entity_decode($news->description, ENT_QUOTES, "UTF-8");

        //Create permanlink URL
        $url = route("show.nieuws.article", [
            "year" => $news->published_at->format("Y"),
            "month" => $news->published_at->format("m"),
            "id" => $news->id,
            "title" => rawurlencode(trim($news->slug))
        ]);
        $news->url = $url;

        return view("show-nieuws")
            ->with("news", $news);
    }

    /**
     * Delete news article
     * @param Request $request
     * @param int $id
     * @return void
     */
    public function delete(Request $request, int $id)
    {
        if(auth("web")->check()){
            try
            {
                $news = TrendingNews::find($id);
                if(!empty($news)) {
                    $news->delete();
                }
            }catch (\Exception $err)
            {
                \Log::error($err->getTraceAsString());
            }
        }else{
            die("Access denied.");
        }

        return redirect("/trending-news");
    }
}
