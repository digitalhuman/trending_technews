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
            ->withoutOverlapping()
            ->hourlyAt(05);

        $schedule->command("rss:read krebsonsec")
            ->withoutOverlapping()
            ->hourlyAt(15);

        $schedule->command("rss:read thehackernews")
            ->withoutOverlapping()
            ->hourlyAt(25);

        $schedule->command("rss:read tomshardware")
            ->withoutOverlapping()
            ->hourlyAt(35);

        $schedule->command("rss:read arstechnica")
            ->withoutOverlapping()
            ->hourlyAt(45);

        $schedule->command("rss:read techradar")
            ->withoutOverlapping()
            ->hourlyAt(55);

        $schedule->command("rss:read trendingtechnews")
            ->withoutOverlapping()
            ->hourly();

        $schedule->command("rss:read ncsc-nl")
            ->withoutOverlapping()
            ->everyThirtyMinutes();
        $schedule->command("rss:read techcrunch")
            ->withoutOverlapping()
            ->everyThirtyMinutes();
        $schedule->command("rss:read csoonline")
            ->withoutOverlapping()
            ->everyThirtyMinutes();
        $schedule->command("rss:read darkreading")
            ->withoutOverlapping()
            ->everyThirtyMinutes();
        $schedule->command("rss:read wired")
            ->withoutOverlapping()
            ->everyThirtyMinutes();
        $schedule->command("rss:read techworldnews")
            ->withoutOverlapping()
            ->everyThirtyMinutes();
        $schedule->command("rss:read googletrends")
            ->withoutOverlapping()
            ->everyThirtyMinutes();

        $schedule->command("rss:read theverge")
            ->withoutOverlapping()
            ->everyThirtyMinutes();
        $schedule->command("rss:read bleepingcomputer")
            ->withoutOverlapping()
            ->everyThirtyMinutes();

        $schedule->command("rss:read yahoonews")
            ->withoutOverlapping()
            ->everyTenMinutes();

        $schedule->command("sitemap:create")
            ->withoutOverlapping()
            ->everyTenMinutes();

        $schedule->command("weather:create_article")
            ->dailyAt("06:00")
            ->withoutOverlapping();

        $schedule->command("article:process_related 40")
            ->withoutOverlapping()
            ->everyThreeHours();

        $schedule->command("article:categorize 80 0")
            ->hourlyAt(55)
            ->withoutOverlapping();

        $schedule->command("bing:content_submit")
            ->dailyAt("18:00")
            ->withoutOverlapping();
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
