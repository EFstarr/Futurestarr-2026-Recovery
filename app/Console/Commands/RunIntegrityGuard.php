<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\BLOT\Support\PreBootstrapValidator;
use Illuminate\Support\Facades\File;

class RunIntegrityGuard extends Command
{
    protected $signature = 'blot:guard 
                            {--ci : Run in CI mode (no interaction)} 
                            {--fix : Auto-fix issues (move/rename files)}';

    protected $description = 'Run BLOT integrity checks before boot (duplicate controllers, missing Vite manifest, etc).';

    public function handle(): int
    {
        $this->line('🔒 Running Pre-Bootstrap Integrity Checks...');
        $this->info('------------------------------------------');

        $issues = [];

        // 1. Check for duplicate controller classes
        $dupes = PreBootstrapValidator::findDuplicateControllers();

        if (empty($dupes)) {
            $this->info('✅ No duplicate controllers found.');
        } else {
            $this->warn('⚠️ Duplicate controllers found:');
            foreach ($dupes as $class => $paths) {
                $this->line(" - {$class}:");
                foreach ($paths as $path) {
                    $this->line("     ↳ {$path}");
                }
            }
            $issues['duplicates'] = $dupes;

            if ($this->option('fix')) {
                $report = PreBootstrapValidator::resolve($dupes);
                $this->info('🧹 Auto-fix applied. Controllers moved to Legacy:');
                foreach ($report as $class => $result) {
                    $this->line("  ➤ {$class}");
                    foreach ($result['moved'] as $movedFile) {
                        $this->line("     - Moved: {$movedFile}");
                    }
                }
            }
        }

        // 2. Check for missing Vite manifest
        $viteManifest = public_path('build/manifest.json');
        if (!File::exists($viteManifest)) {
            $this->error('❌ Missing Vite manifest: public/build/manifest.json');
            $issues['vite'] = true;
        } else {
            $this->info('✅ Vite manifest exists.');
        }

        // 3. Return based on result
        if (!empty($issues)) {
            if ($this->option('ci')) {
                $this->line('⚠️ CI MODE: Structural problems found.');
                return self::FAILURE;
            }

            $this->warn("\n⚠️ Issues detected. Re-run with `--fix` to auto-resolve.\n");
            return self::FAILURE;
        }

        $this->info('🎉 All integrity checks passed.');
        return self::SUCCESS;
    }
}
