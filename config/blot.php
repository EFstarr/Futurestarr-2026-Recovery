<?php
/*
|--------------------------------------------------------------------------
| BLOT Configuration
|--------------------------------------------------------------------------
|  This file centralises runtime flags so they don’t sit in .env only.
*/
return [
    // Core runtime
    'exec_mode'          => env('BLOT_EXEC_MODE', 'patch'),   // audit | patch
    'auto_commit'        => env('BLOT_AUTO_COMMIT', true),
    'auto_push'          => env('BLOT_AUTO_PUSH', true),
    'git_branch'         => env('BLOT_GIT_BRANCH', 'staging'),
    'gh_pat'             => env('BLOT_GH_PAT'),

    // Human governance
    'owner_email'        => 'estandley2013@yahoo.com',
    'max_human_ratio'    => 0.01,

    // Safety nets
    'stop_on_failed_tests' => true,
    'rollback_threshold'   => 0.005,  // 0.5 % error rate

    // DB override – use production DB in staging env for now
    'db' => [
        'connection' => env('DB_CONNECTION', 'mysql'),
        'database'   => env('DB_DATABASE', 'forge'),
        'username'   => env('DB_USERNAME', 'forge'),
    ],

    // Module toggle matrix (true = loaded)
    'modules' => [
        'CI/CD_Sentinel'        => true,
        'AutoPatchController'   => true,
        'RevenueStreamAnalyzer' => true,
        'BrokenImageRepair'     => true,
        'AssetVersionSync'      => true,
        'StarrSearchUX'         => true,
        'TalentMallUI'          => true,
        'ArtistBioFlow'         => true,
        'CheckoutFixer'         => true,
        'PaymentGatewayTester'  => true,
        'AdsenseInjectorBulk'   => true,
        'TrafficSurgePredictor' => true,
        'CPCSmartBoost'         => true,
        'AutoAdInjector'        => true,
        'FullStackPerformanceTuner' => true,
        'SecurityShield'             => true,
        'SEOAuditor'                 => true,
        'ErrorAnomalyDetector'       => true,
    ],
];