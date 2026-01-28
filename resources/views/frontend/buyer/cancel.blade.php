{{-- 2026-optimized: Payment Cancel / Failed (Blade) --}}
@extends('layouts.talent')

@section('title', 'Future Starr | Payment Cancelled')

@section('content')
<style>
  /* 2026: scope styles, reduce !important, avoid global navbar override when possible */
  .fs-payfail {
    padding: 120px 0 40px;
    background: #fff;
  }

  .fs-payfail__card {
    max-width: 820px;
    margin: 0 auto;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(0,0,0,.12);
    border: 1px solid rgba(0,0,0,.08);
    background: #fff;
  }

  .fs-payfail__hero {
    position: relative;
    padding: 18px 18px 0;
    background: #fff;
  }

  .fs-payfail__banner {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 12px;
  }

  .fs-payfail__body {
    padding: 26px 22px 28px;
    background: linear-gradient(0deg, #d84435, #ffffff);
    margin-top: -18px; /* keeps your overlap look but cleaner */
  }

  .fs-payfail__title {
    text-align: center;
    margin: 18px 0 10px;
    font-weight: 800;
    letter-spacing: .2px;
  }

  .fs-payfail__text {
    text-align: center;
    font-size: 18px;
    margin: 0 auto 18px;
    max-width: 560px;
  }

  .fs-payfail__actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
    margin-top: 18px;
  }

  .fs-payfail__btn {
    min-width: 180px;
    font-weight: 700;
    border-radius: 10px;
  }

  .fs-payfail__art {
    display: block;
    margin: 18px auto 0;
    max-width: 360px;
    width: 100%;
    height: auto;
  }

  @media (max-width: 576px) {
    .fs-payfail { padding: 95px 0 28px; }
    .fs-payfail__body { padding: 22px 16px 22px; }
    .fs-payfail__text { font-size: 16px; }
  }
</style>

{{-- If you must force navbar background, prefer a body/page class hook in layout.
     Keeping minimal override here to match your original intent. --}}
<style>
  .navbar { background: #151829 !important; }
</style>

<section class="fs-payfail" aria-labelledby="payfailTitle">
  <div class="container">
    <div class="fs-payfail__card">

      <div class="fs-payfail__hero">
        <img
          class="fs-payfail__banner"
          src="{{ asset('assets/images/thankyoubg.png') }}"
          alt="FutureStarr"
          loading="lazy"
        >
      </div>

      <div class="fs-payfail__body">
        <h1 id="payfailTitle" class="fs-payfail__title">Your payment failed.</h1>

        <p class="fs-payfail__text">
          Log in to your account and download your item immediately.
        </p>

        <div class="fs-payfail__actions">
          @auth
            {{-- Replace with your real dashboard/library route(s) --}}
            <a href="{{ url('/buyer/dashboard') }}" class="btn btn-dark fs-payfail__btn">
              Go to Dashboard
            </a>
            <a href="{{ url('/buyer/library') }}" class="btn btn-primary fs-payfail__btn">
              My Downloads
            </a>
          @else
            {{-- Prefer normal links; remove Angular attributes (routerLink / (click)) --}}
            <a href="{{ route('login') }}" class="btn btn-dark fs-payfail__btn">
              Log in
            </a>
            <a href="{{ route('register') }}" class="btn btn-danger fs-payfail__btn">
              Register (Free)
            </a>
          @endauth
        </div>

        <img
          class="fs-payfail__art"
          src="{{ asset('assets/images/flo.png') }}"
          alt="FutureStarr"
          loading="lazy"
        >
      </div>

    </div>
  </div>
</section>

{{-- 2026 cleanup:
   - Removed duplicate modals (register_my_model / register_my_model1).
   - Removed Angular-only attributes (routerLink, (click)).
   - If you still need a "Register" modal, keep ONE modal and trigger it via a button.
--}}

{{-- Optional single modal version (keep if you truly need a modal prompt) --}}
<div class="modal fade" id="registerPromptModal" tabindex="-1" role="dialog" aria-labelledby="registerPromptTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header" style="padding: 8px 12px;">
        <h5 class="modal-title" id="registerPromptTitle">Create your Future Starr account</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body" style="padding: 0;">
        <div class="row no-gutters">
          <div class="col-md-5 text-center" style="background:#fff; padding: 22px;">
            <h4 style="color:#ff503f; font-weight: 700; margin: 24px 0 10px;">
              Looks like you don’t have an account yet.
            </h4>
            <p style="margin: 0 0 16px;"><b>Register now for free.</b></p>
            <a href="{{ route('register') }}" class="btn btn-danger" style="margin-bottom: 10px;">
              Register
            </a>
            <div class="mt-2">
              <a href="{{ route('login') }}">Already have an account? Log in</a>
            </div>
          </div>

          <div class="col-md-7" style="min-height: 320px; background-image:url('{{ asset('assets/images/new_pop_up.jpg') }}'); background-size:cover; background-position:left;">
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection
