<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{
    Talents, TalentView, PurchasedProduct, LivestreamVideo, TalentCatagory,
    TalentAwards, TalentRiders, BuyerContacts, UserCarts, Fanbase, Metatags
};
use Illuminate\Support\Facades\{
    Auth, Response, Validator, Crypt, DB, Session
};
use Carbon\Carbon;

class TalentMallController extends Controller
{
    public function index()
    {
        $categories = TalentCatagory::all();
        $metaTags = Metatags::where('page_title', 'Talent Mall')->first();

        return view('frontend.talentmall.index', compact('categories', 'metaTags'));
    }

    public function show(Request $request, $slug = '')
    {
        if ($request->ajax() || $request->has(['price', 'categories', 'stars'])) {
            $query = Talents::with('user', 'commercialMedia', 'sampleMedia')->approvedActive();

            if ($request->filled('categories')) {
                $query->whereIn('talent_category_id', $request->categories);
            }
            if ($request->filled('price')) {
                $query->whereBetween('price', [0, $request->price]);
            }
            if ($request->filled('stars')) {
                $query->whereIn('avg_rating', $request->stars);
            }

            $talents = $query->latest()->limit(9)->get();
            $totalCount = $query->count();

            return Response::json([
                'talents' => view('frontend.talentmall.ajax-list', compact('talents'))->render(),
                'load_more' => view('frontend.talentmall.show-more-button', compact('totalCount', 'talents'))->render(),
                'customClass' => $talents->isEmpty() ? 'talent_list' : ''
            ]);
        } else {
            $categories = TalentCatagory::all();
            $category = TalentCatagory::where('slug', $slug)->firstOrFail();

            $talents = Talents::with('user', 'commercialMedia', 'sampleMedia')
                ->approvedActive()
                ->where('talent_category_id', $category->id)
                ->latest()->limit(9)->get();

            $metaTags = Metatags::where(['type' => 'Categories', 'page_title' => $category->name])->first();
            $totalCount = Talents::approvedActive()->where('talent_category_id', $category->id)->count();

            return view('frontend.talentmall.info', compact('categories', 'talents', 'metaTags', 'category', 'totalCount'));
        }
    }

    public function showMoreTalent(Request $request)
    {
        return $this->show($request);
    }
public function show(Request $request, $slug = '')
{
    return $this->productInfo($request, $slug);
}

public function productInfo(Request $request, $slug)
{
    $talent = Talents::withCount(['getTalentRiders', 'getTalentAwards', 'getDownloads'])
        ->with([
            'commercialMedia', 'sampleMedia', 'productMedia', 'talentComments',
            'getUserData', 'getTalentAwards', 'getTalentRiders', 'getDownloads',
            'alreadyAwarded', 'selfRider'
        ])
        ->approvedActive()
        ->where('slug', $slug)
        ->firstOrFail();

    $ip = $request->ip();
    TalentView::firstOrCreate(['ip_address' => $ip, 'talent_id' => $talent->id]);
    $talent->increment('view');

    // Continue with rest of your logic...
}

        $similarTalent = Talents::with('commercialMedia', 'sampleMedia')
            ->approvedActive()
            ->where('talent_category_id', $talent->talent_category_id)
            ->where('slug', '!=', $slug)
            ->inRandomOrder()
            ->limit(6)
            ->get();

        $checkItemInCart = Auth::check() ? PurchasedProduct::where([
            'talent_id' => $talent->id,
            'user_id' => Auth::id(),
            'delete_flag' => 0
        ])->count() : 0;

        $metaTags = [
            'title' => $talent->title,
            'description' => $talent->product_info,
            'keywords' => $talent->title,
            'og_image' => optional($talent->commercialMedia->first())->image_path ?? '',
            'og_video' => optional($talent->sampleMedia->first())->path_name ?? ''
        ];

        $livestream_data_get = LivestreamVideo::where('user_id', $talent->getUserData->id)->first();

        return view('frontend.talentmall.product-info', compact(
            'talent', 'similarTalent', 'checkItemInCart', 'metaTags', 'livestream_data_get'
        ));
    }

    // Methods below remain the same (copied directly from your previous full controller)
    public function giveTalentAward(Request $request) { /*... your existing code ...*/ }

    public function addRiderToTalent(Request $request) { /*... your existing code ...*/ }

    public function addBuyerContactMessage(Request $request) { /*... your existing code ...*/ }

    public function addTalentToCart(Request $request) { /*... your existing code ...*/ }

    public function productUrl(Request $request) { /*... your existing code ...*/ }
}
