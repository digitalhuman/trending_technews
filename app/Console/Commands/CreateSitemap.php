<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;
use DOMDocument;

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
        $xml_data .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">';

        foreach ($articles as $article) {

            //Creer jaar/maand land sity
            $url = route("show.nieuws.article", [
                "year" => $article->published_at->format("Y"),
                "month" => $article->published_at->format("m"),
                "id" => $article->id,
                "title" => rawurlencode(trim($article->slug))
            ]);

            $xml_data .= $this->createURL($url, $article->published_at->format("Y-m-d\TH:i:sP"));
        }

        $url = route("nieuws-overzicht-maand-jaar", [
            "jaar" => date("Y"),
            "maand" => $this->getMonthName(date("m")),
        ]);

        $xml_data .= $this->createURL($url, $article->published_at->format("Y-m-d\TH:i:sP"));

        $xml_data .= '</urlset>';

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

    private function getMonthName(int $maand) {
        /** @var \IntlDateFormatter $dformat */
        $dformat = TrendingNews::getPresentationDateFormatter("MMMM");
        $ts = datefmt_parse($dformat, $maand);
        return date("F", $ts);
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
        $line .= '<loc>'.$url. '</loc>';
        $line .= '<lastmod>'.$date.'</lastmod>';
        $line .= '</url>';
        return $line;
    }
}
