<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;

class RemoveArticle extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'article:remove {article_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove news article';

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
        $id = $this->argument("article_id");
        $article = TrendingNews::find($id);
        if (!empty($article)) {
            $article->delete();
        }

        return 0;
    }
}
