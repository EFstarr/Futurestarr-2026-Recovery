@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4" role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        {{-- Mobile: Prev/Next --}}
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-400" aria-disabled="true">
                    {{ __('Previous') }}
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="inline-flex items-center rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    {{ __('Previous') }}
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="inline-flex items-center rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    {{ __('Next') }}
                </a>
            @else
                <span class="inline-flex items-center rounded-md border border-gray-200 px-3 py-2 text-sm font-medium text-gray-400" aria-disabled="true">
                    {{ __('Next') }}
                </span>
            @endif
        </div>

        {{-- Desktop: Page numbers --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <p class="text-sm text-gray-500">
                {!! __('Showing') !!}
                <span class="font-medium text-gray-800">{{ $paginator->firstItem() }}</span>
                {!! __('to') !!}
                <span class="font-medium text-gray-800">{{ $paginator->lastItem() }}</span>
                {!! __('of') !!}
                <span class="font-medium text-gray-800">{{ $paginator->total() }}</span>
                {!! __('results') !!}
            </p>

            <ul class="inline-flex items-center gap-1" aria-label="{{ __('Pagination') }}">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <li aria-disabled="true">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-400">
                            <span class="sr-only">{{ __('Previous') }}</span>
                            <span aria-hidden="true">&lsaquo;</span>
                        </span>
                    </li>
                @else
                    <li>
                        <a
                            href="{{ $paginator->previousPageUrl() }}"
                            rel="prev"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50"
                            aria-label="{{ __('Previous') }}"
                        >
                            <span aria-hidden="true">&lsaquo;</span>
                        </a>
                    </li>
                @endif

                {{-- Elements --}}
                @foreach ($elements as $element)
                    {{-- Dots --}}
                    @if (is_string($element))
                        <li aria-disabled="true">
                            <span class="inline-flex h-10 min-w-[2.5rem] items-center justify-center rounded-lg border border-transparent px-3 text-gray-400">
                                {{ $element }}
                            </span>
                        </li>
                    @endif

                    {{-- Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li aria-current="page">
                                    <span class="inline-flex h-10 min-w-[2.5rem] items-center justify-center rounded-lg bg-amber-400 px-3 font-semibold text-black shadow-sm">
                                        {{ $page }}
                                    </span>
                                </li>
                            @else
                                <li>
                                    <a
                                        href="{{ $url }}"
                                        class="inline-flex h-10 min-w-[2.5rem] items-center justify-center rounded-lg border border-gray-200 px-3 text-gray-700 hover:bg-gray-50"
                                        aria-label="{{ __('Go to page :page', ['page' => $page]) }}"
                                    >
                                        {{ $page }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <li>
                        <a
                            href="{{ $paginator->nextPageUrl() }}"
                            rel="next"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50"
                            aria-label="{{ __('Next') }}"
                        >
                            <span aria-hidden="true">&rsaquo;</span>
                        </a>
                    </li>
                @else
                    <li aria-disabled="true">
                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-400">
                            <span class="sr-only">{{ __('Next') }}</span>
                            <span aria-hidden="true">&rsaquo;</span>
                        </span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif
