<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use App\BLOT\Support\PreBootstrapValidator;

class RunIntegrityGuard extends Command
{
    /** @var string */
    protected $signature = <<<SIG
        blot:guard
            {--ci       : Non-interactive mode – fail if anything is wrong}
            {--fix      : Attempt to auto-heal issues (move / rebuild)}
            {--json     : Emit JSON only (for GitHub log scanners)}
    SIG;

    /** @var string */
    protected $description = 'Fast structural health-check: duplicates, FE artefacts, env keys.';

    /* ------------------------------------------------------------------ */

    public function handle(): int
    {
        $issues = [];

        /* 1️⃣  Duplicate controller classes ----------------------------- */
        $dupes = PreBootstrapValidator::findDuplicateControllers();

        if ($dupes) {
            $issues['duplicates'] = $dupes;

            if ($this->option('fix')) {
                $report = PreBootstrapValidator::quarantineDuplicates($dupes);
                $issues['duplicates_fixed'] = $report;
            }
        }

        /* 2️⃣  Vite manifest present? ----------------------------------- */
        $manifest = public_path('build/manifest.json');

        if (! File::exists($manifest)) {
            $issues['vite_manifest'] = 'Missing public/build/manifest.json';

            if ($this->option('fix')) {
                $result = PreBootstrapValidator::ensureViteReady();
                $issues['vite_autofix'] = $result;
            }
        }

        /* 3️⃣  Decide exit code ----------------------------------------- */
        if ($issues) {
            $this->renderOutput($issues, /* ok = */ false);
            return $this->option('ci') ? self::FAILURE : self::SUCCESS;
        }

        $this->renderOutput([], /* ok = */ true);
        return self::SUCCESS;
    }

    /* ------------------------------------------------------------------ */
    /*  Small helper to centralise all console / JSON output              */
    /* ------------------------------------------------------------------ */

    private function renderOutput(array $issues, bool $ok): void
    {
        if ($this->option('json')) {
            $this->line(json_encode([
                'ok'     => $ok,
                'issues' => $issues,
            ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
            return;
        }

        $this->line('🔒  Pre-Bootstrap Integrity Checks');
        $this->line('──────────────────────────────────');

        if ($ok) {
            $this->info('✅  No structural problems detected.');
        } else {
            /* duplicates preview - show max 3 paths per class */
            if (isset($issues['duplicates'])) {
                $this->warn('⚠️  Duplicate controllers found:');
                foreach ($issues['duplicates'] as $class => $paths) {
                    $this->line("  • {$class}");
                    foreach (array_slice($paths, 0, 3) as $p) {
                        $this->line('     ↳ '.Str::of($p)->replace(base_path().'/',''));
                    }
                    if (count($paths) > 3) {
                        $this->line('     …and '.(count($paths)-3).' more');
                    }
                }
            }

            if (isset($issues['vite_manifest'])) {
                $this->error('❌  '.$issues['vite_manifest']);
            }

            if ($this->option('fix')) {
                $this->info('🧹  Auto-fix attempted – see JSON for details.');
            } else {
                $this->line("ℹ️  Run again with --fix to attempt auto-repair.");
            }
        }

        $this->line($ok ? '=== BLOT-GUARD PASS ===' : '=== BLOT-GUARD WARN ===');
    }
}
