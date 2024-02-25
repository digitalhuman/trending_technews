<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        //$schedule->command("twitter:refresh_token")
        //    ->everyThirtyMinutes();

        $schedule->command("rss:read securitymag")
            ->hourly();

        $schedule->command("rss:read krebsonsec")
            ->hourly();

        $schedule->command("rss:read thehackernews")
            ->hourly();

        $schedule->command("rss:read csoonline")
            ->everyThirtyMinutes();

        $schedule->command("rss:read darkreading")
            ->everyThirtyMinutes();

        $schedule->command("google:trends")
            ->everyTenMinutes();

        $schedule->command("sitemap:create")
            ->everyTenMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
