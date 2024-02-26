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
        dd($article);

        $question = "Schrijf een korte SEO vriendelijke samenvatting van de volgende tekst in het Nederlands. ";
        $question .= "Denk aan: Correct gebruik van hoofdletters, kleine letters, leestekens spelling en grammatica. ";
        $question .= "Bedenk er direct een goede titel bij, inclusief 5 unieke SEO keywords. ";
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
        $tidy_config = array(
            'output-xml' => true, // Zet de output om naar XML
            'input-xml' => false, // Gaat ervan uit dat de input HTML is
            'add-xml-decl' => true, // Voegt XML-declaratie toe aan het begin
            'indent' => true, // Netjes inspringen voor leesbaarheid
            'wrap' => 0 // Voorkomt wrapping om de leesbaarheid te verbeteren,
        );
        $response = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36"
        ])
        ->get($url);
        if($response->successful()){

            $tidy = new \Tidy();
            $tidy->parseString(
                $response->body(),
                $tidy_config,
                'utf8'
            );
            $tidy->cleanRepair();
            $body = tidy_get_output($tidy);

            $fixedXML = preg_replace('/<svg.*?<\/svg>/is', '', $body);
            $xml = simplexml_load_string($fixedXML);
            $body = $xml->xpath("/html/body")[0];

            return strip_tags((string)$body->saveXML());
        }

        return false;
    }
}
