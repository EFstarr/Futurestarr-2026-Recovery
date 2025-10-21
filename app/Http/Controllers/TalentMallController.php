<?php

namespace App\Http\Controllers;

use App\Models\{TalentCatagory, Talents, TalentView, Metatags, PurchasedProduct, LivestreamVideo, TalentAwards, TalentRiders, Fanbase, UserCarts, BuyerContacts, ChatMessage};
use App\Traits\MailsendTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Cache, Crypt, Response, Validator};
use Illuminate\View\View;

class TalentMallController extends Controller
{
    use MailsendTrait;

    /**
     * Display the main Talent Mall page with all categories.
     */
    public function index(): View
    {
        $categories = Cache::remember('talent_mall_categories', now()->addHour(), function () {
            return TalentCatagory::whereNotIn('id', [17, 18])->get();
        });

        $metaTags = Cache::remember('meta_tags_talent_mall', now()->addHour(), function () {
            return Metatags::where('page_title', 'Talent Mall')->first();
        });

        return view('frontend.talentmall.index', compact('categories', 'metaTags'));
    }

    /**
     * Display the talent listing page for a specific category.
     * Uses Route Model Binding to find the category from the slug.
     */
    public function category(TalentCatagory $category): View
    {
        $categories = TalentCatagory::all();
        $metaTags = Metatags::where(['type' => 'Categories', 'page_title' => $category->name])->first();

        // Fetch the initial set of talents for the category page
        $talents = Talents::with('user', 'commercialMedia', 'sampleMedia')
            ->approvedActive()
            ->where('talent_category_id', $category->id)
            ->latest()
            ->limit(9)
            ->get();

        $totalCount = Talents::approvedActive()->where('talent_category_id', $category->id)->count();

        return view('frontend.talentmall.info', compact('categories', 'talents', 'metaTags', 'category', 'totalCount'));
    }

    /**
     * Handles AJAX requests for filtering talents.
     */
    public function filter(Request $request)
    {
        // --- OPTIMIZATION: Clean, chainable query building ---
        $query = Talents::with('user', 'commercialMedia', 'sampleMedia')->approvedActive();

        if ($request->filled('categories')) {
            $query->whereIn('talent_category_id', $request->categories);
        }
        if ($request->filled('price')) {
            $query->whereBetween('price', [0, $request->price]);
        }
        if ($request->filled('stars')) {
            // Assuming 'avg_rating' is the correct column for star ratings
            $query->whereIn('avg_rating', $request->stars);
        }

        $talents = $query->latest()->limit(9)->get();
        // We need a separate query for the total count without the limit
        $totalCount = (clone $query)->count();

        return Response::json([
            'talents' => view('frontend.talentmall.ajax-list', compact('talents'))->render(),
            'load_more' => view('frontend.talentmall.show-more-button', compact('totalCount', 'talents'))->render(),
            'customClass' => $talents->isEmpty() ? 'talent_list' : ''
        ]);
    }

    /**
     * Display a single talent's product information page.
     * Uses Route Model Binding for efficiency and clarity.
     */
    public function show(Request $request, Talents $talent): View
    {
        // Ensure only approved and active talents can be viewed
        if (!$talent->approved || $talent->active !== 'Active') {
            abort(404);
        }

        // Record a unique view for the talent based on IP address
        TalentView::firstOrCreate(['ip_address' => $request->ip(), 'talent_id' => $talent->id]);
        $talent->increment('view');

        // Eager load all necessary relationships for the view
        $talent->loadCount(['getTalentRiders', 'getTalentAwards', 'getDownloads'])
            ->load(['commercialMedia', 'sampleMedia', 'productMedia', 'talentComments', 'getUserData', 'alreadyAwarded', 'selfRider']);

        // Get similar talents from the same category
        $similarTalents = $this->getSimilarTalents($talent);

        $checkItemInCart = 0;
        if (Auth::check()) {
            $checkItemInCart = PurchasedProduct::where([
                'talent_id' => $talent->id,
                'user_id' => Auth::id(),
                'delete_flag' => 0,
            ])->exists();
        }

        $livestreamData = LivestreamVideo::where('user_id', $talent->user_id)->first();

        return view('frontend.talentmall.product-info', compact('talent', 'similarTalents', 'checkItemInCart', 'livestreamData'));
    }

