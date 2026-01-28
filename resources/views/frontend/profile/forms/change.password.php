{{-- 2026 Modernized: Buyer Profile / Change Password (Shell + Growth/Live/AI-ready layout) --}}
<div class="fs-shell col-sm-8 col-md-8 buyer-products buyer-profile">
  <section class="fs-panel" aria-labelledby="changePasswordTitle">
    {{-- Header: modern hierarchy + AI image slot + livestream/product context --}}
    <header class="fs-panel__header">
      <div class="fs-panel__titleWrap">
        <div class="fs-badge">Security</div>
        <h2 id="changePasswordTitle" class="fs-title">Change Password</h2>
        <p class="fs-subtitle">
          Protect your buyer profile, digital product library, and livestream purchases.
        </p>

        {{-- Optional: social proof / scale hint for mass signup confidence --}}
        <div class="fs-microRow" aria-hidden="true">
          <span class="fs-dot"></span>
          <span class="fs-microText">Secure account settings • Fast checkout • Creator economy ready</span>
        </div>
      </div>

      {{-- AI-image-ready slot: buyer avatar or AI “security hero” --}}
      <div class="fs-panel__media" aria-hidden="true">
        <img
          src="{{ $aiAvatarUrl ?? (auth()->user()->avatar_url ?? asset('assets/images/avatar-placeholder.png')) }}"
          alt=""
          loading="lazy"
          decoding="async"
          class="fs-avatar"
          onerror="this.style.display='none'"
        />
      </div>
    </header>

    {{-- Body: empty-state ready (your form can be injected here) --}}
    <div class="fs-panel__body">
      <div class="row">
        {{-- Drop your form component/partial here --}}
        {{-- @include('buyer.settings.partials.change-password-form') --}}

        {{-- 2026 empty state (when form not rendered yet) --}}
        <div class="fs-empty">
          <div class="fs-empty__icon" aria-hidden="true">
            <svg class="fs-icon" viewBox="0 0 24 24" fill="none">
              <path d="M7 11V8a5 5 0 0 1 10 0v3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <path d="M7 11h10a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-6a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="2"/>
              <path d="M12 15v3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
          </div>

          <div class="fs-empty__content">
            <h3 class="fs-empty__title">Password controls go here</h3>
            <p class="fs-empty__text">
              Add the change-password form in this panel. This layout is optimized for mobile,
              creator commerce flows, and AI-ready personalization.
            </p>

            {{-- Optional: link CTA placeholders (safe defaults) --}}
            <div class="fs-empty__actions">
              <a href="{{ route('buyer.profile') ?? '#' }}" class="fs-btn fs-btn--ghost">
                Back to profile
              </a>

              <a href="{{ route('live.index') ?? '#' }}" class="fs-btn fs-btn--primary">
                Browse Live
              </a>
            </div>

            {{-- Live commerce hint (non-blocking) --}}
            <div class="fs-footnote">
              Pro tip: securing your account helps protect your digital downloads, saved creators, and livestream checkout.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

@push('styles')
<style>
/* If you already have global tokens, remove duplicates and map these classes to your design system */
:root{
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

.fs-shell{ width:100%; }

.fs-panel{
  border-radius: var(--fs-radius);
  border: 1px solid var(--fs-border);
  background: linear-gradient(180deg, rgba(12,16,28,.92), rgba(10,14,26,.82));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
  font-family: var(--fs-font);
  color: var(--fs-text);
}

.fs-panel__header{
  padding: 18px 18px 0;
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap: 14px;
}

.fs-panel__titleWrap{ min-width:0; }

.fs-badge{
  display:inline-flex;
  font-size: 12px;
  letter-spacing: .10em;
  text-transform: uppercase;
  color: var(--fs-muted);
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.04);
  padding: 6px 10px;
  border-radius: 999px;
}

.fs-title{
  margin: 10px 0 6px;
  font-size: 18px;
}

.fs-subtitle{
  margin: 0;
  color: var(--fs-muted);
  font-size: 13px;
  max-width: 70ch;
}

.fs-microRow{
  margin-top: 10px;
  display:flex;
  align-items:center;
  gap: 10px;
}

.fs-dot{
  width: 8px;
  height: 8px;
  border-radius: 999px;
  background: rgba(0,255,153,.9);
  box-shadow: 0 0 0 6px rgba(0,255,153,.12);
}

.fs-microText{
  font-size: 12px;
  color: var(--fs-dim);
}

.fs-panel__media{ display:flex; align-items:center; }
.fs-avatar{
  width: 42px;
  height: 42px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.06);
}

.fs-panel__body{ padding: 14px 18px 18px; }

.fs-empty{
  display:flex;
  gap: 14px;
  padding: 16px;
  border-radius: 16px;
  border: 1px dashed rgba(255,255,255,.14);
  background: rgba(255,255,255,.03);
}

.fs-empty__icon{
  width: 42px;
  height: 42px;
  border-radius: 14px;
  display:grid;
  place-items:center;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(0,0,0,.18);
  color: var(--fs-muted);
  flex: 0 0 auto;
}

.fs-icon{ width: 20px; height: 20px; }

.fs-empty__content{ min-width:0; }
.fs-empty__title{ margin: 0 0 6px; font-size: 16px; }
.fs-empty__text{ margin: 0; color: var(--fs-muted); font-size: 13px; max-width: 78ch; }

.fs-empty__actions{
  margin-top: 12px;
  display:flex;
  gap: 10px;
  flex-wrap: wrap;
}

.fs-btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  padding: 10px 12px;
  border-radius: 14px;
  text-decoration:none;
  font-weight: 700;
  border: 1px solid rgba(255,255,255,.10);
}

.fs-btn--primary{
  background: linear-gradient(180deg, rgba(255,45,85,1), rgba(255,45,85,.84));
  color:#fff;
  border-color: rgba(255,45,85,.25);
  box-shadow: 0 12px 26px rgba(255,45,85,.18);
}

.fs-btn--ghost{
  background: rgba(255,255,255,.04);
  color: var(--fs-text);
}

.fs-footnote{
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px solid rgba(255,255,255,.08);
  color: var(--fs-dim);
  font-size: 12px;
}

/* Mobile */
@media (max-width: 520px){
  .fs-panel__header, .fs-panel__body{ padding-left: 14px; padding-right: 14px; }
  .fs-empty{ padding: 14px; }
}
</style>
@endpush
