{{-- resources/views/frontend/talent/index.blade.php (example path) --}}
@extends('layouts.app-v2')

@section('title', 'Talent Mall')

@section('content')
<main class="container py-4 py-md-5" data-module="talent-grid">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-10">

            {{-- Header --}}
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-4">
                <div>
                    <h1 class="mb-1">Talent Mall</h1>
                    <p class="text-muted mb-0">Browse digital products, performances, and creative works for sale.</p>
                </div>

                {{-- Quick actions (guarded to avoid 500s if routes differ per env) --}}
                <div class="d-flex flex-wrap gap-2">
                    @if(Route::has('search.index'))
                        <a class="btn btn-outline-secondary" href="{{ route('search.index') }}">Starr Search</a>
                    @endif

                    @auth
                        @if(auth()->user()->role_id === '4' && Route::has('seller.index'))
                            <a class="btn btn-primary" href="{{ route('seller.index') }}">Seller Dashboard</a>
                        @elseif(auth()->user()->role_id === '3' && Route::has('buyer.dashboard'))
                            <a class="btn btn-primary" href="{{ route('buyer.dashboard') }}">Buyer Dashboard</a>
                        @endif
                    @endauth
                </div>
            </div>

            {{-- Flash (no inline scripts; uses app-v2 flash-toastr module) --}}
            @if (session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
                @php
                    $flashType = session()->has('success') ? 'success' :
                                 (session()->has('error') ? 'error' :
                                 (session()->has('warning') ? 'warning' : 'info'));
                    $flashMsg = session()->get($flashType);
                @endphp

                <div
                    class="alert alert-{{ $flashType === 'error' ? 'danger' : $flashType }} mb-4"
                    role="alert"
                    data-module="flash-toastr"
                    data-flash-type="{{ $flashType }}"
                    data-flash-message="{{ $flashMsg }}"
                >
                    {{ $flashMsg }}
                </div>
            @endif

            {{-- Grid shell (module-controlled; safe fallback if JS not present) --}}
            <section class="card">
                <div class="card-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h2 class="h5 mb-0">Featured</h2>

                        {{-- Optional: expose config to the JS module without inline scripts --}}
                        <div
                            class="d-none"
                            data-talent-grid-config
                            data-endpoint="{{ Route::has('talent.index') ? route('talent.index') : url()->current() }}"
                            data-auth="{{ auth()->check() ? '1' : '0' }}"
                        ></div>
                    </div>

                    {{-- Progressive enhancement target --}}
                    <div class="row g-3" data-talent-grid-root>
                        {{-- Server-rendered fallback (kept minimal). Replace with a loop if you already have $talents. --}}
                        @isset($talents)
                            @forelse($talents as $talent)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <article class="border rounded p-3 h-100">
                                        <h3 class="h6 mb-1">{{ $talent->title ?? 'Untitled' }}</h3>
                                        <p class="text-muted small mb-2">
                                            {{ \Illuminate\Support\Str::limit($talent->description ?? '', 120) }}
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center">
                                            @if(Route::has('talent.productInfo') && !empty($talent->id))
                                                <a class="btn btn-sm btn-outline-primary" href="{{ route('talent.productInfo', $talent->id) }}">
                                                    View
                                                </a>
                                            @endif
                                            @if(!empty($talent->price))
                                                <span class="fw-bold">${{ number_format((float)$talent->price, 2) }}</span>
                                            @endif
                                        </div>
                                    </article>
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-info mb-0">No talent items found.</div>
                                </div>
                            @endforelse
                        @else
                            <div class="col-12">
                                <div class="alert alert-info mb-0">
                                    Talent Mall is now Vite/Ziggy-ready (app-v2). Connect your query + pagination here.
                                </div>
                            </div>
                        @endisset
                    </div>
                </div>
            </section>

            {{-- Ads placeholder (kept safe; your app-v2.css already prevents collapse) --}}
            <div class="mt-4 adsense-wrapper">
                <div class="adsbygoogle" style="min-height: 90px;"></div>
            </div>

        </div>
    </div>
</main>
@endsection
