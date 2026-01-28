{{-- 2026-optimized Payment Screen (Blade) — safer, cleaner, Vite/Inertia/Ziggy-friendly --}}
@extends('layouts.talent')

@section('content')
@php
  $cart = $cart ?? null;

  $subtotal = data_get($cart, 'subtotal', 0);
  $shipping = data_get($cart, 'shipping', 0);
  $tax      = data_get($cart, 'tax', 0);
  $total    = data_get($cart, 'total', 0);

  $money = function ($v) {
    $n = is_numeric($v) ? (float) $v : 0.0;
    return number_format($n, 2, '.', ',');
  };

  // Prefer config/services.php for Stripe keys; fallback to env() for legacy compatibility
  $stripePublishableKey = config('services.stripe.key')
    ?? env('STRIPE_KEY_PK_TEST')
    ?? '';
@endphp

<style>
  /* 2026 note: move this into resources/css/app-v2.css when convenient. */
  .ts-checkout{ margin:0; padding:30px 0!important; background-color:#f3f3f3; }
  .ts-checkout .checkout-subheading{
    color:#000; font-size:20px; line-height:40px; margin:0 0 25px!important;
    font-weight:600; text-align:center; font-family:Open Sans,sans-serif;
  }
  .ts-checkout .cart_summarytext p{ font-size:14px!important; font-weight:600!important; color:gray!important; }
  .ts-checkout .cart_summary p.price{ font-size:14px!important; font-weight:500!important; color:gray!important; }
  .ts-checkout .cart_summarytext .summarytext_shift{ margin-left:40px; }
  .ts-checkout .check-side{ background:#fff; box-shadow:0 2px 6px 2px #ddd; padding:15px 20px 20px; }
  .form-w-stripe, .form-w-paypal{ background:#fff; padding:30px; box-shadow:0 1px 7px 1px #ddd; }
  .ts-checkout .tgl-btn{ margin-top:25px; border-top:1px solid #ddd; padding-top:13px; }
  .ts-checkout .tgl-btn button{
    display:block; width:100%; text-align:left; background:transparent; border:0; padding:6px 0;
  }
  .ts-checkout .tgl-btn button.active{ color:#ff0000; font-weight:600; }
  .ts-checkout h2.pwhp{ font-size:22px; font-weight:400; padding-bottom:20px; margin:0; }

  @media (max-width:769px){
    .ts-checkout .cart_summarytext .summarytext_shift{ margin-left:0!important; }
  }
</style>

<section class="wow fadeIn cover-background background-position-top top-space t-shirts-head"
         style="background-image:url('{{ asset('/assets/images/tshirt/fututure_tsirt.jpg') }}');">
  <div class="opacity-medium bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-md-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
          <h1 class="alt-font text-white font-weight-700 mb-2">CHECKOUT</h1>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="ts-checkout">
  <div class="container">
    <div class="row">

      {{-- Summary --}}
      <div class="col-md-4">
        <div class="check-side">
          <div class="checkout-sec">
            <h2 class="checkout-subheading">Cart Summary</h2>

            <div class="row justify-content-md-center">
              <div class="col-md-6 col-6 cart_summarytext">
                <p class="summarytext_shift">Subtotal</p>
                <p class="summarytext_shift">Shipping</p>
                <p class="summarytext_shift">Est. Tax</p>
                <p class="summarytext_shift">Total</p>
              </div>
              <div class="col-md-6 col-6 cart_summary">
                <p class="price">${{ $money($subtotal) }}</p>
                <p class="price">${{ $money($shipping) }}</p>
                <p class="price">${{ $money($tax) }}</p>
                <p class="price">${{ $money($total) }}</p>
              </div>
            </div>

            {{-- Toggle (no jQuery required) --}}
            <div class="tgl-btn" role="tablist" aria-label="Payment method">
              <button type="button" class="pay-toggle active" data-target="#panel-stripe" role="tab" aria-selected="true">
                Pay With Stripe
              </button>
              <button type="button" class="pay-toggle" data-target="#panel-paypal" role="tab" aria-selected="false">
                Pay With PayPal
              </button>
            </div>

          </div>
        </div>
      </div>

      {{-- Payment Panels --}}
      <div class="col-md-8">

        {{-- PayPal --}}
        <div id="panel-paypal" class="form-w-paypal" style="display:none;" role="tabpanel" aria-hidden="true">
          <h2 class="pwhp">Pay With PayPal</h2>

          <form method="POST" id="paypal-payment-form" action="{!! URL::route('paypal') !!}">
            @csrf
            <input type="hidden" name="amount" value="{{ $total }}">

            <button type="submit" class="btn btn-primary btn-lg btn-block">
              Pay Now (${{ $money($total) }})
            </button>
          </form>
        </div>

        {{-- Stripe (Legacy form-based flow) --}}
        <div id="panel-stripe" class="form-w-stripe" role="tabpanel" aria-hidden="false">
          <h2 class="pwhp">Pay With Stripe</h2>

          <form
            action="{{ url('buyer/t-shirt-stripe') }}"
            method="POST"
            id="stripe-payment-form"
            class="require-validation"
            data-cc-on-file="false"
            data-stripe-publishable-key="{{ $stripePublishableKey }}"
            novalidate
          >
            @csrf

            <div class="form-row row">
              <div class="col-12 form-group">
                <label class="control-label required" for="card-number">Card Number</label>
                <input
                  id="card-number"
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
              <div class="col-12 col-md-4 form-group">
                <label class="control-label required" for="card-cvc">CVC</label>
                <input
                  id="card-cvc"
                  autocomplete="cc-csc"
                  inputmode="numeric"
                  class="form-control card-cvc"
                  maxlength="4"
                  placeholder="ex. 311"
                  type="text"
                  name="cvc"
                >
              </div>

              <div class="col-6 col-md-4 form-group">
                <label class="control-label required" for="exp-month">Expiration Month</label>
                <input
                  id="exp-month"
                  autocomplete="cc-exp-month"
                  inputmode="numeric"
                  class="form-control card-expiry-month"
                  name="expiry_month"
                  placeholder="MM"
                  maxlength="2"
                  type="text"
                >
                <small id="expiry-month-error" class="text-danger"></small>
              </div>

              <div class="col-6 col-md-4 form-group">
                <label class="control-label required" for="exp-year">Expiration Year</label>
                <input
                  id="exp-year"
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
              <div class="col-12 error form-group hide" aria-live="polite">
                <div class="alert alert-danger">Please correct the errors and try again.</div>
              </div>
            </div>

            <div class="row">
              <div class="col-12">
                <button class="btn btn-primary btn-lg btn-block" type="submit">
                  Pay Now (${{ $money($total) }})
                </button>
              </div>
            </div>

          </form>

          {{-- Optional “success” modal (kept, but not auto-triggered here) --}}
          <div class="modal fade" id="myModal1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-body text-center">
                  <img src="{{ asset('assets/images/boom.png') }}" alt="payment processed">
                  <p>Boom! Your Payment Processed.<br>Thank You!</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-primary" data-dismiss="modal">Continue</button>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<script>
  // No jQuery: tab toggle + lightweight validation
  (function () {
    const toggles = document.querySelectorAll('.pay-toggle');
    const panels = {
      stripe: document.getElementById('panel-stripe'),
      paypal: document.getElementById('panel-paypal'),
    };

    function showPanel(targetId) {
      const showStripe = targetId === '#panel-stripe';
      panels.stripe.style.display = showStripe ? '' : 'none';
      panels.paypal.style.display = showStripe ? 'none' : '';
      panels.stripe.setAttribute('aria-hidden', showStripe ? 'false' : 'true');
      panels.paypal.setAttribute('aria-hidden', showStripe ? 'true' : 'false');

      toggles.forEach(btn => {
        const active = btn.getAttribute('data-target') === targetId;
        btn.classList.toggle('active', active);
        btn.setAttribute('aria-selected', active ? 'true' : 'false');
      });
    }

    toggles.forEach(btn => {
      btn.addEventListener('click', () => showPanel(btn.getAttribute('data-target')));
    });

    // Expiry month validation
    const expMonth = document.getElementById('exp-month');
    const expMonthErr = document.getElementById('expiry-month-error');
    if (expMonth) {
      expMonth.addEventListener('input', () => {
        expMonth.value = expMonth.value.replace(/[^0-9]/g, '').slice(0, 2);
        const v = parseInt(expMonth.value, 10);
        const bad = Number.isNaN(v) || v < 1 || v > 12;
        expMonth.classList.toggle('is-invalid', bad);
        expMonthErr.textContent = bad && expMonth.value.length ? 'Invalid month (1–12).' : '';
      });
    }
  })();
</script>
@endsection
