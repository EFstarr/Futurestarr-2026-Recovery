@extends('layouts.talent')

@section('content')
{{-- 2026 Modern Buyer Profile Shell: AI-ready hero, scale-safe 3-column layout, live commerce + messaging rail --}}
<section class="fs-page">
  {{-- AI-hero-ready banner (fallback to legacy buyer banner) --}}
  <header class="fs-hero" aria-label="Buyer profile">
    <img
      class="fs-hero__img"
      src="{{ $aiHeroUrl ?? asset('assets/images/buyer/buyer-banner.jpg') }}"
      alt=""
      loading="eager"
      decoding="async"
    />
    <div class="fs-hero__overlay" aria-hidden="true"></div>

    <div class="fs-hero__content">
      <div class="fs-hero__kicker">Buyer Profile</div>
      <h1 class="fs-hero__title">Manage your account</h1>
      <p class="fs-hero__sub">
        Update your profile, keep messages organized, and stay ready for live drops and digital product releases.
      </p>

      {{-- Conversion-safe actions (supports mass signups + live commerce loops) --}}
      <div class="fs-hero__actions">
        <a href="{{ route('live.index') ?? '#' }}" class="fs-btn fs-btn--primary">Browse Live</a>
        <a href="{{ route('buyer.orders') ?? '#' }}" class="fs-btn fs-btn--ghost">My Purchases</a>
        <a href="{{ route('buyer.messages') ?? '#' }}" class="fs-btn fs-btn--ghost">Messages</a>
      </div>
    </div>
  </header>

  <div class="container fs-container">
    <div class="fs-layout fs-layout--3col">
      {{-- LEFT: Buyer sidebar --}}
      <aside class="fs-aside" aria-label="Buyer navigation">
        <div class="fs-card fs-card--sticky">
          {{-- Optional AI avatar slot --}}
          <div class="fs-card__top" aria-hidden="true">
            <img
              src="{{ $aiAvatarUrl ?? (auth()->user()->avatar_url ?? asset('assets/images/avatar-placeholder.png')) }}"
              alt=""
              loading="lazy"
              decoding="async"
              class="fs-avatar"
              onerror="this.style.display='none'"
            />
            <div class="fs-userMeta">
              <div class="fs-userMeta__name">{{ auth()->user()->display_name ?? 'Buyer' }}</div>
              <div class="fs-userMeta__sub">Profile • Checkout • Messages</div>
            </div>
          </div>

          <div class="sidebar fs-sidebar">
            @include('frontend.sidebar.buyer')
          </div>
        </div>
      </aside>

      {{-- CENTER: Profile form --}}
      <main class="fs-main" id="profileMain" tabindex="-1">
        {{-- Live readiness rail (future sockets hook) --}}
        <div class="fs-rail" aria-hidden="true">
          <span class="fs-liveDot"></span>
          <span class="fs-railText">Live commerce ready • Real-time updates via sockets (Phase 2)</span>
        </div>

        <div class="fs-card fs-card--content">
          @include('frontend.profile.forms.profile')
        </div>
      </main>

      {{-- RIGHT: Messages sidebar (optimize later with virtualization + sockets) --}}
      <aside class="fs-right" aria-label="Buyer messages">
        <div class="fs-card fs-card--sticky">
          <div class="fs-card__head">
            <div class="fs-card__title">Messages</div>
            <div class="fs-card__hint">Fast replies help secure deals and live purchases.</div>
          </div>

          <div class="message-side-bar fs-messageBar">
            @include('frontend.message.buyer')
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>

@push('styles')
<style>
/* Map to your global design tokens when ready (this is a self-contained drop-in). */
:root{
  --fs-bg: #070A12;
  --fs-surface: rgba(12,16,28,.78);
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

/* Hero */
.fs-hero{
  position: relative;
  height: clamp(220px, 28vw, 320px);
  overflow: hidden;
}

.fs-hero__img{
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: .92;
  transform: scale(1.02);
}

.fs-hero__overlay{
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(7,10,18,.12), rgba(7,10,18,.88) 65%, rgba(7,10,18,1));
}

.fs-hero__content{
  position: absolute;
  inset: 0;
  display: grid;
  align-content: end;
  gap: 10px;
  padding: 18px 16px;
  max-width: 1200px;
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
  max-width: 78ch;
}

.fs-hero__actions{
  display:flex;
  gap: 10px;
  flex-wrap: wrap;
  padding: 8px 0 2px;
}

/* Layout */
.fs-container{ padding-top: 18px; padding-bottom: 30px; }

.fs-layout{
  display:grid;
  gap: 16px;
  align-items:start;
}

.fs-layout--3col{
  grid-template-columns: 260px 1fr 320px;
}

.fs-main{ min-width: 0; }
.fs-aside, .fs-right{ min-width: 0; }

/* Cards */
.fs-card{
  border-radius: var(--fs-radius);
  border: 1px solid var(--fs-border);
  background: linear-gradient(180deg, rgba(12,16,28,.92), rgba(10,14,26,.82));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
}

.fs-card--sticky{
  position: sticky;
  top: 14px;
}

.fs-card--content{
  padding: 12px;
}

.fs-card__top{
  display:flex;
  align-items:center;
  gap: 12px;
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

.fs-userMeta__name{
  font-weight: 900;
  font-size: 13px;
  line-height: 1.1;
}
.fs-userMeta__sub{
  margin-top: 2px;
  font-size: 12px;
  color: var(--fs-dim);
}

.fs-sidebar{ padding: 10px; }

.fs-card__head{
  padding: 12px 14px;
  border-bottom: 1px solid rgba(255,255,255,.08);
}

.fs-card__title{
  font-weight: 900;
  font-size: 13px;
}

.fs-card__hint{
  margin-top: 4px;
  font-size: 12px;
  color: var(--fs-dim);
}

/* Rail */
.fs-rail{
  display:flex;
  align-items:center;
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

/* Buttons */
.fs-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  padding: 10px 12px;
  border-radius: 14px;
  text-decoration:none;
  font-weight: 800;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.04);
  color: var(--fs-text);
}

.fs-btn--primary{
  background: linear-gradient(180deg, rgba(255,45,85,1), rgba(255,45,85,.84));
  border-color: rgba(255,45,85,.25);
  box-shadow: 0 12px 26px rgba(255,45,85,.16);
  color:#fff;
}

.fs-btn--ghost:hover{ border-color: rgba(255,255,255,.18); }
.fs-btn--primary:hover{ filter: brightness(1.05); }

/* Messages container (keeps legacy include stable) */
.fs-messageBar{ padding: 10px; }

/* Responsive */
@media (max-width: 1200px){
  .fs-layout--3col{ grid-template-columns: 240px 1fr 300px; }
}

@media (max-width: 992px){
  .fs-layout--3col{ grid-template-columns: 1fr; }
  .fs-card--sticky{ position: relative; top: auto; }
  .fs-card--content{ padding: 10px; }
}

@media (max-width: 520px){
  .fs-hero__content{ padding-left: 14px; padding-right: 14px; }
}
</style>
@endpush
@endsection
