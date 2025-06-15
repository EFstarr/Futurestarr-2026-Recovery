<?php
declare(strict_types=1);

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

// ────────────────────────────────────────────────────────────────
// BLOT / custom Artisan commands
//   – add new ones here; they’ll auto-register at boot
// ────────────────────────────────────────────────────────────────
use App\Console\Commands\AutoFillMeta;
use App\Console\Commands\GenerateSitemap;
use App\Console\Commands\GenerateNewsSitemap;
use App\Console\Commands\VideoCallEnd;
use App\Console\Commands\BlotRun;
use App\Console\Commands\RunIntegrityGuard;    // 🆕 Integrity pre-flight

class Kernel extends ConsoleKernel
{
    /**
     * Explicitly-registered Artisan commands.
     * Any new command simply needs a `use …` + entry here.
     */
    protected $commands = [
        GenerateSitemap::class,
        GenerateNewsSitemap::class,
        AutoFillMeta::class,
        VideoCallEnd::class,
        BlotRun::class,
        RunIntegrityGuard::class,        // 🆕 catches dup-controllers / vite-manifest etc.
    ];

    /**
     * Define the application’s command schedule.
     *
     * ‣  Every hour we run the integrity guard in “CI” mode
     *    (raises Slack/email but never downs the site).
     * ‣  The full BLOT cycle can also be scheduled here
     *    once you’re confident it’s fully autonomous.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Lightweight health-check
        $schedule->command('blot:guard --ci')
                 ->hourly()
                 ->withoutOverlapping()
                 ->onOneServer();

        // Example: full autonomous stack every night at 02:15
        // $schedule->command('blot:run --quiet')
        //          ->dailyAt('02:15')
        //          ->runInBackground()
        //          ->onOneServer();
    }

    /**
     * Register (and bulk-load) commands for the application.
     * The `load()` call auto-discovers any new classes you drop
     * under `app/Console/Commands/*` – no manual edit needed.
     */
    protected function commands(): void
    {
        // Auto-discover everything in the Commands folder
        $this->load(__DIR__ . '/Commands');

        // Console-specific routes
        require base_path('routes/console.php');
    }
}
