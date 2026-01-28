```blade
@extends('layouts.talent')

@section('content')
{{-- 2026 Modern Buyer Settings Shell: AI-ready banner, scale-safe layout, live commerce affordances --}}
<section class="fs-page">
  {{-- AI-hero-ready banner (fallback to legacy buyer banner) --}}
  <header class="fs-hero" aria-label="Buyer settings">
    <img
      class="fs-hero__img"
      src="{{ $aiHeroUrl ?? asset('assets/images/buyer/buyer-banner.jpg') }}"
      alt=""
      loading="eager"
      decoding="async"
    />
    <div class="fs-hero__overlay" aria-hidden="true"></div>

    <div class="fs-hero__content">
      <div class="fs-hero__kicker">Buyer Account</div>
      <h1 class="fs-hero__title">Account Settings</h1>
      <p class="fs-hero__sub">
        Manage profile, security, and preferences for fast checkout, digital products, and livestream commerce.
      </p>

      {{-- Lightweight “live” entry point for conversion loops (non-blocking) --}}
      <div class="fs-hero__actions">
        <a href="{{ route('live.index') ?? '#' }}" class="fs-btn fs-btn--primary">Browse Live</a>
        <a href="{{ route('buyer.orders') ?? '#' }}" class="fs-btn fs-btn--ghost">My Purchases</a>
      </div>
    </div>
  </header>

  <div class="container fs-container">
    <div class="fs-layout">
      {{-- Sidebar (sticky on desktop, collapses cleanly on mobile) --}}
      <aside class="fs-aside" aria-label="Buyer navigation">
        <div class="fs-aside__card">
          {{-- Optional: AI avatar slot --}}
          <div class="fs-aside__user" aria-hidden="true">
            <img
              src="{{ $aiAvatarUrl ?? (auth()->user()->avatar_url ?? asset('assets/images/avatar-placeholder.png')) }}"
              alt=""
              loading="lazy"
              decoding="async"
              class="fs-avatar"
              onerror="this.style.display='none'"
            />
            <div class="fs-aside__userText">
              <div class="fs-aside__name">{{ auth()->user()->display_name ?? 'Buyer' }}</div>
              <div class="fs-aside__meta">Settings • Security • Purchases</div>
            </div>
          </div>

          <div class="sidebar fs-sidebar">
            @include('frontend.sidebar.buyer')
          </div>
        </div>
      </aside>

      {{-- Main content --}}
      <main class="fs-main" id="settingsMain" tabindex="-1">
        {{-- Optional: page-level live status rail (future sockets hook) --}}
        <div class="fs-rail" aria-hidden="true">
          <span class="fs-liveDot"></span>
          <span class="fs-railText">Live commerce ready • Real-time updates via sockets (Phase 2)</span>
        </div>

        {{-- Change Password Form (your existing include; should be upgraded separately) --}}
        <div class="fs-contentCard">
          @include('frontend.profile.forms.change-password')
        </div>
      </main>
    </div>
  </div>
</section>

@push('styles')
<style>
/* If you already have global tokens, map these classes instead of duplicating. */
:root{
  --fs-bg: #070A12;
  --fs-surface: rgba(12,16,28,.78);
  --fs-surface2: rgba(18,24,42,.60);
  --fs-border: rgba(255,255,255,.10);
  --fs-text: rgba(255,255,255,.92);
  --fs-muted: rgba(255,255,255,.68);
  --fs-dim: rgba(255,255,255,.52);
  --fs-accent: #ff2d55;
  --fs-accent2: rgba(255,45,85,.16);
  --fs-radius: 18px;
  --fs-shadow: 0 18px 50px rgba(0,0,0,.22);
  --fs-font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
}

.fs-page{
  background: radial-gradient(1200px 800px at 20% 0%, rgba(255,45,85,.14), transparent 60%),
              radial-gradient(900px 650px at 90% 10%, rgba(0,153,255,.10), transparent 55%),
              var(--fs-bg);
  color: var(--fs-text);
  font-family: var(--fs-font);
  min-height: 100vh;
}

.fs-hero{
  position: relative;
  height: clamp(220px, 28vw, 320px);
  overflow: hidden;
}

.fs-hero__img{
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: .9;
  transform: scale(1.02);
}

.fs-hero__overlay{
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(7,10,18,.15), rgba(7,10,18,.88) 65%, rgba(7,10,18,1));
}

.fs-hero__content{
  position: absolute;
  inset: 0;
  display: grid;
  align-content: end;
  gap: 10px;
  padding: 18px 16px;
  max-width: 1100px;
  margin: 0 auto;
}

.fs-hero__kicker{
  font-size: 12px;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--fs-muted);
}

.fs-hero__title{
  margin: 0;
  font-size: clamp(22px, 3.3vw, 34px);
  line-height: 1.12;
}

.fs-hero__sub{
  margin: 0;
  color: var(--fs-muted);
  max-width: 72ch;
}

.fs-hero__actions{
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  padding: 8px 0 2px;
}

.fs-container{ padding-top: 18px; padding-bottom: 30px; }

.fs-layout{
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 16px;
  align-items: start;
}

.fs-aside__card{
  border-radius: var(--fs-radius);
  border: 1px solid var(--fs-border);
  background: linear-gradient(180deg, rgba(12,16,28,.92), rgba(10,14,26,.82));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
}

.fs-aside__user{
  display: flex;
  gap: 12px;
  align-items: center;
  padding: 14px;
  border-bottom: 1px solid rgba(255,255,255,.08);
}

.fs-avatar{
  width: 44px;
  height: 44px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.06);
}

.fs-aside__name{
  font-weight: 800;
  font-size: 13px;
  line-height: 1.1;
}

.fs-aside__meta{
  margin-top: 2px;
  font-size: 12px;
  color: var(--fs-dim);
}

.fs-sidebar{ padding: 10px; }

.fs-main{
  min-width: 0;
}

.fs-rail{
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 12px;
  padding: 10px 12px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.03);
  color: var(--fs-muted);
  font-size: 13px;
}

.fs-liveDot{
  width: 8px;
  height: 8px;
  border-radius: 999px;
  background: rgba(0,255,153,.92);
  box-shadow: 0 0 0 6px rgba(0,255,153,.12);
}

.fs-contentCard{
  border-radius: var(--fs-radius);
  border: 1px solid rgba(255,255,255,.10);
  background: linear-gradient(180deg, rgba(12,16,28,.92), rgba(10,14,26,.82));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
  padding: 12px;
}

/* Buttons */
.fs-btn{
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 10px 12px;
  border-radius: 14px;
  text-decoration: none;
  font-weight: 800;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.04);
  color: var(--fs-text);
}

.fs-btn--primary{
  background: linear-gradient(180deg, rgba(255,45,85,1), rgba(255,45,85,.84));
  border-color: rgba(255,45,85,.25);
  box-shadow: 0 12px 26px rgba(255,45,85,.16);
  color: #fff;
}

.fs-btn--ghost:hover{ border-color: rgba(255,255,255,.18); }
.fs-btn--primary:hover{ filter: brightness(1.05); }

/* Responsive */
@media (max-width: 992px){
  .fs-layout{ grid-template-columns: 1fr; }
  .fs-aside{ position: relative; }
}

@media (max-width: 520px){
  .fs-contentCard{ padding: 10px; }
  .fs-hero__content{ padding-left: 14px; padding-right: 14px; }
}
</style>
@endpush
@endsection
```
