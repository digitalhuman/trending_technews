<?php

namespace App\Console\Commands;

use App\Models\TrendingNews;
use Illuminate\Console\Command;

class FixDbIssues extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:db';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix database issues';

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
        $articles = TrendingNews::all();
        foreach($articles as $article){
            //Create news keywords
            $keywords = array_map(function($item){
                $s_encoding = mb_detect_encoding($item);
                $d_encoding = mb_convert_encoding($item, "utf-8", $s_encoding);
                return strtolower(trim(preg_replace("#\P{L}+#u", "-", $d_encoding)));
            }, $article->keywords);
        }
        return 0;
    }
}
