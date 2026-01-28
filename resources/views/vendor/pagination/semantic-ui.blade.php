@if ($paginator->hasPages())
    <nav class="ui pagination menu" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <div class="icon item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                <i class="left chevron icon" aria-hidden="true"></i>
            </div>
        @else
            <a class="icon item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                <i class="left chevron icon" aria-hidden="true"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <div class="item disabled" aria-disabled="true">
                    {{ $element }}
                </div>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <div class="item active" aria-current="page" aria-label="{{ __('Page :page, current page', ['page' => $page]) }}">
                            {{ $page }}
                        </div>
                    @else
                        <a class="item" href="{{ $url }}" aria-label="{{ __('Go to page :page', ['page' => $page]) }}">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="icon item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                <i class="right chevron icon" aria-hidden="true"></i>
            </a>
        @else
            <div class="icon item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                <i class="right chevron icon" aria-hidden="true"></i>
            </div>
        @endif
    </nav>
@endif