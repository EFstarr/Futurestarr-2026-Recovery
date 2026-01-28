{{-- resources/views/partials/footer-legacy.blade.php (example name)
     2026 re-optimized: Vite(app-v2) + module loader + null-safe site_config + no inline jQuery boots
--}}

@php
  // Null-safe (prevents 500s if site_config() returns null on fresh DB)
  $site_config = $site_config ?? site_config();
@endphp

{{-- =================================================================== --}}
{{-- CHAT (Blade) --}}
{{-- =================================================================== --}}
@auth
  @if((string)Auth::user()->role_id !== '1')
    <div
      class="chat-toggle-button"
      id="open-chat-window"
      data-module="chat"
      aria-label="Open chat"
    >
      <a href="javascript:void(0);" rel="nofollow">
        <img
          loading="lazy"
          decoding="async"
          alt="My Profile"
          src="{{ asset(!empty(Auth::user()->profile_pic) && file_exists(Auth::user()->profile_pic) ? Auth::user()->profile_pic : 'assets/images/star-logo.png') }}"
        >
        <span><i class="fa fa-star text-success" aria-hidden="true"></i></span>
      </a>
    </div>

    @include('chat-module')
    @include('chat-box')
  @endif
@endauth

{{-- =================================================================== --}}
{{-- FOOTER --}}
{{-- =================================================================== --}}
<footer class="footer-main" style="background-color:#151829;">
  <div class="container footer-s">
    <div class="row footer">

      <div class="col-sm-3">
        <h4 class="footer-s">Quick Links</h4>
        <ul class="footer-links">
          <li><a href="/">Home</a></li>
          <li><a href="{{ route('about-us') }}">About Us</a></li>
          <li><a href="{{ route('search.index') }}">Starr Search</a></li>
          <li><a href="{{ route('talent.index') }}">Talent Mall</a></li>
          <li><a href="{{ route('blog.index') }}">Blog</a></li>
          <li><a href="{{ route('contact-us.index') }}">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-sm-3">
        <h4 class="footer-s">Terms & Privacy</h4>
        <ul class="footer-links">
          <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('term-conditions') }}">Terms and Conditions</a></li>
          <li><a href="{{ route('refund-policy') }}">Refund Policy</a></li>
        </ul>
      </div>

      <div class="col-sm-3">
        <h4>Contact Us</h4>
        <ul class="footer-links">
          <li>{!! optional($site_config)->address ?? 'N/A' !!}</li>
        </ul>
      </div>

      <div class="col-sm-3">
        <h4 class="footer-s">Connect with Us</h4>
        <div class="footer-box">
          <ul class="social-icon">
            <li>
              <a data-toggle="tooltip" title="Facebook" href="{{ optional($site_config)->facebook }}" target="_blank" rel="noopener">
                <i class="fa fa-facebook"></i>
              </a>
            </li>
            <li>
              <a data-toggle="tooltip" title="Twitter" href="{{ optional($site_config)->twitter }}" target="_blank" rel="noopener">
                <i class="fa fa-twitter"></i>
              </a>
            </li>
            <li>
              <a data-toggle="tooltip" title="LinkedIn" href="{{ optional($site_config)->linkedin }}" target="_blank" rel="noopener">
                <i class="fa fa-linkedin"></i>
              </a>
            </li>
          </ul>
        </div>
      </div>

    </div>

    <div class="row">
      <div class="col-sm-12 footer-m">
        <p>© {{ date('Y') }}, FutureStarr, All Rights Reserved</p>
      </div>
    </div>
  </div>
</footer>

{{-- =================================================================== --}}
{{-- VITE (app-v2) --}}
{{-- =================================================================== --}}
@vite(['resources/js/app-v2.js'])

{{-- =================================================================== --}}
{{-- PAGE MODULE FLAGS (NO INLINE BOOTS) --}}
{{-- These flags tell app-v2.js which modules to boot. --}}
{{-- =================================================================== --}}

{{-- Flash toastr (replaces inline PHP/JS session toastr) --}}
<div
  data-module="flash-toastr"
  data-flash='@json([
    "success" => session("success"),
    "error"   => session("error"),
    "warning" => session("warning"),
    "info"    => session("info"),
  ], JSON_UNESCAPED_SLASHES)'
></div>

{{-- Buyer login check (role 3 only) --}}
@auth
  @if((string)Auth::user()->role_id === '3')
    <div
      data-module="buyer-login-check"
      data-check-url="{{ route('buyer.checkUserlogin') }}"
    ></div>
  @endif
@endauth

{{-- Optional: if any page still needs the legacy stun JSON, keep it as a resource (NOT a script) --}}
<link rel="preload" as="fetch" href="{{ asset('assets/js/stun_server.json') }}" crossorigin>

