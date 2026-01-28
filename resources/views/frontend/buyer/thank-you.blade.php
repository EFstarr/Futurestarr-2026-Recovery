{{-- 2026-optimized: Thank You page (Blade)
     - Removes excessive inline styles and !important usage where possible
     - Improves responsiveness (max-width, padding, images)
     - Fixes grammar/copy
     - Removes Angular-only attributes (routerLink, (click)) from Blade
     - Consolidates duplicate modal into ONE reusable modal
     - Uses @push for CSS so it doesn’t pollute other pages
--}}

@extends('layouts.talent')

@section('title', 'Future Starr | Thank You')

@section('content')

@push('styles')
<style>
  /* Page-scoped styles; move to app CSS when ready */
  .navbar { background:#151829 !important; } /* if you must override global nav */

  .fs-thanks-wrap {
    margin-top: 115px;
    margin-bottom: 35px;
  }

  .fs-thanks-card {
    background: #fff;
    box-shadow: -1px 3px 24px -9px #333;
    border-radius: 10px;
    overflow: hidden;
    max-width: 720px;
    margin: 0 auto;
  }

  .fs-thanks-hero {
    width: 100%;
    display: block;
    height: auto;
  }

  .fs-thanks-body {
    padding: 26px 18px 30px 18px;
    background: linear-gradient(0deg, #d84435, #ffffff);
    text-align: center;
  }

  .fs-thanks-title {
    margin: 18px 0 10px 0;
    font-family: 'Overpass', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    font-weight: 800;
    font-size: clamp(22px, 3vw, 34px);
    line-height: 1.15;
  }

  .fs-thanks-text {
    font-family: 'Overpass', system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    font-size: 18px;
    margin: 0 auto;
    max-width: 520px;
  }

  .fs-thanks-logo {
    margin-top: 22px;
    width: min(350px, 92%);
    height: auto;
  }

  /* Modal cleanup */
  .fs-modal-left h4 {
    color:#ff503f;
    font-weight: 700;
    margin: 18px 0 0 0;
  }
  .fs-modal-left p { margin: 10px 0 0 0; }
  .fs-modal-left .btn { margin-top: 14px; }

  .fs-modal-right {
    min-height: 340px;
    background-size: cover;
    background-position: left center;
  }

  @media (max-width: 567px) {
    .fs-thanks-wrap { margin-top: 95px; }
    .fs-thanks-body { padding: 22px 14px 26px 14px; }
    .fs-modal-right { min-height: 260px; }
  }
</style>
@endpush

<div class="container fs-thanks-wrap">
  <div class="fs-thanks-card">
    <img
      class="fs-thanks-hero"
      src="{{ asset('assets/images/thankyoubg.png') }}"
      alt="FutureStarr purchase confirmation"
      loading="lazy"
      decoding="async"
    >

    <div class="fs-thanks-body">
      <h2 class="fs-thanks-title">Thank you for your purchase.</h2>

      <p class="fs-thanks-text">
        Log in to your account to download your item immediately.
      </p>

      <img
        class="fs-thanks-logo"
        src="{{ asset('assets/images/flo.png') }}"
        alt="FutureStarr"
        loading="lazy"
        decoding="async"
      >

      {{-- Optional: add a real CTA (recommended) --}}
      <div style="margin-top:18px;">
        <a href="{{ route('login') }}" class="btn btn-danger" style="padding:10px 18px;font-weight:700;">
          Log In
        </a>
        <a href="{{ url('/') }}" class="btn btn-default" style="padding:10px 18px;font-weight:700;margin-left:8px;">
          Home
        </a>
      </div>
    </div>
  </div>
</div>

{{-- Single reusable modal (replaces duplicated register_my_model and register_my_model1) --}}
<div class="container">
  <div id="register_modal" class="modal modal-m fade" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

        <div class="modal-header mob-cls" style="padding: 8px 12px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body" style="padding:0 15px 0 15px;">
          <div class="row">

            <div class="col-sm-5 text-center fs-modal-left" style="background-color:#fff; padding: 18px;">
              <h4>Aww, it looks like you don’t have an account yet.</h4>
              <p><b>No worries — click Register and sign up for free.</b></p>

              {{-- Replace Angular routerLink with real Laravel route/url --}}
              <a href="{{ route('register') }}" class="btn btn-danger" style="margin-bottom: 12px;">
                Register
              </a>
            </div>

            <div class="col-sm-7 text-center fs-modal-right"
              style="background-image:url({{ asset('assets/images/new_pop_up.jpg') }});">
              <button type="button" class="close desk-cls" data-dismiss="modal" aria-label="Close" style="padding:10px;">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>

@endsection
