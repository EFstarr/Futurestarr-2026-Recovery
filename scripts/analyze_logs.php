<?php

// Laravel log analyzer script

$logFile = $argv[1] ?? 'storage/logs/laravel.log';

if (!file_exists($logFile)) {
    fwrite(STDERR, "Log file not found: {$logFile}\n");
    exit(1);
}

$lines = file($logFile);

// Define common error patterns and corresponding suggested fixes
$patterns = [
    '/Class "Facade\\\\Ignition\\\\IgnitionServiceProvider" not found/' =>
        'Run `composer install` or clear cached providers with `php artisan clear-compiled`.',

    '/Unable to prepare route .* Another route has already been assigned name \[(.+)\]/' =>
        'Check your route definitions for duplicate route names.',

    '/Command \"([^\"]+)\" is not defined/' =>
        'Check the Artisan command for typos.',

    '/View \[([^\]]+)\] not found/' =>
        'Ensure the referenced view exists under resources/views.',

    '/Allowed memory size .* exhausted/' =>
        'Increase PHP memory_limit in php.ini or optimize code to reduce memory usage.',

    '/Too few arguments to function ([^(]+)/' =>
        'Verify route parameters and controller method signatures.'
];

foreach ($lines as $line) {
    foreach ($patterns as $pattern => $suggestion) {
        if (preg_match($pattern, $line, $matches)) {
            echo "Error Detected: " . trim($line) . "\n";
            echo "Suggested Fix: {$suggestion}\n\n";
            break;
        }
    }
}

?>
