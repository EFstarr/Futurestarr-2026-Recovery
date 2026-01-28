@extends('layouts.talent')

@section('content')
@php
  // Brand tokens (keep minimal; ideally move to your global token file)
  // These are safe defaults that align with "dark-first + accent control".
@endphp

<section class="fs-auth">
  {{-- Background / Hero (AI-image-ready) --}}
  <div class="fs-auth__bg" aria-hidden="true">
    {{-- Prefer an AI-hero slot if you already have it; fallback to legacy header-bg --}}
    <img
      src="{{ $aiHeroUrl ?? asset('assets/images/header-bg.jpg') }}"
      alt=""
      loading="lazy"
      decoding="async"
      class="fs-auth__bgImage"
    />
    <div class="fs-auth__bgOverlay"></div>
  </div>

  <div class="fs-auth__wrap">
    <header class="fs-auth__header">
      {{-- AI brand/avatar slot (optional) --}}
      <div class="fs-auth__brand">
        <img
          src="{{ $aiAvatarUrl ?? asset('assets/images/logo-mark.png') }}"
          alt="FutureStarr"
          loading="lazy"
          decoding="async"
          class="fs-auth__brandMark"
          onerror="this.style.display='none'"
        />
        <div class="fs-auth__brandText">
          <div class="fs-auth__kicker">Account Security</div>
          <h1 class="fs-auth__title">Reset your FutureStarr password</h1>
          <p class="fs-auth__sub">
            Choose a strong password to keep your creator account and payouts secure.
          </p>
        </div>
      </div>
    </header>

    <main class="fs-auth__card" role="main" aria-labelledby="resetTitle">
      <div class="fs-auth__cardHeader">
        <h2 id="resetTitle" class="fs-auth__cardTitle">Reset Password</h2>

        {{-- Soft growth / conversion hint (non-pushy, supports mass signups + products) --}}
        <p class="fs-auth__cardHint">
          Tip: Use 12+ characters. This helps protect your storefront, digital products, and livestream earnings.
        </p>
      </div>

      <form method="POST" action="{{ route('password.update11') }}" class="fs-form" novalidate>
        @csrf

        {{-- Token --}}
        <input type="hidden" name="token" value="{{ Request::segment(2) }}">

        {{-- Password --}}
        <div class="fs-field">
          <label for="password" class="fs-label">New password</label>

          <div class="fs-inputGroup">
            <input
              id="password"
              type="password"
              class="fs-input @error('password') is-invalid @enderror"
              name="password"
              required
              autocomplete="new-password"
              placeholder="Create a strong password"
              aria-describedby="passwordHelp passwordError"
            />

            <button
              type="button"
              class="fs-iconBtn"
              data-toggle-password="#password"
              aria-label="Show password"
              aria-pressed="false"
              title="Show password"
            >
              {{-- Inline SVG (no FontAwesome dependency) --}}
              <svg class="fs-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
              </svg>
            </button>
          </div>

          <div id="passwordHelp" class="fs-help">
            Use letters, numbers, and symbols. Avoid personal info.
          </div>

          @error('password')
            <div id="passwordError" class="fs-error" role="alert">{{ $message }}</div>
          @else
            <div id="passwordError" class="fs-error" role="alert" hidden></div>
          @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="fs-field">
          <label for="password_confirmation" class="fs-label">Confirm password</label>

          <div class="fs-inputGroup">
            <input
              id="password_confirmation"
              type="password"
              class="fs-input"
              name="password_confirmation"
              required
              autocomplete="new-password"
              placeholder="Re-enter password"
              aria-describedby="confirmError"
            />

            <button
              type="button"
              class="fs-iconBtn"
              data-toggle-password="#password_confirmation"
              aria-label="Show confirm password"
              aria-pressed="false"
              title="Show password"
            >
              <svg class="fs-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
              </svg>
            </button>
          </div>

          <div id="confirmError" class="fs-error" role="alert" hidden></div>
        </div>

        {{-- Submit --}}
        <div class="fs-actions">
          <button type="submit" class="fs-btn fs-btn--primary" id="submitBtn">
            Update password
          </button>

          {{-- Optional: livestream/digital-product reassurance --}}
          <div class="fs-meta">
            <span class="fs-metaDot" aria-hidden="true"></span>
            Your creator tools, products, and livestream access remain protected.
          </div>
        </div>

        {{-- Optional: security notice / rate limiting hint --}}
        <div class="fs-footnote">
          If you didn’t request this reset, contact support from your dashboard after you log in.
        </div>
      </form>
    </main>
  </div>
