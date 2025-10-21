<?php

namespace App\Http\Controllers;

use App\Models\TalentCatagory;
use App\Models\Talents;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TalentSearchController extends Controller
{
    /**
     * Handle the talent search request.
     *
     * This method builds a dynamic query based on the incoming request parameters,
     * including search terms, categories, and price ranges.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        // Start with the base query for approved and active talents
        $query = Talents::query()->approvedActive()
            ->with(['user', 'category']); // Eager load relationships to prevent N+1 queries

        // Apply search term filter if provided
        if ($request->filled('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('product_info', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('first_name', 'LIKE', "%{$searchTerm}%")
                                ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                                ->orWhere('username', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // Apply category filter if provided
        if ($request->filled('category_id')) {
            $query->where('talent_category_id', $request->input('category_id'));
        }

        // Apply price range filter if provided
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // Paginate the results, and append all query string parameters
        // to the pagination links (e.g., /search?search=test&page=2)
        $talents = $query->latest()->paginate(12)->withQueryString();

        // Fetch categories for the filter dropdown
        $categories = TalentCatagory::orderBy('name')->get();

        return view('frontend.talent-search.index', [
            'talents' => $talents,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category_id', 'min_price', 'max_price']),
        ]);
    }
}
