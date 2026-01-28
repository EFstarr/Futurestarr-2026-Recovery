@extends('layouts.talent')

@section('content')
@php
  $isAuthed = Auth::check();
  $bannerClass = $isAuthed ? 'now_logged' : 'now_loggedout';

  // Safer heading normalization (avoid breaking attributes)
  $descHtml = $catagory->catagory_desc ?? '';
  $descHtml = preg_replace('/<\s*h1\b/i', '<h2', $descHtml);
  $descHtml = preg_replace('/<\s*\/\s*h1\s*>/i', '</h2>', $descHtml);

  $pageUrl = request()->fullUrl();

  // Optional: allow AI image override later (store in DB)
  $heroImage = !empty($catagory->catagory_detailed_banner)
    ? asset($catagory->catagory_detailed_banner)
    : asset('assets/images/maxresdefault.jpg');

  $sideImage = !empty($catagory->catagory_banner)
    ? asset($catagory->catagory_banner)
    : asset('assets/images/star-logo.png');

  // If you later add $catagory->ai_hero_image, prefer it:
  // $heroImage = !empty($catagory->ai_hero_image) ? asset($catagory->ai_hero_image) : $heroImage;

  $canSell = $isAuthed && (optional(Auth::user())->role_id == '4');
  $isBuyer = $isAuthed && (optional(Auth::user())->role_id == '3');
@endphp

@vite([
  'resources/css/pages/public-profile.css',
  'resources/js/pages/public-profile.js'
])

<style>
  /* 2026: local-only tweaks; keep most styling in resources/css/pages/public-profile.css */
  .fs-cat-hero {
    position: relative;
    border-radius: 18px;
    overflow: hidden;
    min-height: 360px;
  }
  .fs-cat-hero__img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: scale(1.02);
  }
  .fs-cat-hero__overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,.55), rgba(0,0,0,.35) 45%, rgba(0,0,0,.65));
  }
  .fs-cat-hero__content {
    position: relative;
    z-index: 2;
    padding: 28px 18px;
  }
  @media (min-width: 992px) {
    .fs-cat-hero__content { padding: 56px 42px; }
  }

  .fs-cat-title { color: #fff; font-weight: 800; letter-spacing: .2px; }
  .fs-cat-subtitle { color: rgba(255,255,255,.88); margin-top: 6px; }

  .fs-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 999px;
    background: rgba(255,255,255,.10);
    color: rgba(255,255,255,.92);
    border: 1px solid rgba(255,255,255,.14);
    font-size: 13px;
  }

  .fs-card {
    border-radius: 18px;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,.06);
    background: #fff;
  }
  .fs-card__media {
    min-height: 320px;
    background-size: cover;
    background-position: center;
  }

  .fs-desc {
    max-width: 820px;
    margin: 0 auto;
    color: rgba(0,0,0,.78);
    line-height: 1.6;
  }
  .fs-desc.is-collapsed {
    display: -webkit-box;
    -webkit-line-clamp: 10;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .fs-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: center;
    margin-top: 18px;
  }

  .fs-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border-radius: 999px;
    padding: 10px 16px;
    font-weight: 700;
    letter-spacing: .2px;
    border: 1px solid rgba(0,0,0,.16);
    background: transparent;
  }
  .fs-btn--primary {
    background: #111;
    color: #fff;
    border-color: #111;
  }
  .fs-btn--ghost {
    background: transparent;
    color: #111;
  }

  .fs-share a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    border-radius: 999px;
    border: 1px solid rgba(0,0,0,.10);
    background: #fff;
  }
</style>

<section class="{{ $bannerClass }} top-space">
  <div class="container">
    <div class="fs-cat-hero">
      <img class="fs-cat-hero__img" src="{{ $heroImage }}" alt="{{ $catagory->name }} category hero" loading="lazy">
      <div class="fs-cat-hero__overlay"></div>

      <div class="fs-cat-hero__content">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
          <span class="fs-chip">
            <i class="fa fa-bolt" aria-hidden="true"></i>
            2026-ready marketplace
          </span>

          {{-- Optional: surface "AI enhanced" if/when you add it --}}
          <span class="fs-chip" title="AI-enhanced visuals can be enabled per category when available.">
            <i class="fa fa-magic" aria-hidden="true"></i>
            AI visuals (optional)
          </span>
        </div>

        <h1 class="fs-cat-title mb-0">{{ $catagory->name }}</h1>
        @if(!empty($catagory->heading))
          <p class="fs-cat-subtitle mb-0">{{ $catagory->heading }}</p>
        @endif
      </div>
    </div>
  </div>
</section>

