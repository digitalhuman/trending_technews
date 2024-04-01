<?php

namespace App\Console\Commands;

use App\Jobs\WriteCVEArticle;
use App\Models\TrendingNews;
use Illuminate\Console\Command;

class TestCVEJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cve:test {cve?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test CVE write article job';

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
        dispatch(new WriteCVEArticle("CVE-2024-3094"));

        return 0;
    }
}
