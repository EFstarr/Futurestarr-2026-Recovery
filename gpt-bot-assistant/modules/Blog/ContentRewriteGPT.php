<?php
namespace App\BLOT\Modules\Blog;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\BlogContent;

class ContentRewriteGPT
{
    public string $name = 'ContentRewriteGPT';
    public string $description = 'Auto-updates old blog content using AI rewrite logic to maintain freshness and SEO quality.';

    public function handle(): void
    {
        Log::info("[BLOT] Running ContentRewriteGPT module...");

        try {
            // Step 1: Find outdated blogs (e.g., older than 12 months)
            $outdatedBlogs = BlogContent::where('updated_at', '<', now()->subMonths(12))
                                        ->limit(10) // process in small batches
                                        ->get();

            foreach ($outdatedBlogs as $blog) {
                // Step 2: Generate improved content using GPT logic (placeholder for now)
                $rewrittenContent = $this->rewriteUsingGPT($blog->content);

                // Step 3: Save changes
                $blog->content = $rewrittenContent;
                $blog->meta_description = Str::limit(strip_tags($rewrittenContent), 155);
                $blog->save();

                Log::info("[BLOT] Rewrote blog ID {$blog->id}");
            }

            Log::info("[BLOT] ContentRewriteGPT module completed successfully.");
        } catch (\Exception $e) {
            Log::error("[BLOT] ContentRewriteGPT failed: " . $e->getMessage());
        }
    }

    private function rewriteUsingGPT(string $original): string
    {
        // Placeholder: In real implementation, send $original to GPT API and return improved version
        return "[REWRITTEN] " . $original;
    }
}
