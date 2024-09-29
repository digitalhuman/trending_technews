<?php

namespace App\Console\Commands;

use App\Models\ArticleCategory;
use App\Models\Category;
use App\Models\TrendingNews;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CategorizeArticles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'article:categorize {max} {?start}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Categorize articles';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        \Log::info("Categorizing articles start");
        $exec_path = realpath(app_path() . "/../") . "/ai";
        $start = (int)$this->argument("start") ?? 0;

        //Save money
        if (!file_exists("{$exec_path}/result.json")) {

            $max = (int)$this->argument("max");

            //CD into the AI folder
            chdir($exec_path);

            $command = sprintf("/bin/bash categorize-articles.sh %s %s 2&>1", $max, $start);

            //Execute command
            exec($command, $output, $retval);
            if ($retval !== 0) {
                \Log::error("Can't execute write article command.");
                return $retval;
            }
        }

        $data = file_get_contents("{$exec_path}/result.json");

        $results = json_decode($data, true);
        if (!empty($results)) {
            return $this->processResults($results);
        }else{
            \Log::error("Can't parse JSON file for categories.");
        }

        return -1;
    }

    /**
     * array:5 [
    "Innovatie" => array:1 [
    0 => 25494
    ]
    "Cybersecurity" => array:1 [
    0 => 25493
    ]
    "Mobiel" => array:1 [
    0 => 25492
    ]
    "Technologie" => []
    "Games" => []
    ]

     * @param array $articles
     * @return void
     */
    private function processResults(array $articles): void
    {
        foreach($articles as $category => $records)
        {
            $str_category = (string)$category;
            $category = Category::where("category", "LIKE", $str_category)->first();
            if (!empty($category)) {
                foreach ($articles[$str_category] as $article) {
                    $articleCategory = ArticleCategory::where("article_id", $article)->first();
                    if (empty($articleCategory)) {
                        ArticleCategory::firstOrCreate([
                            "article_id" => $article,
                            "category_id" => $category->id
                        ]);
                    }else{
                        $articleCategory->update([
                            "category_id" => $category->id
                        ]);
                    }
                }
            }else{
                \Log::error("Can't find category: {$str_category}");
            }
        }

        \Log::info("Categorizing articles end.");
        @unlink("result.json");
    }
}