</section>

{{-- Modern: no jQuery, no inline CSS, accessibility-first --}}
<script>
(() => {
  const qs = (sel, root=document) => root.querySelector(sel);

  // Toggle password visibility (works for both fields)
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;

    const input = qs(btn.getAttribute('data-toggle-password'));
    if (!input) return;

    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';

    btn.setAttribute('aria-pressed', String(isHidden));
    btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
    btn.title = isHidden ? 'Hide password' : 'Show password';
  });

  // Minimal, user-friendly validation (server validation remains source of truth)
  const password = qs('#password');
  const confirm = qs('#password_confirmation');
  const passwordError = qs('#passwordError');
  const confirmError = qs('#confirmError');

  const allowed = /^[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]*$/;

  function setError(el, msg) {
    if (!el) return;
    if (!msg) {
      el.hidden = true;
      el.textContent = '';
      return;
    }
    el.hidden = false;
    el.textContent = msg;
  }

  function validatePasswordField() {
    if (!password) return true;

    const val = password.value || '';
    if (!val.trim()) {
      setError(passwordError, 'Password is required.');
      return false;
    }
    if (!allowed.test(val)) {
      setError(passwordError, 'Use only letters, numbers, and common symbols.');
      return false;
    }
    // 2026 baseline: encourage stronger passwords without blocking legacy users
    if (val.length < 10) {
      setError(passwordError, 'Use at least 10 characters for better security.');
      return false;
    }
    setError(passwordError, '');
    return true;
  }

  function validateConfirmField() {
    if (!confirm) return true;

    const val = confirm.value || '';
    if (!val.trim()) {
      setError(confirmError, 'Confirm password is required.');
      return false;
    }
    if (!allowed.test(val)) {
      setError(confirmError, 'Use only letters, numbers, and common symbols.');
      return false;
    }
    if (password && val !== password.value) {
      setError(confirmError, 'Passwords do not match.');
      return false;
    }
    setError(confirmError, '');
    return true;
  }

  password?.addEventListener('input', () => {
    // Strip literal "undefined" if legacy scripts previously injected it
    if (password.value.includes('undefined')) password.value = password.value.replaceAll('undefined', '');
    validatePasswordField();
    validateConfirmField();
  });

  confirm?.addEventListener('input', () => {
    if (confirm.value.includes('undefined')) confirm.value = confirm.value.replaceAll('undefined', '');
    validateConfirmField();
  });

  // Prevent submit if clearly invalid (still allow server-side errors)
  const form = qs('.fs-form');
  form?.addEventListener('submit', (e) => {
    const ok = validatePasswordField() & validateConfirmField();
    if (!ok) e.preventDefault();
  });
})();
</script>

@endsection

@push('styles')
<style>
/* =========================
   FutureStarr Auth Tokens
   Ideally move to a global token file.
   Dark-first + accent control.
========================= */
:root{
  --fs-bg: #070A12;
  --fs-surface: rgba(12,16,28,.78);
  --fs-surface2: rgba(18,24,42,.65);
  --fs-border: rgba(255,255,255,.10);
  --fs-text: rgba(255,255,255,.92);
  --fs-muted: rgba(255,255,255,.68);
  --fs-dim: rgba(255,255,255,.52);
  --fs-accent: #ff2d55; /* brand accent; make this dynamic later */
  --fs-accent2: rgba(255,45,85,.16);
  --fs-danger: #ff4d4f;
  --fs-radius: 18px;
  --fs-shadow: 0 20px 60px rgba(0,0,0,.45);
  --fs-maxw: 960px;
  --fs-font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji","Segoe UI Emoji";
}

.fs-auth{
  position: relative;
  min-height: 100vh;
  display: grid;
  place-items: center;
  padding: 32px 16px;
  color: var(--fs-text);
  font-family: var(--fs-font);
  background: radial-gradient(1200px 800px at 20% 0%, rgba(255,45,85,.18), transparent 60%),
              radial-gradient(1000px 700px at 90% 20%, rgba(0,153,255,.14), transparent 55%),
              var(--fs-bg);
}

.fs-auth__bg{
  position: absolute;
  inset: 0;
  overflow: hidden;
  pointer-events: none;
}
.fs-auth__bgImage{
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: saturate(1.05) contrast(1.05);
  opacity: .22;
  transform: scale(1.04);
}
.fs-auth__bgOverlay{
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(7,10,18,.35), rgba(7,10,18,.92) 70%, rgba(7,10,18,1));
}

.fs-auth__wrap{
  position: relative;
  width: 100%;
  max-width: var(--fs-maxw);
  display: grid;
  gap: 18px;
}

.fs-auth__header{
  padding: 6px 4px;
}

.fs-auth__brand{
  display: flex;
  gap: 14px;
  align-items: flex-start;
}

.fs-auth__brandMark{
  width: 44px;
  height: 44px;
  border-radius: 14px;
  background: rgba(255,255,255,.06);
  border: 1px solid var(--fs-border);
  box-shadow: 0 10px 25px rgba(0,0,0,.25);
}

.fs-auth__kicker{
  font-size: 12px;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--fs-muted);
}

.fs-auth__title{
  margin: 2px 0 6px;
  font-size: clamp(24px, 3.2vw, 34px);
  line-height: 1.15;
}
.fs-auth__sub{
  margin: 0;
  color: var(--fs-muted);
  max-width: 62ch;
}

.fs-auth__card{
  border-radius: var(--fs-radius);
  border: 1px solid var(--fs-border);
  background: linear-gradient(180deg, var(--fs-surface), rgba(10,14,26,.72));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
}

.fs-auth__cardHeader{
  padding: 20px 20px 0;
}
.fs-auth__cardTitle{
  margin: 0;
  font-size: 18px;
  letter-spacing: .01em;
}
.fs-auth__cardHint{
  margin: 10px 0 0;
  color: var(--fs-muted);
  font-size: 14px;
}

.fs-form{
  padding: 18px 20px 20px;
  display: grid;
  gap: 14px;
}

.fs-field{
  display: grid;
  gap: 8px;
}

.fs-label{
  font-size: 13px;
  color: var(--fs-muted);
}

.fs-inputGroup{
  position: relative;
  display: grid;
}

.fs-input{
  width: 100%;
  padding: 12px 44px 12px 12px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.12);
  background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
  color: var(--fs-text);
  outline: none;
}

.fs-input:focus{
  border-color: rgba(255,45,85,.55);
  box-shadow: 0 0 0 4px var(--fs-accent2);
}

.fs-iconBtn{
  position: absolute;
  top: 50%;
  right: 10px;
  transform: translateY(-50%);
  width: 34px;
  height: 34px;
  border-radius: 12px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(0,0,0,.18);
  color: var(--fs-muted);
  display: grid;
  place-items: center;
  cursor: pointer;
}
.fs-iconBtn:hover{
  color: var(--fs-text);
  border-color: rgba(255,255,255,.16);
}

.fs-icon{
  width: 18px;
  height: 18px;
}

.fs-help{
  font-size: 12px;
  color: var(--fs-dim);
}

.fs-error{
  font-size: 12px;
  color: var(--fs-danger);
}

.fs-actions{
  display: grid;
  gap: 10px;
  margin-top: 4px;
}

.fs-btn{
  appearance: none;
  border: 0;
  border-radius: 14px;
  padding: 12px 14px;
  cursor: pointer;
  font-weight: 600;
}

.fs-btn--primary{
  background: linear-gradient(180deg, rgba(255,45,85,1), rgba(255,45,85,.84));
  color: white;
  box-shadow: 0 14px 30px rgba(255,45,85,.20);
}

.fs-btn--primary:hover{
  filter: brightness(1.05);
}

.fs-meta{
  display: flex;
  align-items: center;
  gap: 10px;
  color: var(--fs-muted);
  font-size: 13px;
}
.fs-metaDot{
  width: 8px;
  height: 8px;
  border-radius: 999px;
  background: rgba(0,255,153,.9);
  box-shadow: 0 0 0 6px rgba(0,255,153,.12);
}

.fs-footnote{
  margin-top: 6px;
  padding-top: 14px;
  border-top: 1px solid rgba(255,255,255,.08);
  color: var(--fs-dim);
  font-size: 12px;
}

/* Small screens */
@media (max-width: 520px){
  .fs-auth__brand{
    align-items: center;
  }
  .fs-auth__cardHeader,
  .fs-form{
    padding-left: 14px;
    padding-right: 14px;
  }
}
</style>
@endpush
