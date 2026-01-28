<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    /**
     * GET /search/{slug?}
     * Safe placeholder for Starr Search (Inertia page).
     * No heavy queries in Phase 1.
     */
    public function index(Request $request, ?string $slug = null): Response
    {
        $q = trim((string) $request->input('q', ''));

        return Inertia::render('Search/Index', [
            'query'    => $q,
            'category' => $slug ?? $request->input('category'),
            'results'  => [],
        ]);
    }

    /**
     * POST /search
     * Safe placeholder endpoint for live search dropdown / AJAX.
     * Returns empty results until Phase 3 search implementation.
     */
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->input('q', ''));
        $category = $request->input('category');

        // Hard guards to prevent abuse while still returning valid JSON.
        if (mb_strlen($q) > 200) {
            $q = mb_substr($q, 0, 200);
        }

        return response()->json([
            'query'    => $q,
            'category' => $category,
            'results'  => [],
        ]);
    }
}

