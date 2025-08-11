<?php

namespace App\Http\Controllers\BackendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\BlogContent;
use App\Models\TalentCatagory;   // (intentional spelling to match your model)
use App\Models\Metatags;

class HomeController extends Controller
{
    /**
     * Primary homepage endpoint.
     */
    public function index(Request $request)
    {
        // Content needed by the homepage
        $blogs = BlogContent::with('getBlogCatagories')
            ->where('blog_status', 1)
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $metaTags = Metatags::where('page_title', 'Home')->first();

        // Your app excludes id=17 from the random set
        $catagories = TalentCatagory::whereNotIn('id', [17])
            ->inRandomOrder()
            ->limit(8)
            ->get();

        // One-time welcome popup handling
        $display_pop = session('welcome_user');
        if ($display_pop === 'seller' || $display_pop === 'buyer') {
            $request->session()->forget('welcome_user');
        }

        // Pick the first view that actually exists (so we never fall over to Laravel's splash unless we must)
        $view = $this->firstExistingView([
            'homenew',        // preferred FutureStarr homepage
            'home',           // legacy blade
            'home.index',
            'pages.home',
            'welcome',        // absolute last resort
        ]);

        return view($view, [
            'blogs'        => $blogs,
            'metaTags'     => $metaTags,
            'catagories'   => $catagories, // keep key name to match blades
            'display_pop'  => $display_pop,
        ]);
    }

    /**
     * Some routes call newhome2(); keep it as an alias.
     */
    public function newhome2(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Legacy “old homepage” — only used if you still link to it.
     * Falls back to index() if the old view is missing.
     */
    public function oldhomepage(Request $request)
    {
        $blogs = BlogContent::with('getBlogCatagories')
            ->where('blog_status', 1)
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $metaTags   = Metatags::where('page_title', 'Home')->first();
        $catagories = TalentCatagory::inRandomOrder()->limit(8)->get();

        if (view()->exists('home--old')) {
            return view('home--old', compact('blogs', 'metaTags', 'catagories'));
        }

        return $this->index($request);
    }

    /**
     * Utility: find the first existing view name from a list.
     */
    protected function firstExistingView(array $candidates): string
    {
        foreach ($candidates as $v) {
            if (view()->exists($v)) {
                return $v;
            }
        }
        return 'welcome';
    }
}
