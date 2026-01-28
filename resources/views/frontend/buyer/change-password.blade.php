{{-- 2026-optimized: Buyer Change Password (Blade) --}}
@extends('layouts.talent')

@section('title', 'Future Starr | Buyer Change Password')

@section('content')

{{-- Banner --}}
<section class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
  style="background-image:url({{ asset('assets/images/buyer/buyer-banner.png') }});">
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle banner-heading text-center padding-30px-tb">
          <h1 class="text-white mb-1">Buyer</h1>
          <span class="display-block text-white opacity6 alt-font">Change Password</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">

      @include('frontend.sidebar.buyer')

      <div class="col-md-7 col-sm-7 col-xs-12">
        {{-- Toast/alert mount --}}
        <div id="fsToastMount" aria-live="polite" aria-atomic="true"></div>

        <div class="buyer-form">
          <h4>Change Password</h4>

          {{-- Prefer real form action + POST for accessibility; AJAX optional --}}
          <form id="changePasswordForm" method="POST" action="{{ route('buyer.setPassword') }}" novalidate>
            @csrf

            <div class="row">
              <div class="col-12">
                <div class="form-sec">
                  <div class="row">

                    <div class="col-12 form-list">
                      <h3>Current Password:</h3>
                      <div class="form-group">
                        <input
                          id="current_password"
                          type="password"
                          class="form-control @error('current_password') is-invalid @enderror"
                          name="current_password"
                          autocomplete="current-password"
                          required
                        >
                        @error('current_password')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                    <div class="col-12 form-list">
                      <h3>New Password:</h3>
                      <div class="form-group">
                        <input
                          id="new_password"
                          type="password"
                          class="form-control @error('new_password') is-invalid @enderror"
                          name="new_password"
                          autocomplete="new-password"
                          minlength="8"
                          required
                        >
                        @error('new_password')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                        <small class="text-muted d-block mt-1">
                          Use at least 8 characters. Avoid reused passwords.
                        </small>
                      </div>
                    </div>

                    <div class="col-12 form-list">
                      <h3>Confirm New Password:</h3>
                      <div class="form-group">
                        <input
                          id="password_confirmation"
                          type="password"
                          class="form-control @error('password_confirmation') is-invalid @enderror"
                          name="password_confirmation"
                          autocomplete="new-password"
                          minlength="8"
                          required
                        >
                        @error('password_confirmation')
                          <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <div class="sec-btn">
              <button id="saveBtn" class="btn-submit" type="submit">
                Save
              </button>
              <a href="{{ route('buyer.dashboard') }}">Cancel</a>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>
</section>

<style>
  /* 2026: scoped toast, no inline styles, no duplicate position declarations */
  #fsToastMount .fs-toast {
    position: fixed;
    top: 84px;
    right: 12px;
    width: min(360px, calc(100vw - 24px));
    padding: 14px 16px;
    border-radius: 12px;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 10px 30px rgba(0,0,0,.18);
    z-index: 99999;
    opacity: .96;
  }
  #fsToastMount .fs-toast--success { background: #198754; }
  #fsToastMount .fs-toast--error { background: #dc3545; }
  #fsToastMount .fs-toast--warn { background: #cc3300; }
  #fsToastMount .fs-toast__msg { margin: 0; font-size: 15px; line-height: 1.35; }
  #fsToastMount .fs-toast__close {
    position: absolute;
    top: 8px;
    right: 10px;
    border: 0;
    background: transparent;
    color: #fff;
    font-size: 18px;
    line-height: 18px;
    cursor: pointer;
  }
</style>

<script>
(function () {
  const form = document.getElementById('changePasswordForm');
  const saveBtn = document.getElementById('saveBtn');
  const toastMount = document.getElementById('fsToastMount');

  function escapeHtml(str) {
    return String(str ?? '')
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#039;');
  }

  let toastTimer = null;

  function showToast(message, type = 'error') {
    if (toastTimer) clearTimeout(toastTimer);
    toastMount.innerHTML = `
      <div class="fs-toast fs-toast--${type}">
        <button class="fs-toast__close" type="button" aria-label="Close">×</button>
        <p class="fs-toast__msg">${escapeHtml(message)}</p>
      </div>
    `;

    const closeBtn = toastMount.querySelector('.fs-toast__close');
    closeBtn?.addEventListener('click', () => (toastMount.innerHTML = ''));

    toastTimer = setTimeout(() => (toastMount.innerHTML = ''), 8000);
  }

  function setFieldInvalid(inputEl, isInvalid) {
    if (!inputEl) return;
    inputEl.classList.toggle('is-invalid', !!isInvalid);
  }

  async function postJson(url, payload) {
    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': payload._token,
        'Accept': 'application/json',
      },
      body: JSON.stringify(payload),
      credentials: 'same-origin',
    });

    // If backend returns non-JSON, this will throw; handled by caller.
    const data = await res.json();
    return { ok: res.ok, status: res.status, data };
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const current_password = document.getElementById('current_password');
    const new_password = document.getElementById('new_password');
    const password_confirmation = document.getElementById('password_confirmation');

    // Reset invalid styles
    [current_password, new_password, password_confirmation].forEach(el => setFieldInvalid(el, false));

    const cur = current_password.value.trim();
    const npw = new_password.value.trim();
    const cpw = password_confirmation.value.trim();

    if (!cur || !npw || !cpw) {
      [current_password, new_password, password_confirmation].forEach(el => setFieldInvalid(el, !el.value.trim()));
      showToast('All password fields are required.', 'error');
      return;
    }

    if (npw.length < 8) {
      setFieldInvalid(new_password, true);
      showToast('New password must be at least 8 characters.', 'error');
      return;
    }

    if (npw !== cpw) {
      setFieldInvalid(password_confirmation, true);
      showToast('New password and confirmation do not match.', 'error');
      return;
    }

    // Disable submit to prevent double posts
    saveBtn.disabled = true;

    try {
      // Prefer route() action already on the form
      const url = form.getAttribute('action');

      const payload = {
        _token: form.querySelector('input[name="_token"]').value,
        current_password: cur,
        new_password: npw,
        password_confirmation: cpw,
      };

      const { ok, data } = await postJson(url, payload);

      // Your existing API used custom status codes: 200 success, 201/202 errors.
      // Handle both: HTTP ok + payload status; and HTTP non-ok.
      const apiStatus = data?.status;

      if (ok && apiStatus === 200) {
        showToast(data.message || 'Password updated successfully.', 'success');
        form.reset();
      } else if (apiStatus === 201 || apiStatus === 202) {
        showToast(data.message || 'Unable to update password.', 'error');
      } else if (!ok) {
        showToast(data?.message || 'Request failed. Please try again.', 'error');
      } else {
        // fallback
        showToast(data?.message || 'Unexpected response. Please try again.', 'warn');
      }

    } catch (err) {
      // If backend returns HTML, fetch().json() will throw
      showToast('Server error. Please refresh and try again.', 'error');
      console.error(err);
    } finally {
      saveBtn.disabled = false;
    }
  });
})();
</script>

@endsection