<section class="py-4">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-7">
        <div class="fs-card p-4 h-100">
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <h2 class="mb-0" style="font-weight:800;">About this category</h2>
            <button class="fs-btn fs-btn--ghost" type="button" id="fsToggleDesc">
              <i class="fa fa-angle-down" aria-hidden="true"></i>
              <span id="fsToggleDescLabel">Read more</span>
            </button>
          </div>

          <div id="fsCategoryDesc" class="fs-desc is-collapsed">
            {!! $descHtml !!}
          </div>

          <div class="fs-actions">
            @if($isAuthed)
              <a class="fs-btn fs-btn--primary" href="{{ route('talent.index') }}">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                Purchase talent
              </a>
            @else
              <button class="fs-btn fs-btn--primary" data-toggle="modal" data-target="#register_my_model" type="button">
                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                Purchase talent
              </button>
            @endif

            @if($canSell)
              <a class="fs-btn fs-btn--ghost" href="{{ route('seller.index') }}">
                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                Sell your talent
              </a>
            @elseif($isBuyer)
              <button class="fs-btn fs-btn--ghost" data-toggle="modal" data-target="#askToJoinAsSeller" type="button">
                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                Sell your talent
              </button>
            @else
              <button class="fs-btn fs-btn--ghost" data-toggle="modal" data-target="#register_my_model" type="button">
                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                Sell your talent
              </button>
            @endif
          </div>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="fs-card h-100">
          <div class="fs-card__media" style="background-image:url('{{ $sideImage }}');" role="img" aria-label="{{ $catagory->name }} preview image"></div>

          <div class="p-4">
            <h3 class="mb-2" style="font-weight:800;">What you can do here</h3>
            <ul class="mb-0" style="color: rgba(0,0,0,.75); line-height:1.7;">
              <li>Sell digital products, services, and media.</li>
              <li>Build a fanbase with riders, awards, and social buzz.</li>
              <li>Optionally enable livestream + AI visuals for higher conversion.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-4">
  <div class="container">
    <div class="text-center mb-3">
      <div class="position-relative overflow-hidden width-100">
        <span class="text-small text-outside-line-full alt-font font-weight-600 text-uppercase">Share</span>
      </div>
    </div>

    <div class="d-flex justify-content-center gap-2 fs-share">
      <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($pageUrl) }}"
         target="_blank" rel="noopener"
         aria-label="Share on Facebook"
         data-fs-share="facebook"
         data-url="{{ $pageUrl }}">
        <i class="fa fa-facebook-f" aria-hidden="true"></i>
      </a>

      <a href="https://twitter.com/intent/tweet?url={{ urlencode($pageUrl) }}"
         target="_blank" rel="noopener"
         aria-label="Share on X"
         data-fs-share="twitter"
         data-url="{{ $pageUrl }}">
        <i class="fa fa-twitter" aria-hidden="true"></i>
      </a>

      <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($pageUrl) }}"
         target="_blank" rel="noopener"
         aria-label="Share on LinkedIn"
         data-fs-share="linkedin"
         data-url="{{ $pageUrl }}">
        <i class="fa fa-linkedin" aria-hidden="true"></i>
      </a>
    </div>
  </div>
</section>

<a class="scroll-top-arrow" href="javascript:void(0);" style="display: inline;"><i class="ti-arrow-up"></i></a>

<!-- ASK TO LOGIN -->
<div class="modal-ask-to-login fade" id="askToLogin" role="dialog">
  <div class="modal-dialog">
    <form>
      <div class="ask-to-login">
        <div class="modal-body">
          <div class="form-group text-spinner">
            <h3 class="deleteConfirmation">Please login to use this feature!</h3>
            <i class="fa fa-circle-o-notch fa-spin"></i>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Ask to join as Buyer -->
<div class="modal-ask-to-login fade" id="askToJoinAsBuyer" role="dialog">
  <div class="modal-dialog">
    <form>
      <div class="ask-to-login">
        <div class="modal-body">
          <br />
          <h3 class="ask-register">
            To use this feature please register as Seller.
            <br />
            <small>By clicking Register, you will be logged out from your current account.</small>
          </h3>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger" data-dismiss="modal">REGISTER</button>
          <button type="button" class="btn btn-default btn-d" data-dismiss="modal">CANCEL</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Ask to join as Seller -->
<div class="modal-ask-to-login fade" id="askToJoinAsSeller" role="dialog">
  <div class="modal-dialog">
    <div class="modal-content buyer-form">
      <div class="modal-header">
        <h5 class="modal-title">You are login as Buyer.</h5>
      </div>
      <div class="modal-body">
        <p><strong style="font-size:20px !important;">To use this feature please register as Seller.</strong></p>
        <p>By clicking Register, you will be logged out from your current account.</p>
      </div>
      <div class="modal-footer sec-btn">
        <a href="javascript:void(0)"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          Register
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
          @csrf
        </form>

        <a href="javascript:void(0)" data-dismiss="modal">Cancel</a>
      </div>
    </div>
  </div>
</div>
@endsection

@section('javascript')
<script>
/* 2026: no jQuery dependency. Read-more toggle + share popup fallback. */
(function () {
  const desc = document.getElementById('fsCategoryDesc');
  const btn = document.getElementById('fsToggleDesc');
  const label = document.getElementById('fsToggleDescLabel');

  if (btn && desc && label) {
    btn.addEventListener('click', () => {
      const collapsed = desc.classList.toggle('is-collapsed');
      label.textContent = collapsed ? 'Read more' : 'Read less';
      const icon = btn.querySelector('i.fa');
      if (icon) icon.className = collapsed ? 'fa fa-angle-down' : 'fa fa-angle-up';
    });
  }

  // Optional: open share links in a centered popup window (desktop)
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[data-fs-share]');
    if (!a) return;

    // Allow normal behavior on small screens
    if (window.innerWidth < 768) return;

    e.preventDefault();
    const href = a.getAttribute('href');
    const w = 560;
    const h = 520;
    const y = window.top.outerHeight / 2 + window.top.screenY - (h / 2);
    const x = window.top.outerWidth / 2 + window.top.screenX - (w / 2);
    window.open(href, 'fs_share', `width=${w},height=${h},left=${x},top=${y},resizable=yes,scrollbars=yes`);
  });
})();
</script>
@stop
