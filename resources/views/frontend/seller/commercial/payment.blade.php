@extends('layouts.talent')

@section('title', 'Checkout | FutureStarr')

@section('content')
@php
  // Defensive: prevent view errors if controller misses data
  $planId    = $plan->id ?? null;
  $planName  = $plan->plan_name ?? 'Plan';
  $planPrice = $plan->price ?? '0.00';

  // IMPORTANT: do NOT use env() in Blade. Use config/services.php
  $stripeKey = config('services.stripe.key'); // set this
@endphp

@vite([
  'resources/css/pages/commercial-ads-checkout.css',
  'resources/js/pages/commercial-ads-checkout.js'
])

<section class="wow fadeIn cover-background background-position-top top-space t-shirts-head"
  style="background-image: url({{ asset('/assets/images/tshirt/fututure_tsirt.jpg') }});">
  <div class="opacity-medium bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
          <h1 class="alt-font text-white font-weight-700 mb-2">CHECKOUT</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="ts-checkout fs-checkout">
  <div class="container">
    <div class="row">
      {{-- Left: Plan Summary --}}
      <div class="col-md-4">
        <aside class="check-side fs-card">
          <div class="checkout-sec">
            <h2 class="checkout-subheading">Select Plan</h2>

            <div class="row justify-content-md-center">
              <div class="col-md-6 col-6 cart_summarytext">
                <p class="summarytext_shift">Plan Name</p>
                <p class="summarytext_shift">Plan Price</p>
              </div>

              <div class="col-md-6 col-6 cart_summary">
                <p class="price">{{ $planName }}</p>
                <p class="price">${{ $planPrice }}</p>
              </div>
            </div>

            <nav class="tgl-btn" aria-label="Payment method">
              <button type="button" class="fs-pay-toggle is-active" data-pay="stripe">
                Pay With Stripe
              </button>
              <button type="button" class="fs-pay-toggle" data-pay="paypal">
                Pay With PayPal
              </button>
            </nav>
          </div>
        </aside>
      </div>

      {{-- Right: Payment --}}
      <div class="col-md-8">
        {{-- PayPal (disabled message) --}}
        <div class="form-w-paypal fs-card" data-pane="paypal" hidden>
          <h2 class="pwhp" style="text-align:center;">Pay With PayPal</h2>
          <h3 class="sorry-paypal">Sorry, PayPal is not available at the moment.</h3>
        </div>

        {{-- Stripe --}}
        <div class="form-w-stripe fs-card" data-pane="stripe">
          <h2 class="pwhp">Pay With Stripe</h2>

          @if(!$planId)
            <div class="alert alert-danger" role="alert">
              Missing plan details. Please go back and select a plan again.
            </div>
          @elseif(empty($stripeKey))
            <div class="alert alert-danger" role="alert">
              Stripe is not configured. Please contact support.
            </div>
          @else
            <form
              action="{{ url('seller/commercial-ads/stripe-payment') }}"
              method="POST"
              id="payment-form"
              class="require-validation"
              data-stripe-publishable-key="{{ $stripeKey }}"
              novalidate
            >
              @csrf
              <input type="hidden" name="plan_id" value="{{ Crypt::encryptString($planId) }}">

              <div class="form-row row">
                <div class="col-xs-12 form-group">
                  <label class="control-label required" for="card_number">Card Number</label>
                  <input
                    id="card_number"
                    autocomplete="cc-number"
                    inputmode="numeric"
                    class="form-control card-number"
                    name="card_number"
                    maxlength="19"
                    type="text"
                    placeholder="1234 1234 1234 1234"
                    aria-label="Credit or debit card number"
                  >
                </div>
              </div>

              <div class="form-row row">
                <div class="col-xs-12 col-md-4 form-group">
                  <label class="control-label required" for="cvc">CVC</label>
                  <input
                    id="cvc"
                    autocomplete="cc-csc"
                    inputmode="numeric"
                    class="form-control card-cvc"
                    maxlength="4"
                    placeholder="ex. 311"
                    type="text"
                    name="cvc"
                  >
                </div>

                <div class="col-xs-12 col-md-4 form-group">
                  <label class="control-label required" for="expiry_month">Expiration Month</label>
                  <input
                    id="expiry_month"
                    autocomplete="cc-exp-month"
                    inputmode="numeric"
                    class="form-control card-expiry-month"
                    name="expiry_month"
                    placeholder="MM"
                    maxlength="2"
                    type="text"
                  >
                </div>

                <div class="col-xs-12 col-md-4 form-group">
                  <label class="control-label required" for="expiry_year">Expiration Year</label>
                  <input
                    id="expiry_year"
                    autocomplete="cc-exp-year"
                    inputmode="numeric"
                    class="form-control card-expiry-year"
                    name="expiry_year"
                    placeholder="YY"
                    maxlength="2"
                    type="text"
                  >
                </div>
              </div>

              <div class="form-row row">
                <div class="col-md-12 error form-group hide" role="alert" aria-live="polite">
                  <div class="alert-danger alert">
                    Please correct the errors and try again.
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-xs-12">
                  <button class="btn btn-primary btn-lg btn-block" type="submit" data-action="stripe-submit">
                    Pay Now ${{ $planPrice }}
                  </button>
                </div>
              </div>
            </form>

            {{-- Success modal (kept, but do not auto-trigger from Blade) --}}
            <div class="modal fade" id="myModal1" role="dialog" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-body" style="text-align:center;">
                    <img src="{{ asset('assets/images/boom.png') }}" alt="Payment success">
                    <p>Boom! Your payment processed.<br>Thank you!</p>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn-continue" data-dismiss="modal">Continue</button>
                  </div>
                </div>
              </div>
            </div>
          @endif
        </div>

      </div>
    </div>
  </div>
</section>
@endsection
