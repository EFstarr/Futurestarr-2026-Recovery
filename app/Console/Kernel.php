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
     * Explicitly-registered Artisan commands.
     *
     * @var array<class-string>
     */
    protected $commands = [
        // 🏗 House-keeping / integrity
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
        // Hourly structural sanity-check (non-blocking)
        $schedule->command('blot:guard --ci')
                 ->hourly()
                 ->withoutOverlapping()
                 ->onOneServer();

        // Weekly clean-up of deep Legacy/ controller chains
        $schedule->command('blot:prune:legacy --depth=3')
                 ->weeklyOn(0, '03:00')      // 0 = Sunday
                 ->withoutOverlapping()
                 ->onOneServer();

        // Nightly full optimisation run (uncomment when ready)
        // $schedule->command('blot:run --quiet')
        //          ->dailyAt('02:15')
        //          ->onOneServer();
    }

    /**
     * Auto-discover & register console commands.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
