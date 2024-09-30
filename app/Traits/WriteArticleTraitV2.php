<?php
namespace App\Traits;

trait WriteArticleTraitV2
{

    /**
     * Write Article version 2, using Python AI
     * @param string $body
     * @return int|mixed
     */
    public function writeArticle(string $body): mixed
    {
        //Create UniqueId but search/orderable
        $id = date("YmdHis");

        //Create storage
        @mkdir(storage_path("articles"));

        //Path to the article file
        $article_path = storage_path("articles")."/{$id}-article.json";

        //Get the full, real path
        $exec_path = realpath(app_path()."/../")."/ai";

        //Move into the folder
        chdir($exec_path);

        //Schrijf de bron versie naar een file
        file_put_contents("./source_file.txt", $body);

        exec("touch {$article_path}");
        $command = sprintf("/bin/bash write_article.sh >> %s",
            escapeshellarg($body),
            $article_path
        );
        exec($command, $output, $retval);

        if($retval !== 0){
            \Log::error("Can't execute write article command.");
            return $retval;
        }

        $json = file_get_contents($article_path);
        //@unlink($article_path);

        $article = json_decode($json, true);
        if(empty($article)){
            \Log::error("Invalid JSON response when writing/parsing news article.");
            return -1;
        }
        return $article;
    }
}