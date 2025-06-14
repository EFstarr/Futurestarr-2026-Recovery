<?php
namespace App\BLOT\Modules\Core;

use Illuminate\Support\Facades\Log;
use App\BLOT\Support\Git;

class CIcdSentinel
{
    public string $name        = 'CI/CD Sentinel';
    public string $description = 'Monitors GitHub Actions, disk usage, PAT validity, retries failed jobs.';

    public function handle(): void
    {
        if ($this->workflowFailed()) {
            Git::commentOnLatestCommit('CI failed – auto-retry triggered by BLOT.');
            $this->rerunWorkflow();
        }
    }
}
