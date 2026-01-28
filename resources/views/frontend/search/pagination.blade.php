{{-- 2026 Pagination (accessible, modern, Tailwind-compatible, preserves filters) --}}
@if ($paginator->hasPages())
  <nav class="fs-pagination" role="navigation" aria-label="Pagination">
    <ul class="fs-pagination__list" role="list">

      {{-- Previous --}}
      <li class="fs-pagination__item fs-pagination__item--prev">
        @if ($paginator->onFirstPage())
          <span class="fs-pagination__link is-disabled" aria-disabled="true" aria-label="Previous page">
            ‹ <span class="fs-pagination__text">Previous</span>
          </span>
        @else
          <a
            class="fs-pagination__link"
            href="{{ $paginator->previousPageUrl() }}"
            rel="prev"
            aria-label="Previous page"
          >
            ‹ <span class="fs-pagination__text">Previous</span>
          </a>
        @endif
      </li>

      {{-- Pages --}}
      @foreach ($elements as $element)
        {{-- Dots --}}
        @if (is_string($element))
          <li class="fs-pagination__item fs-pagination__item--dots" aria-hidden="true">
            <span class="fs-pagination__link is-disabled">{{ $element }}</span>
          </li>
        @endif

        {{-- Links --}}
        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li class="fs-pagination__item is-active" aria-current="page">
                <span class="fs-pagination__link is-active">{{ $page }}</span>
              </li>
            @else
              <li class="fs-pagination__item">
                <a class="fs-pagination__link" href="{{ $url }}" aria-label="Go to page {{ $page }}">
                  {{ $page }}
                </a>
              </li>
            @endif
          @endforeach
        @endif
      @endforeach

      {{-- Next --}}
      <li class="fs-pagination__item fs-pagination__item--next">
        @if ($paginator->hasMorePages())
          <a
            class="fs-pagination__link"
            href="{{ $paginator->nextPageUrl() }}"
            rel="next"
            aria-label="Next page"
          >
            <span class="fs-pagination__text">Next</span> ›
          </a>
        @else
          <span class="fs-pagination__link is-disabled" aria-disabled="true" aria-label="Next page">
            <span class="fs-pagination__text">Next</span> ›
          </span>
        @endif
      </li>

    </ul>
  </nav>
@endif
