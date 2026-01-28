<?php

namespace App\Http\Controllers;

use App\Models\BlogContent;
use App\Models\BlogLink;
use App\Models\BlogSubscription;
use App\Models\Metatags;
use App\Models\TalentCatagory;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Blog index (category optional)
     * Goals (2026):
     * - 500-safe null handling
     * - fewer queries (no loops)
     * - stable SEO meta selection per category
     * - pagination stable
     */
    public function index(string $cat_slug = null, Request $request)
    {
        // Always available for sidebar nav
        $talentCategories = TalentCatagory::query()
            ->select(['id', 'name', 'slug', 'catagory_image_path'])
            ->orderBy('name')
            ->get();

        if ($talentCategories->isEmpty()) {
            // Hard fail-safe: blog page still loads even if categories missing
            $metaTags = Metatags::query()->where('page_title', 'Blog')->first();
            $blogs = BlogContent::query()
                ->where('blog_status', 1)
                ->latest('id')
                ->paginate(10);

            $latestBlog = BlogContent::query()
                ->where('blog_status', 1)
                ->latest('id')
                ->first();

            return view('frontend.blog.index', compact('blogs', 'talentCategories', 'metaTags', 'latestBlog'))
                ->with('catid', null);
        }

        // Resolve category by slug (preferred) or fallback to first category
        $cat = null;
        if (!empty($cat_slug)) {
            $cat = TalentCatagory::query()->where('slug', $cat_slug)->first();
            if (!$cat) {
                Session::flash('info', 'Sorry No such category available.');
                return redirect()->route('blog.index');
            }
        } else {
            $cat = $talentCategories->first();
        }

        // Blog list for category
        $blogs = BlogContent::query()
            ->with('getBlogCatagories')
            ->select([
                'id', 'cat_id', 'title', 'slug', 'canonical_url',
                'blog_img', 'author_first_name', 'author_last_name',
                'blog_video', 'alt', 'author_image',
                'meta_tags', 'meta_keywords', 'meta_description',
                'blog_status', 'date',
            ])
            ->where([
                'cat_id' => $cat->id,
                'blog_status' => 1,
            ])
            ->latest('id')
            ->paginate(10);

        // Meta tags: category override else default Blog page meta
        $metaTags = Metatags::query()
            ->where([
                'type' => 'blog_category',
                'page_title' => $cat->name,
            ])
            ->first();

        if (!$metaTags) {
            $metaTags = Metatags::query()->where('page_title', 'Blog')->first();
        }

        $latestBlog = BlogContent::query()
            ->with('getBlogCatagories')
            ->select([
                'id', 'cat_id', 'title', 'slug', 'canonical_url',
                'blog_img', 'author_first_name', 'author_last_name',
                'blog_video', 'alt', 'author_image',
                'meta_tags', 'meta_keywords', 'meta_description',
                'blog_status',
            ])
            ->where('blog_status', 1)
            ->latest('id')
            ->first();

        // Preserve existing variable name used by the view
        $catid = $cat;

        return view('frontend.blog.index', compact('blogs', 'talentCategories', 'metaTags', 'latestBlog', 'catid'));
    }

    /**
     * Subscribe (AJAX)
     * Goals (2026):
     * - Laravel validation (no manual required checks)
     * - consistent JSON responses + status codes
     */
    public function store(Request $request)
    {
        if (!$request->ajax()) {
            return response()->json(['error' => 'No direct script access allowed.'], 400);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name'  => ['required', 'string', 'max:80'],
            'email'      => ['required', 'email', 'max:255'],
        ]);

        $exists = BlogSubscription::query()
            ->where('email', $validated['email'])
            ->exists();

        if ($exists) {
            return response()->json(['info' => 'You are already subscribed with Future Starr!'], 200);
        }

        BlogSubscription::query()->create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => $validated['email'],
        ]);

        return response()->json(['success' => 'Thank you for subscribing with Future Starr!'], 201);
    }

    /**
     * Blog detail (category slug + blog slug)
     * Goals (2026):
     * - 500-safe slug/category validation
     * - SEO-safe heading cleanup without breaking HTML
     * - canonical + og metadata prepared for view
     */
    public function singleDetailedRq(string $cat_slug = null, string $blog_slug = null, Request $request)
    {
        if (empty($blog_slug) || !is_string($blog_slug)) {
            return redirect()->route('blog.index');
        }

        $talentCategories = TalentCatagory::query()->orderBy('name')->get();

        $blogData = BlogContent::query()
            ->with(['getBlogCatagories', 'getBlogComments'])
            ->where('slug', $blog_slug)
            ->first();

        if (!$blogData) {
            Session::flash('info', 'Sorry No such blog available.');
            return redirect()->route('blog.index');
        }

        // Validate category slug against blog category unless "detailed" override is used
        $category = TalentCatagory::query()->where('id', $blogData->cat_id)->first();
        if (!$category) {
            Session::flash('info', 'Sorry No such blog available.');
            return redirect()->route('blog.index');
        }

        $isDetailedOverride = ($cat_slug === 'detailed');
        if (!$isDetailedOverride && $cat_slug && $category->slug !== $cat_slug) {
            Session::flash('info', 'Sorry No such blog available in this category.');
            return redirect()->route('blog.index');
        }

        $relatedBlogs = BlogContent::query()
            ->select([
                'id', 'cat_id', 'title', 'slug', 'canonical_url',
                'blog_img', 'author_first_name', 'author_last_name',
                'blog_video', 'alt', 'author_image',
                'meta_tags', 'meta_keywords', 'meta_description',
                'blog_status', 'date',
            ])
            ->where([
                'cat_id' => $blogData->cat_id,
                'blog_status' => 1,
            ])
            ->where('id', '!=', $blogData->id)
            ->inRandomOrder()
            ->take(15)
            ->get();

        // Normalize content for SEO + HTTPS
        $content = (string) $blogData->content;

        // Prevent multiple H1s by converting incoming H1 -> H2
        $content = str_replace(['<h1', '</h1'], ['<h2', '</h2'], $content);

        // Force https & www normalization (keeps existing behavior)
        $content = str_replace('http://futurestarr', 'https://www.futurestarr', $content);
        $content = str_replace('http://www.futurestarr', 'https://www.futurestarr', $content);

        // Remove duplicate headings (500-safe)
        $content = $this->removeDuplicateHeadings($content);

        // Remove heading that repeats the title (SEO cleanup)
        $title = (string) $blogData->title;
        if ($title !== '') {
            $lower = mb_strtolower($content);
            $needle = mb_strtolower('>' . $title);
            $pos = mb_stripos($lower, $needle);

            if ($pos !== false && $pos >= 2) {
                // Rough check "h1/h2/..." just before the title
                $maybeH = $content[$pos - 2] ?? '';
                if ($maybeH === 'h') {
                    $maybeTagNum = $content[$pos - 1] ?? '';
                    if (in_array($maybeTagNum, ['1','2','3','4','5','6'], true)) {
                        $tag = 'h' . $maybeTagNum;
                        $content = str_replace("<{$tag}>{$title}</{$tag}>", '', $content);
                    }
                }
            }
        }

        $blogData->content = $content;

        // Meta payload for view
        $metaTags = [
            'title' => Str::limit((string) $blogData->title, 45, '...'),
            'og_image' => rtrim(config('app.url'), '/') . '/' . ltrim((string) $blogData->blog_img, '/'),
        ];

        $tag_array = [
            'meta_tags' => (string) $blogData->meta_tags,
            'meta_keywords' => (string) $blogData->meta_keywords,
            'meta_description' => Str::limit((string) $blogData->meta_description, 45, '...'),
        ];

        $check = Auth::check();

        // Preserve existing variable name used by view
        $catog = ['cat' => $category->name];

        return view('frontend.blog.detailed', compact(
            'blogData',
            'talentCategories',
            'check',
            'relatedBlogs',
            'tag_array',
            'metaTags',
            'catog'
        ));
    }

    public function addBlogLinks(Request $request)
    {
        $validated = $request->validate([
            'anchor'  => ['required', 'string', 'max:255'],
            'website' => ['required', 'string', 'max:255'],
            'link'    => ['required', 'string', 'max:2048'],
            'term'    => ['required', 'string', 'max:255'],
            'blog_id' => ['required', 'integer'],
        ]);

        if (!Auth::check()) {
            return response()->json(['status' => false, 'info' => true], 401);
        }

        BlogLink::query()->create([
            'blog_id' => $validated['blog_id'],
            'user_id' => Auth::id(),
            'anchor'  => $validated['anchor'],
            'website' => $validated['website'],
            'link'    => $validated['link'],
        ]);

        return response()->json(['status' => true, 'success' => true], 201);
    }

    public function blogPostpage()
    {
        $talent_categories = TalentCatagory::query()->orderBy('name')->get();
        return view('frontend.blog.blog_post', compact('talent_categories'));
    }

    /**
     * Create blog post (admin/author)
     * Goals (2026):
     * - validate input
     * - safe uploads via Storage
     * - canonical URL uses category slug (not category name with spaces)
     * - avoid logging user out on success (removes surprising behavior)
     *
     * NOTE: If you must keep logout behavior for workflow, re-add it explicitly.
     */
    public function blogPostpageCreate(Request $request)
    {
        $validated = $request->validate([
            'category'          => ['required', 'integer', 'exists:talent_catagories,id'],
            'title'             => ['required', 'string', 'max:180'],
            'content'           => ['required', 'string'],
            'author_first_name' => ['required', 'string', 'max:80'],
            'author_last_name'  => ['required', 'string', 'max:80'],
            'meta-tags'         => ['nullable', 'string', 'max:255'],
            'alt-tags'          => ['nullable', 'string', 'max:255'],
            'meta-keywords'     => ['nullable', 'string', 'max:255'],
            'meta-description'  => ['nullable', 'string', 'max:300'],
            'feature_image'     => ['nullable', 'image', 'max:5120'], // 5MB
            'encode_image'      => ['nullable', 'string'],
            'draft'             => ['nullable'],
        ]);

        $category = TalentCatagory::query()->select(['id','name','slug'])->find($validated['category']);
        if (!$category) {
            Session::flash('error', 'Invalid category.');
            return redirect()->route('blog.post');
        }

        // Feature image upload (public disk recommended)
        $featurePath = 'blog-media/default-ad-banner.png';
        if ($request->hasFile('feature_image')) {
            $featurePath = $request->file('feature_image')->store('blog-media', 'public');
            $featurePath = 'storage/' . $featurePath;
        }

        // Optional author image from base64 (store in public disk)
        $authorPath = 'assets/images/default-ad-banner.png';
        $encoded = $request->input('encode_image');
        if (is_string($encoded) && str_contains($encoded, 'base64,')) {
            try {
                [$meta, $data] = explode('base64,', $encoded, 2);
                $raw = base64_decode($data, true);

                if ($raw !== false) {
                    $name = time() . '_' . Str::slug($validated['author_first_name']) . '.png';
                    $stored = 'blog-media/' . $name;

                    Storage::disk('public')->put($stored, $raw);
                    $authorPath = 'storage/' . $stored;
                }
            } catch (\Throwable $e) {
                // fail-safe: keep default author image
            }
        }

        $slug = Str::slug($validated['title'], '-');

        // Canonical uses category slug + blog slug (stable SEO; no spaces)
        $canonical = route('blog.index');
        $canonical = rtrim($canonical, '/') . '/' . $category->slug . '/' . $slug;

        $blog = BlogContent::query()->create([
            'cat_id'           => $category->id,
            'title'            => $validated['title'],
            'slug'             => $slug,
            'canonical_url'    => $canonical,
            'blog_img'         => $featurePath,
            'blog_video'       => '',
            'content'          => $validated['content'],
            'author_image'     => $authorPath,
            'author_first_name'=> $validated['author_first_name'],
            'author_last_name' => $validated['author_last_name'],
            'meta_tags'        => $validated['meta-tags'] ?? '',
            'alt'              => $validated['alt-tags'] ?? '',
            'meta_keywords'    => $validated['meta-keywords'] ?? '',
            'meta_description' => $validated['meta-description'] ?? '',
            'blog_status'      => $request->has('draft') ? 0 : 1,
            'date'             => CarbonImmutable::now(),
            'created_by'       => Auth::id() ?: null,
        ]);

        if ($blog) {
            Session::flash('success', 'Blog created successfully.');
            return redirect()->route('blog.index');
        }

        Session::flash('error', 'Technical error.');
        return redirect()->route('blog.post');
    }

    /**
     * SEO helper: remove duplicate headings while preserving HTML.
     * 500-safe: never throws; returns original on parse failure.
     */
    public function removeDuplicateHeadings(string $htmlContent): string
    {
        $htmlContent = trim($htmlContent);
        if ($htmlContent === '') return $htmlContent;

        // If content includes <figure>, keep as-is (preserves your legacy rule)
        if (stripos($htmlContent, '<figure') !== false) {
            return $htmlContent;
        }

        libxml_use_internal_errors(true);

        try {
            $dom = new \DOMDocument('1.0', 'UTF-8');

            // Wrap in container to safely parse fragments
            $wrapped = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>'
                . $htmlContent
                . '</body></html>';

            $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

            $seen = [];

            for ($i = 1; $i <= 6; $i++) {
                $nodes = $dom->getElementsByTagName('h' . $i);

                // DOMNodeList is live; iterate backwards when removing
                for ($n = $nodes->length - 1; $n >= 0; $n--) {
                    $heading = $nodes->item($n);
                    if (!$heading) continue;

                    $text = trim($heading->textContent ?? '');
                    if ($text === '') continue;

                    $key = mb_strtolower($text);

                    if (isset($seen[$key])) {
                        $heading->parentNode?->removeChild($heading);
                    } else {
                        $seen[$key] = true;
                    }
                }
            }

            // Extract body innerHTML
            $body = $dom->getElementsByTagName('body')->item(0);
            if (!$body) return $htmlContent;

            $out = '';
            foreach ($body->childNodes as $child) {
                $out .= $dom->saveHTML($child);
            }

            return $out ?: $htmlContent;
        } catch (\Throwable $e) {
            return $htmlContent;
        } finally {
            libxml_clear_errors();
        }
    }
}
