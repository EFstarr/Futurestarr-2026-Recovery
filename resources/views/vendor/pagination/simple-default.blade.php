@if ($paginator->hasPages())
    <nav aria-label="{{ __('Pagination') }}">
        <ul class="pagination">

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-label="@lang('pagination.previous')">
                        @lang('pagination.previous')
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a
                        class="page-link"
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        aria-label="@lang('pagination.previous')"
                    >
                        @lang('pagination.previous')
                    </a>
                </li>
            @endif

            {{-- Optional: current page indicator (recommended UX, still minimal) --}}
            <li class="page-item active" aria-current="page">
                <span class="page-link">
                    {{ $paginator->currentPage() }}
                </span>
            </li>

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a
                        class="page-link"
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        aria-label="@lang('pagination.next')"
                    >
                        @lang('pagination.next')
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link" aria-label="@lang('pagination.next')">
                        @lang('pagination.next')
                    </span>
                </li>
            @endif

        </ul>
    </nav>
@endif
