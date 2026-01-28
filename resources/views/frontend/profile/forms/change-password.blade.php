{{-- 2026 Modernized Change Password (Buyer Profile) --}}
<div class="fs-shell buyer-products buyer-profile">
  <div class="fs-panel">
    <div class="fs-panel__header">
      <div class="fs-panel__titleWrap">
        <div class="fs-badge">Security</div>
        <h2 class="fs-title">Change Password</h2>
        <p class="fs-subtitle">
          Keep your buyer account secure for purchases, saved creators, and digital product access.
        </p>
      </div>

      {{-- AI-image-ready slot (optional): buyer avatar / security hero --}}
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
    </div>

    <div class="fs-panel__body">
      <form method="POST" action="{{ route('buyer.setPassword') }}" class="fs-form" novalidate>
        @csrf

        {{-- Optional token if your backend expects it (leave as-is per legacy) --}}
        <input type="hidden" name="token" value="{{ Request::segment(2) }}">

        {{-- Current Password --}}
        <div class="fs-field">
          <label for="current_password" class="fs-label">Current password</label>

          <div class="fs-inputGroup">
            <input
              id="current_password"
              type="password"
              class="fs-input @if($errors->has('current-password')) is-invalid @endif"
              name="current-password"
              placeholder="Enter current password"
              autocomplete="current-password"
              aria-describedby="currentPasswordError"
              required
            />
            <button
              type="button"
              class="fs-iconBtn"
              data-toggle-password="#current_password"
              aria-label="Show current password"
              aria-pressed="false"
              title="Show password"
            >
              <svg class="fs-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
              </svg>
            </button>
          </div>

          @if ($errors->has('current-password'))
            <div id="currentPasswordError" class="fs-error" role="alert">
              {{ $errors->first('current-password') }}
            </div>
          @else
            <div id="currentPasswordError" class="fs-error" role="alert" hidden></div>
          @endif
        </div>

        {{-- New Password --}}
        <div class="fs-field">
          <label for="new_password" class="fs-label">New password</label>

          <div class="fs-inputGroup">
            <input
              id="new_password"
              type="password"
              class="fs-input @if($errors->has('new-password')) is-invalid @endif"
              name="new-password"
              placeholder="Create a strong password"
              autocomplete="new-password"
              aria-describedby="newPasswordHelp newPasswordError"
              required
              minlength="10"
            />
            <button
              type="button"
              class="fs-iconBtn"
              data-toggle-password="#new_password"
              aria-label="Show new password"
              aria-pressed="false"
              title="Show password"
            >
              <svg class="fs-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" stroke="currentColor" stroke-width="2"/>
                <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke="currentColor" stroke-width="2"/>
              </svg>
            </button>
          </div>

          <div id="newPasswordHelp" class="fs-help">
            Use 10+ characters with letters, numbers, and symbols. This helps protect purchases and saved payment methods.
          </div>

          @if ($errors->has('new-password'))
            <div id="newPasswordError" class="fs-error" role="alert">
              {{ $errors->first('new-password') }}
            </div>
          @else
            <div id="newPasswordError" class="fs-error" role="alert" hidden></div>
          @endif
        </div>

        {{-- Confirm New Password --}}
        <div class="fs-field">
          <label for="password_confirmation" class="fs-label">Confirm new password</label>

          <div class="fs-inputGroup">
            <input
              id="password_confirmation"
              type="password"
              class="fs-input @if($errors->has('password_confirmation')) is-invalid @endif"
              name="password_confirmation"
              placeholder="Re-enter new password"
              autocomplete="new-password"
              aria-describedby="confirmPasswordError"
              required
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

          @if ($errors->has('password_confirmation'))
            <div id="confirmPasswordError" class="fs-error" role="alert">
              {{ $errors->first('password_confirmation') }}
            </div>
          @else
            <div id="confirmPasswordError" class="fs-error" role="alert" hidden></div>
          @endif
        </div>

        {{-- Actions + light commerce context (kept subtle) --}}
        <div class="fs-actions">
          <button type="submit" class="fs-btn fs-btn--primary" id="submitBtn">
            Update password
          </button>

          <div class="fs-meta">
            <span class="fs-metaDot" aria-hidden="true"></span>
            Security update helps protect digital downloads and livestream purchases.
          </div>
        </div>

        <div class="fs-footnote">
          If you notice suspicious activity, review your recent orders and saved payment methods.
        </div>
      </form>
    </div>
  </div>
</div>

