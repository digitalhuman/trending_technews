<?php

namespace App\Console\Commands;

use App\Models\RelatedArticles;
use Illuminate\Console\Command;
class ProcessRelatedArticles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'article:process_related {max}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Identify and process related articles';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $max = $this->argument("max");
        $id = date("YmdH");
        //Create storage
        @mkdir(storage_path("related_articles"));
        $article_path = storage_path("related_articles")."/{$id}-articles.json";

        $exec_path = realpath(app_path()."/../")."/ai";
        chdir($exec_path);

        if(!file_exists($article_path)) {
            exec("touch {$article_path}");
        }else{
            echo "Error: Article file exists!";
            die();
        }
        $command = sprintf("/bin/bash process_related_articles.sh {$max} >> %s",
            $article_path
        );

        //Execute command
        exec($command, $output, $retval);
        if($retval !== 0){
            \Log::error("Can't execute write article command.");
            return $retval;
        }

        $json = file_get_contents($article_path);
        $json = str_replace(["```json", "```"], "", $json);
        if(!empty($json)){
            $this->processResults(json_decode($json, true));
        }

        return 0;
    }

    /**
     * Process the results to database records.
     * @param array $results
     * @return void
     */
    private function processResults(array $results)
    {
        foreach($results as $result) {
            if(isset($result["id"])) {
                $record = RelatedArticles::firstOrCreate([
                    "id" => $result["id"]
                ]);
                if (!empty($record->related_articles) && count($record->related_articles) > 0) {
                    $ids = $record->related_articles + array_values($result["related_articles"]);
                    if (isset($result["gevonden_relatie"]) && is_array($result["gevonden_relatie"])) {
                        $keywords = $record->related_keywords + array_values($result["gevonden_relatie"]);
                    } else {
                        if (isset($result["gevonden_relatie"])) {
                            $keywords = [$result["gevonden_relatie"]];
                        }else{
                            $keywords = [];
                        }
                    }
                } else {
                    $ids = array_values($result["related_articles"]);
                    if (isset($result["gevonden_relatie"]) && is_array($result["gevonden_relatie"])) {
                        $keywords = array_values($result["gevonden_relatie"]);
                    } else {
                        if (isset($result["gevonden_relatie"])) {
                            $keywords = [$result["gevonden_relatie"]];
                        } else {
                            $keywords = [];
                        }
                    }
                }
                $record->update([
                    "related_articles" => array_unique($ids),
                    "related_keywords" => array_unique($keywords)
                ]);
            }else{
                \Log::error("Geen ID attribute gevonden in result.");
                \Log::info($result);
            }
        }
    }
}
