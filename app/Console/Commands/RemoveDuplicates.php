<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;

class RemoveDuplicates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'article:remove_duplicates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove duplicate news article';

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
        $articles = TrendingNews::select("title")->get();
        foreach($articles as $article){
            $exists = TrendingNews::select("id")
                ->where("title", "LIKE", trim($article->title))
                ->first();
            if(!empty($exists) && $exists->id > 0) {
                $article->delete();
            }
        }

        return 0;
    }
}
