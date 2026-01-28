{{-- resources/views/partials/footer.blade.php --}}
{{-- 2026 re-opt: Vite(app-v2) + safe null-guards + no inline boot scripts --}}
{{-- REQUIREMENT: ensure your base layout includes @vite(['resources/js/app-v2.js']) in <head> --}}

{{-- =================================================================== --}}
{{-- CHAT MODULE (gate by role + safe profile pic path) --}}
{{-- =================================================================== --}}
@auth
  @if((string)Auth::user()->role_id !== '1')
    @php
      $pp = Auth::user()->profile_pic ?? null;
      $ppExists = $pp && file_exists(public_path($pp));
      $ppUrl = $ppExists ? asset($pp) : asset('assets/images/star-logo.png');
    @endphp

    <div class="chat-toggle-button" id="open-chat-window" data-module="chat">
      <a href="javascript:void(0);" aria-label="Open chat">
        <img loading="lazy" decoding="async" alt="My Profile" src="{{ $ppUrl }}">
        <span><i class="fa fa-star text-success" aria-hidden="true"></i></span>
      </a>
    </div>

    @includeIf('chat-module')
    @includeIf('chat-box')
  @endif
@endauth

{{-- =================================================================== --}}
{{-- FOOTER --}}
{{-- =================================================================== --}}
@php
  $cfg = $site_config ?? null;

  $phone = optional($cfg)->contact_number;
  $facebook = optional($cfg)->facebook;
  $twitter = optional($cfg)->twitter;
  $linkedin = optional($cfg)->linkedin;

  // Avoid empty href="" (bad for SEO + can cause console noise)
  $facebookHref = $facebook ?: 'javascript:void(0)';
  $twitterHref  = $twitter  ?: 'javascript:void(0)';
  $linkedinHref = $linkedin ?: 'javascript:void(0)';
@endphp

<footer class="footer-main">
  <div class="container footer-s">
    <div class="row footer foot">

      <div class="col-sm-3">
        <h4>Quick Links</h4>
        <ul class="footer-links">
          <li><a href="{{ url('/') }}">Home</a></li>
          <li><a href="{{ route('about-us') }}">About Us</a></li>
          <li><a href="{{ route('search.index') }}">Starr Search</a></li>
          <li><a href="{{ route('talent.index') }}">Talent Mall</a></li>
          <li><a href="{{ route('blog.index') }}">Blog</a></li>
          <li><a href="{{ route('contact-us.index') }}">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-sm-3">
        <h4>Terms &amp; Privacy</h4>
        <ul class="footer-links">
          <li><a href="{{ route('privacy-policy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('term-conditions') }}">Terms and Conditions</a></li>
          <li><a href="{{ route('refund-policy') }}">Refund Policy</a></li>
        </ul>
      </div>

      <div class="footer-s col-sm-3">
        <h4>Contact Us</h4>
        <ul class="footer-links">
          <li>
            <strong>Phone:</strong>
            @if($phone)
              <a href="tel:{{ $phone }}">{{ $phone }}</a>
            @else
              <span>N/A</span>
            @endif
          </li>

          {{-- address may contain HTML --}}
          <li>{!! optional($cfg)->address !!}</li>
        </ul>
      </div>

      <div class="col-sm-3">
        <h4>Connect with Us</h4>
        <div class="footer-box">
          <ul class="social-icon">
            <li>
              <a data-toggle="tooltip" title="Facebook"
                 href="{{ $facebookHref }}" target="_blank" rel="noopener noreferrer"
                 @if(!$facebook) aria-disabled="true" @endif>
                <i class="fa fa-facebook"></i>
              </a>
            </li>
            <li>
              <a data-toggle="tooltip" title="Twitter"
                 href="{{ $twitterHref }}" target="_blank" rel="noopener noreferrer"
                 @if(!$twitter) aria-disabled="true" @endif>
                <i class="fa fa-twitter"></i>
              </a>
            </li>
            <li>
              <a data-toggle="tooltip" title="LinkedIn"
                 href="{{ $linkedinHref }}" target="_blank" rel="noopener noreferrer"
                 @if(!$linkedin) aria-disabled="true" @endif>
                <i class="fa fa-linkedin"></i>
              </a>
            </li>
            <li>
              <a data-toggle="tooltip" title="News Feeds"
                 href="https://feeds.feedburner.com/futurestarr/KCicQxJTEqv" target="_blank" rel="noopener noreferrer">
                <i class="fa fa-rss"></i>
              </a>
            </li>
          </ul>

          <a href="https://play.google.com/store/apps/details?id=com.futurestarrmarketplace&pli=1" target="_blank" rel="noopener noreferrer">
            <img loading="lazy" decoding="async"
                 alt="FutureStarr App on Google Play"
                 title="FutureStarr App"
                 src="{{ asset('assets/footer/google-play.png') }}">
          </a>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-sm-12 footer-m">
        <p>© {{ now()->year }}, Future Starr Media LLC, All Rights Reserved</p>
      </div>
    </div>
  </div>

  {{-- ================================================================= --}}
  {{-- Page module triggers (Vite app-v2 bootModules will pick these up) --}}
  {{-- ================================================================= --}}
  @auth
    @if((string)Auth::user()->role_id === '3')
      <div data-module="buyer-login-check" data-check-url="{{ route('buyer.checkUserlogin') }}"></div>
    @endif
  @endauth
</footer>

{{-- =================================================================== --}}
{{-- Flash messages -> data attributes (no inline JS; module handles toastr) --}}
{{-- =================================================================== --}}
@php
  $flashType = null;
  $flashMsg = null;

  foreach (['success','error','warning','info'] as $t) {
    if (Session::has($t)) { $flashType = $t; $flashMsg = Session::get($t); break; }
  }
@endphp

@if($flashType && $flashMsg)
  <div
    data-module="flash-toastr"
    data-flash-type="{{ $flashType }}"
    data-flash-message="{{ e($flashMsg) }}"
  ></div>
@endif

{{-- =================================================================== --}}
{{-- Legacy vendor scripts (can be migrated into Vite later) --}}
{{-- IMPORTANT: keep these after app-v2 (already in <head>) to avoid globals race --}}
{{-- =================================================================== --}}
<script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script defer src="{{ asset('assets/js/wow.min.js') }}"></script>
<script defer src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
<script defer src="{{ asset('assets/lightbox.js') }}"></script>
<script defer src="{{ asset('assets/prod/js/main.min.js') }}"></script>
<script defer src="{{ asset('assets/js/more_scripts.js') }}"></script>
