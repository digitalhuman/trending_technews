<?php

namespace App\Console\Commands;

use App\Models\ShakeSpearNieuws;
use App\Models\TrendingNews;
use App\Traits\CleanStringTrait;
use App\Traits\GetGoogleTrendTrait;
use Illuminate\Console\Command;
use App\Traits\AskGPTTrait;
use Illuminate\Support\Facades\Http;

class AskGPT extends Command
{
    use AskGPTTrait;
    use GetGoogleTrendTrait;
    use CleanStringTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gpt:ask {question?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Ask ChatGPT a question and return the result';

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
        $article = $this->getArticleByUrl("https://www.csoonline.com/article/1309608/insecure-apex-code-plagues-many-salesforce-deployments.html");

        $question = "Schrijf een korte samenvatting van het volgende artiekel in het Nederlands. ";
        $question .= "Denk aan het correct gebruiken van hoofdletters, kleine letters en leestekens. ";
        $question .= "De samenvatting moet SEO vriendelijk zijn en bedenk er direct een goede title. Geef me ook 5 unieke SEO keywords terug. ";
        $question .= "Geef je response terug als een JSON, zonder verdere tekst of andere toevoegingen. Gebruik ";
        $question .= "de volgende keys in de JSON structuur: title, body, keywords. Hier is het artiekel: %s";

        $result = $this->askChatGPT(
            sprintf($question, $article)
        );
        $clean_result = str_replace(['```json', '```'], "", $result);

        return json_decode($clean_result, true);

        return 0;
    }

    /**
     * Get article by url
     * @param string $url
     * @return false|string
     */
    private function getArticleByUrl(string $url): false|string
    {
        $response = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
        ])
        ->get($url);
        if($response->successful()){
            return strip_tags(htmlentities($response->body(), ENT_QUOTES, 'utf-8'));
        }

        return false;
    }
}