    /**
     * Add an award to a talent. (Requires authentication)
     */
    public function addAward(Request $request)
    {
        $validated = $request->validate(['talent_id' => 'required|string']);

        try {
            $talentId = Crypt::decryptString($validated['talent_id']);
            TalentAwards::firstOrCreate(['talent_id' => $talentId, 'user_id' => Auth::id()], ['awards' => 1]);

            // Recalculate and update the total awards
            $awardCount = TalentAwards::where('talent_id', $talentId)->count();
            Talents::where('id', $talentId)->update(['award' => min($awardCount, 5)]);

            return Response::json(['success' => 'Award added successfully.']);
        } catch (\Exception $e) {
            return Response::json(['error' => 'Unable to process award.'], 500);
        }
    }

    /**
     * Add the authenticated user as a "rider" for a talent.
     */
    public function addRider(Request $request)
    {
        $validated = $request->validate(['talent_id' => 'required|string']);
        $userId = Auth::id();

        try {
            $talentId = Crypt::decryptString($validated['talent_id']);
            $talent = Talents::findOrFail($talentId);

            $rider = TalentRiders::firstOrCreate(
                ['user_id' => $userId, 'talent_id' => $talentId],
                ['talent_by' => $talent->user_id, 'rider' => 1]
            );

            // If a new rider was created, update fanbase and send notification
            if ($rider->wasRecentlyCreated) {
                Fanbase::firstOrCreate(['follower' => $userId, 'following' => $talent->user_id]);
                // You can add your email notification logic here
                return Response::json(['success' => 'Rider added successfully.']);
            }

            return Response::json(['info' => 'You are already a rider for this talent.']);
        } catch (\Exception $e) {
            return Response::json(['error' => 'An error occurred while adding rider.'], 500);
        }
    }

    /**
     * Add a product to the user's shopping cart.
     */
    public function addToCart(Request $request)
    {
        $validated = $request->validate(['talent_id' => 'required|integer|exists:talents,id']);
        $userId = Auth::id();

        if (PurchasedProduct::where(['talent_id' => $validated['talent_id'], 'user_id' => $userId])->exists()) {
            return Response::json(['info' => 'You have already purchased this item.']);
        }

        $cart = UserCarts::firstOrCreate(
            ['user_id' => $userId, 'active' => 0, 'status_id' => 1],
            ['title' => 'cart_' . $userId]
        );

        $talent = Talents::find($validated['talent_id']);
        $product = PurchasedProduct::firstOrCreate(
            ['cart_id' => $cart->id, 'talent_id' => $talent->id],
            [
                'user_id' => $userId,
                'title' => $talent->title,
                'unit_price' => $talent->price,
                'quantity' => 1,
                'total_amount' => $talent->price,
            ]
        );

        return $product->wasRecentlyCreated
            ? Response::json(['success' => 'Product added to cart.'])
            : Response::json(['info' => 'Product is already in your cart.']);
    }

    /**
     * Helper method to get similar talents.
     */
    private function getSimilarTalents(Talents $talent): \Illuminate\Database\Eloquent\Collection
    {
        return Cache::remember("similar_talents_{$talent->id}", now()->addMinutes(30), function () use ($talent) {
            return Talents::with('commercialMedia', 'sampleMedia')
                ->approvedActive()
                ->where('talent_category_id', $talent->talent_category_id)
                ->where('id', '!=', $talent->id)
                ->inRandomOrder()
                ->limit(6)
                ->get();
        });
    }
}

