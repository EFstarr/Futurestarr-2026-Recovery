<?php
namespace App\BLOT\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PreBootstrapValidator
{
    /**
     * Scan `app/Http/Controllers/**` for controller names that
     * occur more than once. Returns an array keyed by class name.
     *
     *  [
     *      'BlogController' => [
     *          '/full/path/to/A.php',
     *          '/full/path/to/B.php',
     *          …
     *      ],
     * ]
     */
    public static function findDuplicateControllers(): array
    {
        $duplicates = [];

        // Pull every PHP file under Controllers
        $controllerFiles = File::allFiles(app_path('Http/Controllers'));

        foreach ($controllerFiles as $file) {
            $contents = $file->getContents();

            // naive but fast regex – assumes "class XyzController"
            if (preg_match('/class\s+([A-Za-z0-9_]+Controller)\b/', $contents, $m)) {
                [$full, $class] = $m;
                $duplicates[$class][] = $file->getRealPath();
            }
        }

        // Leave only >1 occurrences
        return array_filter($duplicates, fn ($list) => count($list) > 1);
    }

    /**
     * Auto-fix duplicates:
     *   • Keep the most-recently-modified file
     *   • Move the rest to Legacy/{timestamp}_{basename}
     */
    public static function resolve(array $dupes): array
    {
        $legacyDir = app_path('Http/Controllers/Legacy');
        File::ensureDirectoryExists($legacyDir);

        $report = [];

        foreach ($dupes as $class => $files) {
            // sort newest → oldest
            usort($files, fn ($a, $b) => filemtime($b) <=> filemtime($a));

            $keeper = array_shift($files);      // newest
            $report[$class]['keep']  = $keeper;
            $report[$class]['moved'] = [];

            foreach ($files as $path) {
                $dest = $legacyDir . DIRECTORY_SEPARATOR .
                        date('Ymd_His') . '_' . basename($path);
                File::move($path, $dest);

                // leave a stub file so git shows a deletion + reason
                File::put($path, "<?php\n// moved to Legacy by BLOT on "
                                 . date('c') . "\n");

                $report[$class]['moved'][] = $dest;
            }
        }

        return $report;
    }
}
