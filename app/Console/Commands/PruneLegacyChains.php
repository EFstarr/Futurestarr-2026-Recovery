<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PruneLegacyChains extends Command
{
    protected $signature = 'blot:prune:legacy {--depth=3}';
    protected $description = 'Prune deeply nested Legacy/ controller chains to keep history shallow';

    public function handle()
    {
        $legacyPath = base_path('app/Http/Controllers/Legacy');
        $maxDepth = (int) $this->option('depth');
        $files = File::allFiles($legacyPath);

        $deleted = 0;

        foreach ($files as $file) {
            preg_match_all('/2025\d{4}_\d{6}/', $file->getFilename(), $matches);
            if (count($matches[0]) > $maxDepth) {
                File::delete($file->getRealPath());
                $this->line("🗑️  Deleted: {$file->getFilename()}");
                $deleted++;
            }
        }

        $this->info("✅ Pruned {$deleted} legacy file(s) exceeding depth {$maxDepth}.");
        return self::SUCCESS;
    }
}
