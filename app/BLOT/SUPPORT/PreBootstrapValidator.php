<?php

namespace App\BLOT\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class PreBootstrapValidator
{
    /* ---------- PUBLIC ENTRY POINT ------------------------------------- */

    /**
     * Runs every quick-health scan *before* Laravel boots.
     * Returns true when everything is OK – otherwise throws and halts boot.
     */
    public static function run(): bool
    {
        $issues = [];

        /* 1⃣  Duplicate controller names -------------------------------- */
        $dupes = self::findDuplicateControllers();
        if ($dupes) {
            $moveReport = self::quarantineDuplicates($dupes);
            $issues['duplicate_controllers'] = $moveReport;
        }

        /* 2⃣  Vite / front-end artefacts -------------------------------- */
        $viteIssue = self::ensureViteReady();
        if ($viteIssue) {
            $issues['vite'] = $viteIssue;
        }

        /* 3⃣  npm / composer sanity ------------------------------------- */
        $missingScripts = self::verifyNpmScripts(['build', 'dev', 'prod']);
        if ($missingScripts) {
            $issues['npm_scripts'] = $missingScripts;
        }

        /* 4⃣  ENV keys & PHP extensions --------------------------------- */
        $envIssues = self::checkEnvKeys([
            'APP_KEY', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD',
        ]);
        if ($envIssues) {
            $issues['env'] = $envIssues;
        }

        /* 5⃣  If any issue left, log + stop boot ------------------------ */
        if (! empty($issues)) {
            self::writeReport($issues);
            // Still let Laravel boot (return false) or abort?  Your choice 👇
            throw new \RuntimeException(
                '🛑  Pre-bootstrap validation failed.  See storage/logs/blot_preflight.log'
            );
        }

        return true;
    }

    /* ---------- DUPLICATE CONTROLLERS ---------------------------------- */

    public static function findDuplicateControllers(): array
    {
        $map = [];

        foreach (File::allFiles(app_path('Http/Controllers')) as $file) {
            if (! $file->getExtension() === 'php') {
                continue;
            }
            if (preg_match('/class\s+([A-Za-z0-9_]+Controller)\b/', $file->getContents(), $m)) {
                $map[$m[1]][] = $file->getRealPath();
            }
        }
        return array_filter($map, fn ($arr) => count($arr) > 1);
    }

    /**
     * Keep latest, move rest to Controllers/Legacy with timestamp suffix.
     * Returns an array of actions performed.
     */
    public static function quarantineDuplicates(array $dupes): array
    {
        $legacy = app_path('Http/Controllers/Legacy');
        File::ensureDirectoryExists($legacy);
        $report = [];

        foreach ($dupes as $class => $files) {
            // newest first
            usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));

            $keep = array_shift($files);
            $report[$class]['keep']  = $keep;
            $report[$class]['moved'] = [];

            foreach ($files as $path) {
                $dest = $legacy . '/' . date('Ymd_His') . '_' . basename($path);
                File::move($path, $dest);
                // leave tiny stub so git registers deletion reason
                File::put($path,
                    "<?php\n// AUTO-MOVED by BLOT on " . now()->toDateTimeString() .
                    "\n// Original: {$dest}\n");

                $report[$class]['moved'][] = $dest;
            }
        }
        return $report;
    }

    /* ---------- FRONT-END (VITE) VALIDATION ---------------------------- */

    /**
     * Returns null when manifest present, otherwise attempts a fix and logs.
     */
    public static function ensureViteReady(): ?string
    {
        $manifest = public_path('build/.vite/manifest.json');
        if (File::exists($manifest)) {
            return null;                               // all good
        }

        // Attempt auto-build (⚡ quick 20-sec timeout)
        $proc = new Process(['npm', 'run', 'build']);
        $proc->setTimeout(120)->run();

        if (File::exists($manifest)) {
            return 'Missing manifest auto-rebuilt by BLOT.';
        }
        return 'Missing Vite manifest even after auto-build.';
    }

    /* ---------- NPM SCRIPTS CHECK -------------------------------------- */

    public static function verifyNpmScripts(array $mustHave): array
    {
        $pkgJson = json_decode(File::get(base_path('package.json')), true);
        $scripts = $pkgJson['scripts'] ?? [];

        return collect($mustHave)
            ->reject(fn ($name) => array_key_exists($name, $scripts))
            ->values()
            ->all();
    }

    /* ---------- ENV SANITY --------------------------------------------- */

    public static function checkEnvKeys(array $keys): array
    {
        return collect($keys)
            ->reject(fn ($k) => ! empty(env($k)))
            ->values()
            ->all();
    }

    /* ---------- REPORT WRITER ------------------------------------------ */

    protected static function writeReport(array $issues): void
    {
        $dest = storage_path('logs/blot_preflight.log');
        File::put($dest,
            '[' . now() . "] Pre-Bootstrap report\n" .
            json_encode($issues, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );
    }
}
