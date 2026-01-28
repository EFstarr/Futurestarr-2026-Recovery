<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class NewsXmlSitemapController extends Controller
{
    public function index(): Response
    {
        $cacheKey = 'sitemap:news:xml:v2';
        $ttlSeconds = 900; // 15 min

        $xml = Cache::remember($cacheKey, $ttlSeconds, function (): string {
            $writer = new \XMLWriter();
            $writer->openMemory();
            $writer->startDocument('1.0', 'UTF-8');

            $writer->startElement('urlset');
            $writer->writeAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
            $writer->writeAttribute('xmlns:news', 'http://www.google.com/schemas/sitemap-news/0.9');

            $minDate = now()->subDays(2);

            BlogContent::query()
                ->select(['id', 'canonical_url', 'title', 'date', 'updated_at', 'cat_id'])
                ->whereIn('cat_id', [18])
                ->whereNotNull('canonical_url')
                ->where('canonical_url', '!=', '')
                ->where(function ($q) use ($minDate) {
                    $q->whereNotNull('date')->where('date', '>=', $minDate)
                      ->orWhere('updated_at', '>=', $minDate);
                })
                ->orderByDesc('id')
                ->chunkById(200, function ($rows) use ($writer) {
                    foreach ($rows as $row) {
                        $loc = trim((string) $row->canonical_url);
                        if ($loc === '') continue;

                        $loc = preg_replace('/News/', 'news', $loc, 1);

                        $title = trim((string) $row->title);
                        $title = preg_replace('/[\x00-\x1F\x7F]/u', '', $title) ?? $title;

                        $pubDate = $row->date
                            ? Carbon::parse($row->date)->toAtomString()
                            : ($row->updated_at ? Carbon::parse($row->updated_at)->toAtomString() : now()->toAtomString());

                        $writer->startElement('url');
                        $writer->writeElement('loc', $loc);

                        $writer->startElement('news:news');

                        $writer->startElement('news:publication');
                        $writer->writeElement('news:name', 'Future Starr');
                        $writer->writeElement('news:language', 'en');
                        $writer->endElement(); // news:publication

                        $writer->writeElement('news:publication_date', $pubDate);
                        $writer->writeElement('news:title', $title !== '' ? mb_substr($title, 0, 300) : 'Future Starr News');

                        $writer->endElement(); // news:news
                        $writer->endElement(); // url
                    }
                });

            $writer->endElement(); // urlset
            $writer->endDocument();

            return $writer->outputMemory();
        });

        // write static file too
        $path = public_path('news-sitemap.xml');
        $tmp = $path . '.tmp';
        File::put($tmp, $xml);
        @chmod($tmp, 0644);
        @rename($tmp, $path);

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
