<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;
use DOMDocument;
use Illuminate\Support\Facades\File;

class CreateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create sitemap XML';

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
        $articles = TrendingNews::orderBy("published_at", "DESC")->get();

        $xml_data = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml_data .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

        foreach ($articles as $article) {

            //Creer jaar/maand land sity
            $url = route("show.nieuws.article", [
                "year" => $article->published_at->format("Y"),
                "month" => $article->published_at->format("m"),
                "id" => $article->id,
                "title" => rawurlencode(trim($article->slug))
            ]);

            $xml_data .= $this->createNewsUrl($url, $article);
        }

        $url = route("nieuws-overzicht-maand-jaar", [
            "jaar" => date("Y"),
            "maand" => $this->getMonthName(date("m")),
        ]);
        $xml_data .= $this->createURL($url, $article->published_at->format("Y-m-d\TH:i:sP"));

        $xml_data .= '</urlset>';

        //For debug purposed.
        //$this->loadString($xml_data);

        //Validate
        $xml_file = new DOMDocument("2.0", "UTF-8");
        $xml_file->loadXML($xml_data);

        $file = app_path("/../public/sitemap.xml");
        if($xml_file->save($file)){
            echo "Success";
        }else{
            echo "Failed";
        }

        return 0;
    }

    public function loadString($string)
    {
        // Enable internal errors
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($string);
        if (false === $xml) {
            // Put breakpoint here
            $errors = libxml_get_errors();
            foreach($errors as $error){
                echo substr($string, $error->column-10, 10)."\r\n";
                dd();
            }
            die();
        }
    }

    private function getMonthName(int $maand) {
        /** @var \IntlDateFormatter $dformat */
        $dformat = TrendingNews::getPresentationDateFormatter("MMMM");
        $ts = datefmt_parse($dformat, $maand);
        return date("F", $ts);
    }

    /**
     * @param string $url
     * @param TrendingNews $news
     * @return string
     */
    private function createNewsUrl(string $url, TrendingNews $news)
    {
        $line = '<url>';
            $line .= '<loc>'.$url.'</loc>';
            $line .= '<news:news xmlns:news="news">';
                $line .= '<news:publication>';
                    $line .= '<news:name>Tech Nieuws</news:name>';
                    $line .= '<news:language>nl</news:language>';
                $line .= '</news:publication>';
                $line .= '<news:publication_date>'.$news->published_at->format("Y-m-d").'</news:publication_date>';
                $line .= '<news:title>'.htmlspecialchars($news->title, ENT_QUOTES).'</news:title>';
            $line .= '</news:news>';
        $line .= '</url>';

        return $line;
    }

    /**
     * Create entry
     * @param string $url
     * @param $date
     * @return string
     */
    private function createURL(string $url, $date): string
    {
        $line = '<url>';
        $line .= '<loc>'.$url.'</loc>';
        $line .= '<lastmod>'.$date.'</lastmod>';
        $line .= '<xhtml:link xmlns:xhtml="xhtml" rel="alternate" hreflang="nl-nl" href="'.$url.'"></xhtml:link>';
        $line .= '</url>';
        return $line;
    }
}
