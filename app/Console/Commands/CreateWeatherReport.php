<?php

namespace App\Console\Commands;

use App\Models\ArticleSignatures;
use App\Models\TrendingNews;
use App\Traits\CleanStringTrait;
use App\Traits\GoogleIndexTrait;
use App\Traits\IndexNowTrait;
use Illuminate\Console\Command;
use App\Traits\AskGPTTrait;
use Illuminate\Support\Facades\Artisan;

class CreateWeatherReport extends Command
{
    use AskGPTTrait;
    use CleanStringTrait;
    use IndexNowTrait;
    use GoogleIndexTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'weather:create_article';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Schrijf een weerbericht artikel voor vandaag voor Nederland.";

    private array $remove_tekst = [];

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->remove_tekst = file(storage_path("remove_tekst.txt"));
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $question = "Schrijf een hoogwaardig en SEO vriendelijk weerbericht voor Nederland voor vandaag. Deel je bericht op in Ochtend, Middag en Avond. ";
        $question .= "Bedenk er direct een goede, pakkende, SEO vriendelijke titel bij. ";
        $question .= "Geef je response terug als een JSON, zonder verdere tekst, andere toevoegingen en zonder MD opmaak. Gebruik ";
        $question .= "de volgende keys in de JSON structuur: title, body. Hier is de tekst: %s";

        $result = $this->askChatGPT($question);
        $clean_result = str_replace(['```json', '```'], "", $result);

        $result = json_decode($clean_result, true);
        if(is_array($result) && count($result) === 2){

            $signature = hash("sha256", date("Y-m-d"));

            $exists = TrendingNews::select("id")
                ->where("signature", $signature)
                ->first();

            if (empty($exists)) {

                try
                {
                    if (is_array($result["body"])) {
                        $description = join("\r\n", $result["body"]);
                    } else {
                        $description = $result["body"];
                    }

                    $article = TrendingNews::create([
                        "title" => $result["title"],
                        "description" => $description,
                        "keywords" => [
                            "weerbericht",
                            "weersvoorspelling",
                            "het weer",
                            "weerinformatie",
                            "weersvooruitzichten"
                        ],
                        "sources" => [
                            "https://www.trendingtech.news"
                        ],
                        "signature" => $signature,
                        "published_at" => date("Y-m-d H:i:00"),
                        "img_urls" => []
                    ]);

                    //Creer jaar/maand land sity
                    $url = route("show.nieuws.article", [
                        "year" => $article->published_at->format("Y"),
                        "month" => $article->published_at->format("m"),
                        "id" => $article->id,
                        "title" => rawurlencode(trim($article->slug))
                    ]);

                    ArticleSignatures::create([
                        "url" => $url,
                        "signature" => $signature
                    ]);

                    Artisan::call("twitter:tweet_article", ["article_id" => $article->id]);
                    //LinkedIN
                    Artisan::call("post:linkedin", ["article_id" => $article->id]);
                    //Facebook
                    Artisan::call("post:facebook", ["article_id" => $article->id]);
                    //Mastodon
                    Artisan::call("post:mastodon", ["article_id" => $article->id]);

                    //Send to search engines
                    $this->indexNow($article->id);
                    $this->googleIndex($article->id);

                }
                catch (\Exception $err){
                    \Log::error($err->getMessage());
                    \Log::error($err->getTraceAsString());
                }
            }
        }

        return 0;
    }
}
