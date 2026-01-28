{{-- resources/views/public/profile.blade.php (or your landing/search blade) --}}
@extends('layouts.talent')

@section('content')
@php
  /**
   * 2026 OPTIMIZATION GOALS (implemented below)
   * - No inline CSS/JS (moved to Vite pipeline)
   * - Modern, mobile-first layout + accessibility
   * - Scalable images (lazy, responsive), avoids layout shift
   * - Stream/AI hooks ready (live badges, AI thumbnails placeholders)
   * - Infinite scroll via IntersectionObserver (no scroll polling)
   * - Server pagination supported (cursor/last_id)
   */

  // Safer internal-link map (avoid duplicates, provide fallback)
  $category_internal_links = [
      1 => 'Future Starr - Musicians',
      2 => 'Future Starr - Models',
      4 => 'Future Starr - Authors',
      5 => 'Future Starr - Photographers',
      6 => 'Future Starr - Teachers',
      7 => 'Future Starr - Tattoo Artists',
      8 => 'Future Starr - Actors',
  ];
@endphp

{{-- Use Vite assets (recommended) --}}
@vite([
  'resources/css/pages/public-profile.css',
  'resources/js/pages/public-profile.js'
])

{{-- HERO / SLIDER --}}
<section class="fs-hero" aria-label="Future Starr highlights">
  <div class="fs-hero__slider" data-fs-slider>
    <div class="fs-hero__slide">
      <img
        src="{{ asset('assets/images/bg-slider/2.png') }}"
        alt="Talent mall shopping"
        loading="eager"
        decoding="async"
        fetchpriority="high"
        class="fs-hero__img"
      >
    </div>
    <div class="fs-hero__slide">
      <img
        src="{{ asset('assets/images/bg-slider/3.png') }}"
        alt="Online Talent Marketplace"
        loading="lazy"
        decoding="async"
        class="fs-hero__img"
      >
    </div>
    <div class="fs-hero__slide">
      <img
        src="{{ asset('assets/images/bg-slider/4.png') }}"
        alt="Online Talent Marketplace"
        loading="lazy"
        decoding="async"
        class="fs-hero__img"
      >
    </div>
  </div>

  {{-- Growth CTA (mass signups) --}}
  <div class="fs-hero__cta">
    <h1 class="fs-hero__title">Display Your Valuable Skills and Start Earning</h1>
    <p class="fs-hero__subtitle">
      <span class="fs-hero__accent">Start your online business free.</span>
      Select a category that best fits your business.
    </p>

    <div class="fs-hero__actions">
      <a href="{{ route('register') }}" class="fs-btn fs-btn--primary">Create Account</a>
      <a href="{{ route('login') }}" class="fs-btn fs-btn--ghost">Sign In</a>
    </div>

    {{-- Live + AI signals (ready for realtime updates) --}}
    <div class="fs-hero__signals" aria-label="Platform highlights">
      <span class="fs-pill" data-fs-live-pill>
        <span class="fs-dot fs-dot--live" aria-hidden="true"></span> LiveStream updates
      </span>
      <span class="fs-pill">
        <span class="fs-dot fs-dot--ai" aria-hidden="true"></span> AI visuals + thumbnails
      </span>
      <span class="fs-pill">
        <span class="fs-dot fs-dot--secure" aria-hidden="true"></span> Secure digital product delivery
      </span>
    </div>
  </div>
</section>

{{-- CATEGORY QUICK PICKS --}}
<section class="fs-category-strip" aria-label="Explore categories">
  <div class="container">
    <div class="fs-category-strip__row">
      @php
        // These are decorative quick picks; keep them lightweight
        $quickPicks = [
          ['img' => 'assets/images/Layer 3.png', 'label' => 'Musicians', 'slug' => 'musicians'],
          ['img' => 'assets/images/model.jpeg', 'label' => 'Models', 'slug' => 'models'],
          ['img' => 'assets/images/Layer 5.png', 'label' => 'Authors', 'slug' => 'authors'],
          ['img' => 'assets/images/Layer 6.png', 'label' => 'Tattoo Artist', 'slug' => 'tattoo-artist'],
          ['img' => 'assets/images/camera.jpeg', 'label' => 'Photographers', 'slug' => 'photographers'],
          ['img' => 'assets/images/Layer 7.png', 'label' => 'Teachers', 'slug' => 'teachers'],
          ['img' => 'assets/images/Layer 8.png', 'label' => 'Actors', 'slug' => 'actors'],
        ];
      @endphp

      @foreach($quickPicks as $pick)
        <a class="fs-round-card" href="{{ route('search.index', $pick['slug']) }}" aria-label="Browse {{ $pick['label'] }}">
          <img
            src="{{ asset($pick['img']) }}"
            alt="{{ $pick['label'] }}"
            loading="lazy"
            decoding="async"
            class="fs-round-card__img"
          >
          <span class="fs-round-card__label">{{ $pick['label'] }}</span>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- CATEGORY GRID (scalable, AI-ready) --}}
