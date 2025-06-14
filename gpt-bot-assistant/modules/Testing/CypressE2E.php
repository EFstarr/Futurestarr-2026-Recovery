<?php

namespace App\BLOT\Modules\Testing;

use Illuminate\Support\Facades\Log;

class CypressE2E
{
    public string $name = 'CypressE2E';
    public string $description = 'Runs end-to-end browser-based tests on core platform workflows using Cypress.';

    public function handle(): void
    {
        Log::info("[BLOT] Running CypressE2E tests...");
        exec('npx cypress run', $output, $status);
        Log::info("[BLOT] CypressE2E Status: $status | Output: ", $output);
    }
}
