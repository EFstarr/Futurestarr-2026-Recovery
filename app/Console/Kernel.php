<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

use App\Console\Commands\AutoFillMeta;
use App\Console\Commands\GenerateSitemap;
use App\Console\Commands\GenerateNewsSitemap;
use App\Console\Commands\videocallend;
use App\Console\Commands\BlotRun; // ✅ THIS FIXES THE ERROR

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
        BlotRun::class, // ✅ Now Laravel knows where to find it
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // You can schedule BLOT like this later:
        // $schedule->command('blot:run')->hourly();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
