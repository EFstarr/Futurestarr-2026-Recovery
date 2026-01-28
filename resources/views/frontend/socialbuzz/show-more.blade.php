{{-- Social Buzz "Load more" pagination button (Vite/Ziggy/Inertia-safe) --}}

@php
  // Defensive: ensure $socialBuzzList is a countable collection/array.
  $buzzCount = is_countable($socialBuzzList ?? null) ? count($socialBuzzList) : 0;

  // Prefer an explicit $categoryInfo->id when available; fallback to $category.
  $categoryId = $categoryInfo->id ?? ($category ?? null);

  // Last item id for cursor pagination.
  $lastId = null;
  if ($buzzCount > 0) {
    // Works for arrays and collections
    $lastItem = is_array($socialBuzzList) ? end($socialBuzzList) : $socialBuzzList->last();
    $lastId = $lastItem->id ?? null;
  }
@endphp

@if($buzzCount > 0 && $lastId && $categoryId)
  <a href="javascript:void(0);"
     id="{{ $lastId }}"
     class="show_more btn btn-success text-center"
     title="Load more posts"
     data-category="{{ $categoryId }}"
     data-role="social-buzz-load-more">
     Show more
  </a>

  <span class="loding btn btn-success text-center" style="display:none;" aria-live="polite">
    <span class="loding_txt">Loading...</span>
  </span>
@endif
