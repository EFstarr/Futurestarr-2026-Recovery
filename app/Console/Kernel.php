<?php
declare(strict_types=1);

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

// ─────  Custom Artisan Commands  ─────────────────────────────────────────
use App\Console\Commands\AutoFillMeta;
use App\Console\Commands\GenerateSitemap;
use App\Console\Commands\GenerateNewsSitemap;
use App\Console\Commands\PruneLegacyChains;
use App\Console\Commands\VideoCallEnd;
use App\Console\Commands\BlotRun;
use App\Console\Commands\RunIntegrityGuard;

class Kernel extends ConsoleKernel
{
    /**
     * Explicitly‑registered Artisan commands.
     *
     * @var array<class‑string>
     */
    protected $commands = [
        // 🏗 House‑keeping / integrity
        RunIntegrityGuard::class,
        PruneLegacyChains::class,

        // 🗺 SEO utilities
        GenerateSitemap::class,
        GenerateNewsSitemap::class,
        AutoFillMeta::class,

        // 🎥 Realtime / meetings
        VideoCallEnd::class,

        // 🤖 Full autonomous BLOT cycle
        BlotRun::class,
    ];

    /**
     * Define the application’s command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        /* -----------------------------------------------------------------
         | 🔐 Integrity & housekeeping                                     |
         |-----------------------------------------------------------------*/
        // Hourly structural sanity‑check (non‑blocking)
        $schedule->command('blot:guard --ci')
                 ->hourly()
                 ->withoutOverlapping()
                 ->onOneServer();

        // Weekly clean‑up of deep legacy controller chains
        $schedule->command('blot:prune:legacy --depth=3')
                 ->weeklyOn(0, '03:00')   // 0 = Sunday
                 ->withoutOverlapping()
                 ->onOneServer();

        /* -----------------------------------------------------------------
         | 🤖 Autonomous BLOT run                                           |
         |-----------------------------------------------------------------*/
        // TEMP: throttle BLOT while ERR_TIMEOUT is under investigation.
        // Runs every 5 hours instead of every 15 min → 91 fewer runs/day.
        $schedule->command('blot:run --quiet')
                 ->cron('0 */5 * * *')        // at minute 0 every 5th hour
                 ->withoutOverlapping()
                 ->onOneServer();

        /* -----------------------------------------------------------------
         | 🗺  SEO helpers (nightly)                                        |
         |-----------------------------------------------------------------*/
        $schedule->command('sitemap:generate')->dailyAt('02:30')->onOneServer();
        $schedule->command('sitemap:news')    ->dailyAt('02:35')->onOneServer();
        $schedule->command('meta:autofill')   ->dailyAt('02:45')->onOneServer();

        /* -----------------------------------------------------------------
         | 🎥 Video‑call end‑of‑session sweeper                             |
         |-----------------------------------------------------------------*/
        $schedule->command('video:call:end')
                 ->everyTenMinutes()
                 ->withoutOverlapping()
                 ->onOneServer();
    }

    /**
     * Auto‑discover & register console commands.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
