<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\AutoFillMeta;
use App\Console\Commands\GenerateSitemap;
use App\Console\Commands\GenerateNewsSitemap;
=======

use App\Console\Commands\videocallend;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        GenerateSitemap::class,
        GenerateNewsSitemap::class,
        AutoFillMeta::class,
        videocallend::class,
    ];

    /**
     * Define the application's command schedule.
     */

    /*** The Artisan commands provided by your application.** @var array*/
    protected $commands = [
        \App\Console\Commands\videocallend::class,
    ];

    /*** Define the application's command schedule.** @param \Illuminate\Console\Scheduling\Schedule  $schedule* @return void */

    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('videocallend:cron')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

    /*** Register the commands for the application.** @return void */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
 
    }
}
