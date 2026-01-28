@extends('layouts.talent')

@section('title', 'Payment Failed | FutureStarr')

@section('content')
@vite([
  'resources/css/pages/payment-failed.css',
  'resources/js/pages/payment-failed.js'
])

<section class="fs-payment-failed">
  <div class="container fs-card">
    <div class="row">
      <div class="col-sm-12 fs-banner">
        <img
          class="fs-banner-img"
          src="{{ asset('assets/images/cart/talentmall-payment-error.png') }}"
          alt="Payment failed"
          loading="eager"
          decoding="async"
        >
      </div>

      <div class="col-sm-12 fs-body">
        <div class="fs-body-inner">
          <h1 class="fs-title">Oops!</h1>
          <p class="fs-text">Your payment has failed. Please try again.</p>

          <div class="fs-actions">
            <a class="btn btn-danger" href="{{ url()->previous() }}">Try Again</a>
            <a class="btn btn-default" href="{{ url('/') }}">Back to Home</a>

            @guest
              <button class="btn btn-outline-dark" type="button" data-toggle="modal" data-target="#register_my_model">
                Register Free
              </button>
            @endguest
          </div>

          <div class="fs-logo">
            <img
              src="{{ asset('assets/images/flo.png') }}"
              width="350"
              alt="FutureStarr"
              loading="lazy"
              decoding="async"
            >
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

@guest
  {{-- Single modal only (duplicate removed). Keep Bootstrap markup. --}}
  <div class="modal modal-m fade" id="register_my_model" tabindex="-1" role="dialog" aria-labelledby="registerTitle" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

        <div class="modal-header mob-cls" style="padding:5px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
        </div>

        <div class="modal-body" style="position: relative; padding-top: 0; padding-left: 15px; padding-right: 15px; padding-bottom: 0;">
          <div class="row">

            <div class="col-sm-5 text-center login-back" style="background-color:#fff;">
              <h4 id="registerTitle" style="color:#ff503f;font-weight: 600;margin: 54px 0 0 0;">
                Looks like you have not signed up for FutureStarr.
              </h4>

              <p style="margin: 34px 0 0 0; text-align: center;"><b>No worries — click Register and sign up FREE.</b></p>

              <a href="{{ route('register') }}" class="btn btn-danger" style="margin-bottom: 30px;">
                Register
              </a>
            </div>

            <div
              class="col-sm-7 text-center login-back-img"
              style="height:auto;background-image:url('{{ asset('assets/images/new_pop_up.jpg') }}');background-size:cover;background-position:left;"
            >
              <button type="button" class="close desk-cls" data-dismiss="modal" aria-label="Close">&times;</button>
              <br><br><br><br><br><br>
              <br><br><br><br><br><br>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>
@endguest
@endsection
