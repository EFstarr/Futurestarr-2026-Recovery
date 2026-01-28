{{-- resources/views/seller/change-password.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')

@section('content')
{{-- banner start --}}
<section
  class="wow fadeIn cover-background buyer-banner-sec socail-buzz background-position-top top-space"
  style="background-image:url({{ asset('assets/images/buyer/buyer-banner.png') }});"
>
  <div class="bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle banner-heading text-center padding-30px-tb">
          <h2 class="text-white">Seller</h2>
          <span class="display-block text-white opacity6 alt-font">Change Password</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      <div class="col-md-6"></div>
      <div class="col-md-6">
        <a href="{{ route('seller.index') }}" class="pull-right back-btn seller-graph-back-btn" title="Go Back">
          <i class="ti-arrow-left" aria-hidden="true"></i>
        </a>
      </div>
    </div>

    <div class="row">
      @include('frontend.sidebar.seller')

      <div class="col-md-7 col-sm-7 col-xs-12">
        {{-- Toast / inline notification area --}}
        <div class="myElem" id="fsChangePwNotice" style="display:none;"></div>

        <div class="buyer-form">
          <h4>Change Password</h4>

          {{-- Use a real POST form (prevents accidental GET + CSRF mismatch).
               Keep Ajax optional; we still post via fetch to seller.setPassword. --}}
          <form id="fsChangePasswordForm" method="POST" action="{{ route('seller.setPassword') }}" novalidate>
            @csrf

            <div class="row">
              <div class="col-md-12">
                <div class="form-sec">
                  <div class="row">

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Current Password:</h3>
                      <div class="form-group">
                        <input required id="current_password" type="password" class="form-control" name="current_password" autocomplete="current-password">
                        @if ($errors->has('current_password'))
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('current_password') }}</strong>
                          </span>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Password:</h3>
                      <div class="form-group">
                        <input required id="new_password" type="password" class="form-control" name="new_password" autocomplete="new-password">
                        @if ($errors->has('new_password'))
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('new_password') }}</strong>
                          </span>
                        @endif
                      </div>
                    </div>

                    <div class="col-md-12 col-sm-12 col-xs-12 form-list">
                      <h3>Password Confirm:</h3>
                      <div class="form-group">
                        <input required id="password_confirmation" type="password" class="form-control" name="password_confirmation" autocomplete="new-password">
                        @if ($errors->has('password_confirmation'))
                          <span class="invalid-feedback" role="alert">
                            <strong>{{ $errors->first('password_confirmation') }}</strong>
                          </span>
                        @endif
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            <div class="sec-btn">
              <button class="btn-submit" type="submit" id="fsChangePwSubmit">Save</button>
              <a href="{{ route('seller.index') }}">Cancel</a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</section>

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .myElem .change_password_div{
    padding:20px;
    background:#dc3545!important;
    z-index:100000;
    position:fixed;
    top:72px;
    width:300px;
    right:10px;
    border-radius:10px;
    opacity:0.92;
  }
  .myElem .change_password_div p{
    color:#fff!important;
    font-size:16px!important;
    font-weight:700!important;
    margin:0;
  }
</style>
@endpush

@include('frontend.talent.login')
<a class="scroll-top-arrow" href="javascript:void(0);" style="display:none;"><i class="ti-arrow-up"></i></a>
@endsection

@push('scripts')
<script>
/**
 * 2026 stabilization:
 * - Removes jQuery dependency (prevents runtime breaks when $ isn't loaded).
 * - Uses fetch + CSRF meta/header.
 * - Keeps a real <form method="POST"> for progressive enhancement.
 * - Avoids inline <script> in the content section (CSP-ready).
 * - Avoids 500s by not referencing any Vite keys here; layout must load app-v2.
 */

(function () {
  const form = document.getElementById('fsChangePasswordForm');
  const noticeWrap = document.getElementById('fsChangePwNotice');
  const submitBtn = document.getElementById('fsChangePwSubmit');
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  function showNotice(message, variant) {
    // variant: 'success' | 'danger' | 'warn'
    const bg = variant === 'success' ? '#28a745' : variant === 'warn' ? '#cc3300' : '#dc3545';
    noticeWrap.innerHTML =
      `<div class="change_password_div" style="background:${bg}!important;"><p>${escapeHtml(message)}</p></div>`;
    noticeWrap.style.display = 'block';
    window.setTimeout(() => { noticeWrap.style.display = 'none'; }, 10000);
  }

  function escapeHtml(str) {
    return String(str)
      .replaceAll('&','&amp;')
      .replaceAll('<','&lt;')
      .replaceAll('>','&gt;')
      .replaceAll('"','&quot;')
      .replaceAll("'","&#039;");
  }

  function getVal(id) {
    return (document.getElementById(id)?.value || '').trim();
  }

  function validate() {
    const current = getVal('current_password');
    const next = getVal('new_password');
    const confirm = getVal('password_confirmation');

    if (!current) return { ok: false, msg: 'Current Password field is required.' };
    if (!next) return { ok: false, msg: 'New Password field is required.' };
    if (!confirm) return { ok: false, msg: 'Password Confirmation field is required.' };
    if (next !== confirm) return { ok: false, msg: 'Passwords does not match' };

    return { ok: true, current, next, confirm };
  }

  async function submitAjax(payload) {
    const res = await fetch(form.action, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        current_password: payload.current,
        new_password: payload.next,
        password_confirmation: payload.confirm
      })
    });

    const ct = res.headers.get('content-type') || '';
    const data = ct.includes('application/json') ? await res.json() : null;

    if (!res.ok) {
      return { ok: false, status: res.status, data };
    }
    return { ok: true, data };
  }

  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const v = validate();
    if (!v.ok) {
      showNotice(v.msg, 'danger');
      return;
    }

    // Disable button to avoid duplicate submits
    if (submitBtn) submitBtn.disabled = true;

    try {
      const result = await submitAjax(v);

      // Legacy API response pattern in your old script:
      // response.status == 201/202/200 and response.message
      const apiStatus = result.data?.status;
      const apiMsg = result.data?.message || (result.ok ? 'Password updated.' : 'Unable to update password.');

      if (!result.ok) {
        showNotice(apiMsg, 'danger');
      } else if (apiStatus === 200) {
        showNotice(apiMsg, 'success');
        form.reset();
      } else if (apiStatus === 201) {
        showNotice(apiMsg, 'warn');
      } else if (apiStatus === 202) {
        showNotice(apiMsg, 'danger');
      } else {
        // Unknown status code — treat as error-safe
        showNotice(apiMsg, result.ok ? 'success' : 'danger');
      }
    } catch (err) {
      showNotice('Network error. Please try again.', 'danger');
    } finally {
      if (submitBtn) submitBtn.disabled = false;
    }
  });
})();
</script>
@endpush

{{-- REQUIRED IN layouts.talent.blade.php (ONLY PLACE @vite SHOULD LIVE):
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