{{-- No jQuery; component-ready logic --}}
<script>
(() => {
  const qs = (sel, root=document) => root.querySelector(sel);

  // Toggle password visibility for any button with data-toggle-password
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;

    const input = qs(btn.getAttribute('data-toggle-password'));
    if (!input) return;

    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-pressed', String(show));
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    btn.title = show ? 'Hide password' : 'Show password';
  });

  // Lightweight client validation (server remains source of truth)
  const cur = qs('#current_password');
  const next = qs('#new_password');
  const confirm = qs('#password_confirmation');

  const nextErr = qs('#newPasswordError');
  const confirmErr = qs('#confirmPasswordError');

  // Allow common symbols; blocks odd unicode that can create login issues across devices
  const allowed = /^[a-zA-Z0-9!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]*$/;

  function setError(el, msg) {
    if (!el) return;
    if (!msg) { el.hidden = true; el.textContent = ''; return; }
    el.hidden = false; el.textContent = msg;
  }

  function validateNew() {
    if (!next) return true;
    const v = next.value || '';
    if (!v.trim()) return (setError(nextErr, 'New password is required.'), false);
    if (!allowed.test(v)) return (setError(nextErr, 'Use only letters, numbers, and common symbols.'), false);
    if (v.length < 10) return (setError(nextErr, 'Use at least 10 characters for better security.'), false);
    if (cur && v && cur.value && v === cur.value) return (setError(nextErr, 'New password must be different from current password.'), false);
    setError(nextErr, '');
    return true;
  }

  function validateConfirm() {
    if (!confirm) return true;
    const v = confirm.value || '';
    if (!v.trim()) return (setError(confirmErr, 'Confirm password is required.'), false);
    if (!allowed.test(v)) return (setError(confirmErr, 'Use only letters, numbers, and common symbols.'), false);
    if (next && v !== next.value) return (setError(confirmErr, 'Passwords do not match.'), false);
    setError(confirmErr, '');
    return true;
  }

  next?.addEventListener('input', () => { validateNew(); validateConfirm(); });
  confirm?.addEventListener('input', () => { validateConfirm(); });

  const form = qs('.fs-form');
  form?.addEventListener('submit', (e) => {
    // current password required check (minimal)
    if (cur && !cur.value.trim()) e.preventDefault();
    const ok = validateNew() & validateConfirm();
    if (!ok) e.preventDefault();
  });
})();
</script>

{{-- Styles: ideally move to your global design system tokens --}}
@push('styles')
<style>
/* Uses the same token set as the reset page. If you already have tokens globally, remove and map classes to yours. */
:root{
  --fs-bg: #070A12;
  --fs-surface: rgba(12,16,28,.78);
  --fs-border: rgba(255,255,255,.10);
  --fs-text: rgba(255,255,255,.92);
  --fs-muted: rgba(255,255,255,.68);
  --fs-dim: rgba(255,255,255,.52);
  --fs-accent: #ff2d55;
  --fs-accent2: rgba(255,45,85,.16);
  --fs-danger: #ff4d4f;
  --fs-radius: 18px;
  --fs-shadow: 0 20px 60px rgba(0,0,0,.30);
  --fs-font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
}

.fs-shell{
  width: 100%;
}

.fs-panel{
  border-radius: var(--fs-radius);
  border: 1px solid var(--fs-border);
  background: linear-gradient(180deg, rgba(12,16,28,.92), rgba(10,14,26,.82));
  box-shadow: var(--fs-shadow);
  overflow: hidden;
}

.fs-panel__header{
  padding: 18px 18px 0;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 14px;
}

.fs-panel__titleWrap{
  min-width: 0;
}

.fs-badge{
  display: inline-flex;
  align-items: center;
  gap: 8px;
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
  color: var(--fs-text);
}

.fs-subtitle{
  margin: 0;
  color: var(--fs-muted);
  font-size: 13px;
  max-width: 72ch;
}

.fs-panel__media{
  display: flex;
  align-items: center;
  justify-content: flex-end;
}

.fs-avatar{
  width: 42px;
  height: 42px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.10);
  background: rgba(255,255,255,.06);
}

.fs-panel__body{
  padding: 14px 18px 18px;
}

.fs-form{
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
}

.fs-input{
  width: 100%;
  padding: 12px 44px 12px 12px;
  border-radius: 14px;
  border: 1px solid rgba(255,255,255,.12);
  background: rgba(255,255,255,.04);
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
  margin-top: 2px;
}

.fs-btn{
  appearance: none;
  border: 0;
  border-radius: 14px;
  padding: 12px 14px;
  cursor: pointer;
  font-weight: 700;
}

.fs-btn--primary{
  background: linear-gradient(180deg, rgba(255,45,85,1), rgba(255,45,85,.84));
  color: #fff;
  box-shadow: 0 14px 30px rgba(255,45,85,.18);
}

.fs-btn--primary:hover{ filter: brightness(1.05); }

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
</style>
@endpush
