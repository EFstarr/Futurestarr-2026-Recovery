<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class XmlSitemapController extends Controller
{
    public function index(): Response
    {
        $cacheKey = 'sitemap:primary:xml:v3';
        $ttlSeconds = 3600;

        $xml = Cache::remember($cacheKey, $ttlSeconds, function (): string {
            $writer = new \XMLWriter();
            $writer->openMemory();
            $writer->startDocument('1.0', 'UTF-8');

            $writer->startElement('urlset');
            $writer->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

            $this->writeUrl($writer, url('/'), null, 'daily', '1.0');

            $staticPaths = [
                'login',
                'register',
                'star-search',
                'talent-mall',
                'social-buzz',
                'blog',
                'privacy-policy',
                'contact-us',
                'about-us',
                'term-conditions',
                'refund-policy',
            ];

            foreach ($staticPaths as $path) {
                $this->writeUrl($writer, url('/' . ltrim($path, '/')), null, 'weekly', '0.8');
            }

            BlogContent::query()
                ->select(['id', 'slug', 'updated_at'])
                ->where('blog_status', '1')
                ->whereNotIn('cat_id', [18])
                ->whereNotNull('slug')
                ->where('slug', '!=', '')
                ->orderBy('id')
                ->chunkById(500, function ($rows) use ($writer) {
                    foreach ($rows as $row) {
                        $loc = url('/blog/' . ltrim((string) $row->slug, '/'));
                        $lastmod = $row->updated_at
                            ? Carbon::parse($row->updated_at)->toAtomString()
                            : now()->toAtomString();

                        $this->writeUrl($writer, $loc, $lastmod, 'weekly', '0.64');
                    }
                });

            $writer->endElement(); // urlset
            $writer->endDocument();

            return $writer->outputMemory();
        });

        $path = public_path('sitemap.xml');
        $tmp = $path . '.tmp';
        File::put($tmp, $xml);
        @chmod($tmp, 0644);
        @rename($tmp, $path);

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function writeUrl(\XMLWriter $writer, string $loc, ?string $lastmod, string $changefreq, string $priority): void
    {
        $writer->startElement('url');
        $writer->writeElement('loc', $loc);
        if ($lastmod) $writer->writeElement('lastmod', $lastmod);
        $writer->writeElement('changefreq', $changefreq);
        $writer->writeElement('priority', $priority);
        $writer->endElement();
    }
}
