<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class BlogSitemapController extends Controller
{
    /**
     * Blog sitemap (writes /public/blog-sitemap.xml by default)
     *
     * Goals:
     * - No Model::all() (memory safe)
     * - Chunked DB reads
     * - XMLWriter (lower memory pressure)
     * - Cached XML output
     * - Atomic write w/ lock (prevents concurrent partial writes)
     */
    public function index(Request $request): Response
    {
        // If you *must* keep sitemap.xml, set this to 'sitemap.xml'.
        $publicFilename = 'blog-sitemap.xml';

        // Cache versioning: changes automatically when blog content updates.
        $latestUpdatedAt = BlogContent::query()->max('updated_at');
        $version = $latestUpdatedAt ? Carbon::parse($latestUpdatedAt)->timestamp : 0;

        $cacheKey = "sitemap:blog:xml:v2:{$version}";
        $ttlSeconds = 3600; // 1 hour (ok because version changes when content updates)

        $xml = Cache::remember($cacheKey, $ttlSeconds, function () {
            $writer = new \XMLWriter();
            $writer->openMemory();
            $writer->startDocument('1.0', 'UTF-8');
            $writer->startElement('urlset');
            $writer->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

            BlogContent::query()
                ->select(['id', 'canonical_url', 'updated_at'])
                ->whereNotNull('canonical_url')
                ->where('canonical_url', '!=', '')
                ->orderBy('id')
                ->chunkById(500, function ($posts) use ($writer) {
                    foreach ($posts as $post) {
                        $loc = trim((string) $post->canonical_url);

                        // Require absolute URLs; skip malformed values.
                        if ($loc === '' || !preg_match('#^https?://#i', $loc)) {
                            continue;
                        }

                        $lastmod = $post->updated_at
                            ? Carbon::parse($post->updated_at)->toAtomString()
                            : now()->toAtomString();

                        $writer->startElement('url');
                        $writer->writeElement('loc', $loc);
                        $writer->writeElement('lastmod', $lastmod);
                        $writer->writeElement('changefreq', 'daily');
                        $writer->writeElement('priority', '0.8');
                        $writer->endElement(); // url
                    }
                }, 'id');

            $writer->endElement(); // urlset
            $writer->endDocument();

            return $writer->outputMemory();
        });

        // Atomic write + lock (prevents concurrent write corruption)
        $lock = Cache::lock('lock:sitemap:blog:write', 15);

        try {
            $lock->block(5, function () use ($xml, $publicFilename) {
                $path = public_path($publicFilename);
                $tmp  = $path . '.tmp';

                File::put($tmp, $xml);
                @chmod($tmp, 0644);
                @rename($tmp, $path);
            });
        } catch (\Throwable $e) {
            // If lock fails, still return XML (don’t break production traffic)
        } finally {
            optional($lock)->release();
        }

        return response($xml, 200, [
            'Content-Type'  => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}

