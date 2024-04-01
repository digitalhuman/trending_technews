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
    protected $signature = 'cve:write {cve} {pretend?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Write CVE article job';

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
        $cve = $this->argument("cve");
        if(!empty($cve)) {
            $pretend = !($this->argument("pretend") === "false");

            dispatch(new WriteCVEArticle($cve, $pretend));
            $this->info("Job dispatched.");
        }

        return 0;
    }
}
