@extends('layouts.talent')

@section('title', 'Thank You | FutureStarr')

@section('content')
@vite([
  'resources/css/pages/thank-you.css',
  'resources/js/pages/thank-you.js'
])

<section class="fs-thankyou">
  <div class="container fs-card">
    <div class="row">
      <div class="col-sm-12 fs-banner">
        <img
          class="fs-banner-img"
          src="{{ asset('assets/images/thankyoubg.png') }}"
          alt="Thank you"
          loading="eager"
          decoding="async"
        >
      </div>

      <div class="col-sm-12 fs-body">
        <div class="fs-body-inner">
          <h1 class="fs-title">Thank You For Your Purchase</h1>
          <p class="fs-text">Log in to your account and download your item immediately.</p>

          <div class="fs-actions">
            @auth
              {{-- Adjust route if your downloads page differs --}}
              <a class="btn btn-danger" href="{{ route('buyer.my-orders', [], false) ?? url('/buyer/my-orders') }}">
                Go to Downloads
              </a>
              <a class="btn btn-default" href="{{ url('/') }}">Back to Home</a>
            @else
              <a class="btn btn-danger" href="{{ route('login') }}">Log In</a>
              <button
                class="btn btn-outline-dark"
                type="button"
                data-toggle="modal"
                data-target="#register_my_model"
              >
                Register Free
              </button>
            @endauth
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
  {{-- Keep ONE modal only (duplicate removed). --}}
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
              <p style="margin: 34px 0 0 0; text-align: center;"><b>No worries—click Register and sign up FREE.</b></p>

              {{-- FIX: remove Angular routerLink / (click). Use Laravel route. --}}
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
