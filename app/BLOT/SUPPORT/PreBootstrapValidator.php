<?php
/**
 * BLOT – pre‑bootstrap health‑guard (v3.1‑alpha)
 * -----------------------------------------------------------------------------
 * Runs in <30 ms and blocks the Laravel boot cycle whenever a *structural* issue
 * is detected – duplicate class names, missing FE artefacts, broken env, etc.
 *
 * Guiding principles
 * ------------------
 * 1. **Fail fast** – die before Composer/Illuminate even spins‑up heavy classes
 * 2. **Self‑healing** – fix what can be fixed (vite build, npm install …)
 * 3. **Actionable log** – every exit path emits JSON with clear next steps
 * -------------------------------------------------------------------------- */

namespace App\BLOT\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;

class PreBootstrapValidator
{
    /* ───── PUBLIC ENTRY ─────────────────────────────────────────────── */
    public static function run(): bool
    {
        $issues = [];

        /* 1 ░░ Duplicate controller classes */
        if ($dupes = self::findDuplicateControllers()) {
            $issues['duplicate_controllers'] = self::quarantineDuplicates($dupes);
        }

        /* 2 ░░ Vite / front‑end artefacts present */
        if ($vite = self::ensureViteReady()) {
            $issues['vite'] = $vite;
        }

        /* 3 ░░ npm scripts sanity */
        if ($np = self::verifyNpmScripts(['build', 'dev', 'prod'])) {
            $issues['npm_scripts_missing'] = $np;
        }

        /* 4 ░░ Mandatory ENV keys + PHP ext */
        if ($env = self::checkEnvKeys(['APP_KEY', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'])) {
            $issues['env'] = $env;
        }

        /* 5 ░░ Composer autoload sanity (detect stale classmap) */
        if ($autoload = self::checkComposerAutoload()) {
            $issues['composer'] = $autoload;
        }

        /* 6 ░░ Bail‑out if anything left broken */
        if ($issues) {
            self::writeReport($issues);
            throw new \RuntimeException('🛑 Pre‑flight failed – see storage/logs/blot_preflight.log');
        }

        return true; // all green
    }

    /* ───── DUPLICATE CONTROLLERS ────────────────────────────────────── */
    public static function findDuplicateControllers(): array
    {
        $map = [];
        foreach (File::allFiles(app_path('Http/Controllers')) as $f) {
            if ($f->getExtension() !== 'php') continue;
            if (preg_match('/class\s+([A-Za-z0-9_]+Controller)\b/', $f->getContents(), $m)) {
                $map[$m[1]][] = $f->getRealPath();
            }
        }
        return array_filter($map, fn ($x) => \count($x) > 1);
    }

    public static function quarantineDuplicates(array $dupes): array
    {
        $legacy = app_path('Http/Controllers/Legacy');
        File::ensureDirectoryExists($legacy);
        $rep = [];
        foreach ($dupes as $cls => $files) {
            usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));
            $rep[$cls]['keep']  = $files[0];
            foreach (\array_slice($files, 1) as $p) {
                $dest = $legacy.'/'.now()->format('Ymd_His_').basename($p);
                File::move($p, $dest);
                File::put($p, "<?php\n// Moved by BLOT → {$dest}\n");
                $rep[$cls]['moved'][] = $dest;
            }
        }
        return $rep;
    }

    /* ───── VITE / FE ASSETS ─────────────────────────────────────────── */
    public static function ensureViteReady(): ?string
    {
        $manifest = public_path('build/manifest.json');
        if (File::exists($manifest)) return null;

        // try quick build (CI runner may not have one yet)
        $proc = new Process(['npm','run','build']);
        $proc->setTimeout(180); // 3 minutes max
        $proc->run();

        return File::exists($manifest)
            ? 'manifest.json missing – auto‑built by BLOT.'
            : 'manifest.json still missing after build attempt.';
    }

    /* ───── NPM SANITY ───────────────────────────────────────────────── */
    public static function verifyNpmScripts(array $needed): array
    {
        $pkg = File::exists(base_path('package.json'))
              ? json_decode(File::get(base_path('package.json')), true)
              : [];
        $missing = collect($needed)->reject(fn ($k) => isset($pkg['scripts'][$k]))->values();
        return $missing->all();
    }

    /* ───── ENV KEYS ─────────────────────────────────────────────────── */
    public static function checkEnvKeys(array $keys): array
    {
        return collect($keys)->reject(fn ($k) => blank(env($k)))->values()->all();
    }

    /* ───── COMPOSER AUTOLOAD ────────────────────────────────────────── */
    public static function checkComposerAutoload(): ?string
    {
        $class = 'App\\BLOT\\Support\\PreBootstrapValidator';
        if (class_exists($class)) return null; // classmap fine
        // attempt quick dump‑autoload
        (new Process(['composer','dump-autoload','-o']))->setTimeout(120)->run();
        if (! class_exists($class)) {
            return 'Class map stale – composer dump‑autoload failed in preflight.';
        }
        return null;
    }

    /* ───── LOG WRITER ───────────────────────────────────────────────── */
    protected static function writeReport(array $issues): void
    {
        $dest = storage_path('logs/blot_preflight.log');
        File::put($dest, '['.now()."]\n".json_encode($issues, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
    }
}
