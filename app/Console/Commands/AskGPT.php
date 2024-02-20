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
    protected $signature = 'gpt:ask {question}';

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
        $records = $this->getTrendUrl("https://trends.google.com/trends/api/realtimetrends?hl=nl-NL&tz=-120&cat=all&fi=0&fs=0&geo=NL&ri=300&rs=20&sort=0");
        if ($records) {

            for ($i = 0; $i < 10; $i++) {
                $storyId = $records["trendingStoryIds"][$i];
                $story = $this->getTrendUrl("https://trends.google.com/trends/api/stories/{$storyId}?hl=nl-NL&tz=-120");

                if (isset($story["title"])) {

                    //Check for existing items
                    $signature = hash("sha256", $story["title"]);
                    $existing_item = ShakeSpearNieuws::where("signature", $signature)->first();
                    if (empty($existing_item)) {

                        if ($story && isset($story["widgets"])) {
                            $cluster = current($story["widgets"]);

                            if (isset($cluster["articles"])) {
                                $current_article = current($cluster["articles"]);

                                $time_parts = explode(" ", $current_article["time"]);
                                $datetime = new \DateTime("-{$time_parts[0]}{$time_parts[1]}", new \DateTimeZone("Europe/Amsterdam"));
                                $bronnen = [];
                                $images = [];
                                foreach ($cluster["articles"] as $article) {
                                    $bronnen[] = $article["source"];
                                    $images[] = $article["imageUrl"];
                                }

                                $description = $this->getArticleDescription($current_article["url"]);
                                if (empty($description) && !empty($story["description"])) {
                                    $description = $story["description"];
                                }

                                $title = $this->getArticleTitle($current_article["url"]);
                                if (empty($title)) {
                                    $title = $current_article["title"];
                                }

                                if (!empty($title) && !empty($description)) {

                                    $words = [];
                                    $str_keywords = $this->askChatGPT("Geef me de 5 belangrijkste SEO keywords uit deze tekst, comma gescheiden, en retourneer deze zonder extra toevoegingen: {$description}");
                                    $keywords = explode(", ", trim($str_keywords));
                                    $obj = $this;
                                    if (count($keywords) > 0) {
                                        $words = array_map(function ($keyword) use ($obj) {
                                            return $obj->cleanString($keyword);
                                        }, $keywords);
                                    }

                                    $new_title = $this->askChatGPT("Herschrijf de volgende tekst, in het Nederlands, in de style van William Shakespeare: {$title}");
                                    $new_description = $this->askChatGPT("Herschrijf de volgende tekst, in het Nederlands, in de style van William Shakespeare: {$description}");

                                    ShakeSpearNieuws::create([
                                        "signature" => $signature,
                                        "published_at" => $datetime,
                                        "title" => $new_title,
                                        "description" => $new_description,
                                        "sources" => $bronnen,
                                        "images" => $images,
                                        "keywords" => $words
                                    ]);

                                }
                            }
                        }
                    }
                }
            }
        }
        return 0;
    }

    /**
     * Get article title
     * @param string $url
     * @return string
     */
    private function getArticleTitle(string $url = ""): string
    {
        $req = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36",
            "X-Request-With" => "XMLHttpRequest",
            "Sec-Ch-Ua-Platform" => "Windows"
        ])->get($url);
        if ($req->successful()) {

            $dom = new \DOMDocument("1.0", "utf-8");
            @$dom->loadHTML($req->body(), LIBXML_HTML_NODEFDTD | LIBXML_HTML_NOIMPLIED);
            $xpath = new \DOMXPath($dom);
            $htags = $xpath->query('//title');
            if ($htags->count() > 0) {
                return $htags->item(0)->nodeValue;
            }

        }

        return "";
    }

    /**
     * Get article description
     * @param string $url
     * @return string
     */
    private function getArticleDescription(string $url = ""): string
    {
        $description = "";
        $req = Http::withHeaders([
            "User-Agent" => "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/115.0.0.0 Safari/537.36",
            "X-Request-With" => "XMLHttpRequest",
            "Sec-Ch-Ua-Platform" => "Windows"
        ])->get($url);
        if ($req->successful()) {
            file_put_contents("/tmp/temp_page.html", $req->body());

            $tags = @get_meta_tags("/tmp/temp_page.html");
            if ($tags === false) {
                return "";
            }

            if (isset($tags["description"])) {
                $description = $tags["description"];
            } elseif (isset($tags["og:description"])) {
                $description = $tags["og:description"];
            } elseif (isset($tags["twitter:description"])) {
                $description = $tags["twitter:description"];
            }
        }

        return $description;
    }
}