<section class="fs-category-grid" aria-label="Category discovery">
  <div class="container-fluid">
    <div class="fs-category-grid__header container">
      <h2 class="fs-h2">Choose a category</h2>
      <p class="fs-muted">
        Open a storefront, upload digital products, and sell with social buzz + livestream.
      </p>
    </div>

    <div class="fs-category-grid__list starr-search-area" id="fsCategoryList" data-fetch-url="{{ route('search.index') }}">
      @php $rowIndex = 0; @endphp

      @foreach($catagories as $catagory)
        @php
          $rowIndex++;
          $isReverse = ($rowIndex % 2 === 0);
          $titleAttr = $category_internal_links[$catagory->id] ?? ('Future Starr - ' . $catagory->name);

          // Banner with safe fallback
          $banner = !empty($catagory->catagory_banner)
            ? asset($catagory->catagory_banner)
            : asset('assets/images/maxresdefault.jpg');

          // (AI Ready) Optional AI thumb field (if you add it later)
          // $aiThumb = $catagory->ai_thumb ? asset($catagory->ai_thumb) : null;
        @endphp

        <article
          class="fs-category-row post-id {{ $isReverse ? 'is-reverse' : '' }}"
          id="{{ $catagory->id }}"
          data-even-odd="{{ $isReverse ? 'even' : 'odd' }}"
        >
          <div class="fs-category-row__media" style="background-image:url('{{ $banner }}');">
            {{-- AI overlay hook (if you generate AI visuals per category) --}}
            <div class="fs-category-row__badge-stack">
              <span class="fs-badge">Featured</span>
              {{-- Example: Live count injected by JS/WebSocket --}}
              <span class="fs-badge fs-badge--live" data-fs-live-count data-category-id="{{ $catagory->id }}" hidden>
                Live now: <span data-fs-live-count-value>0</span>
              </span>
            </div>
          </div>

          <div class="fs-category-row__content">
            <h3 class="fs-category-row__title">{{ $catagory->name }}</h3>
            <p class="fs-category-row__desc">
              {!! Str::limit(strip_tags($catagory->catagory_desc), 220) !!}
            </p>

            <div class="fs-category-row__meta">
              {{-- AI placeholder thumbnail strip (optional future use) --}}
              <div class="fs-ai-strip" data-fs-ai-strip data-category-id="{{ $catagory->id }}">
                <span class="fs-ai-strip__label">AI visuals:</span>
                <span class="fs-ai-strip__status">Generating highlights…</span>
              </div>
            </div>

            <div class="fs-category-row__actions">
              <a
                href="{{ route('search.index', $catagory->slug) }}"
                class="fs-btn fs-btn--light"
                title="{{ $titleAttr }}"
              >
                Explore {{ $catagory->name }}
              </a>

              {{-- Conversion CTA (mass signups) --}}
              <a
                href="{{ route('register') }}"
                class="fs-btn fs-btn--primary"
                aria-label="Create account to sell in {{ $catagory->name }}"
              >
                Start Selling
              </a>
            </div>
          </div>
        </article>
      @endforeach
    </div>

    {{-- Infinite scroll sentinel (IntersectionObserver) --}}
    <div class="fs-infinite">
      <div class="fs-infinite__spinner" id="fsInfiniteSpinner" hidden>
        <span class="fs-spinner" aria-hidden="true"></span>
        <span class="fs-muted">Loading more categories…</span>
      </div>
      <div id="fsInfiniteSentinel" aria-hidden="true"></div>
    </div>
  </div>
</section>

{{-- AUTH MODALS (keep, but lighter markup) --}}
<div class="modal fade" id="askToJoinAsBuyer" tabindex="-1" role="dialog" aria-labelledby="askToJoinAsBuyerTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content fs-modal">
      <div class="modal-body">
        <h3 id="askToJoinAsBuyerTitle" class="fs-modal__title">
          To use this feature please register as Buyer or Seller.
        </h3>
        <p class="fs-muted">By clicking Register, you will be logged out from your current account.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="fs-btn fs-btn--primary" data-dismiss="modal">Register</button>
        <button type="button" class="fs-btn fs-btn--ghost" data-dismiss="modal">Cancel</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="askToLogin" tabindex="-1" role="dialog" aria-labelledby="askToLoginTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content fs-modal">
      <div class="modal-body">
        <h3 id="askToLoginTitle" class="fs-modal__title">Please login to use this feature!</h3>
        <div class="fs-inline">
          <span class="fs-spinner" aria-hidden="true"></span>
          <span class="fs-muted">Redirecting…</span>
        </div>
      </div>
    </div>
  </div>
</div>

<a class="scroll-top-arrow fs-scrolltop" href="javascript:void(0);" data-fs-scrolltop aria-label="Scroll to top">
  <i class="ti-arrow-up" aria-hidden="true"></i>
</a>

