{{-- resources/views/buyer/billing/index.blade.php (2026 Vite+Ziggy+Inertia hybrid safe) --}}
@extends('layouts.talent')
@section('title', 'Future Starr | Buyer Dashboard')

@push('head')
{{-- Remove CDN FontAwesome; load once globally via app-v2 (recommended). Keeping icons assumes FA already available in app-v2.css --}}
<style>
  /* NOTE: move into app-v2.css when convenient */
  .account-info-section{ padding:30px 0!important; background:#fff; }
  .heading-card-dd{ font-weight:700!important; background:#ebebeb; padding:10px; }
  .master-card-dd{ display:flex; justify-content:space-between; gap:12px; }
  .master-card-dd div i{ color:#333; font-size:24px; }

  .cart-sec-new{ position:relative; border:1px solid #ccc; margin-bottom:10px; padding:10px 10px 3px 10px; }
  .cart-sec-new p{ cursor:pointer; user-select:none; margin:0; }
  .cart-sec-new p:after{
    border:2px solid grey;
    padding:1px 7px 0 7px;
    font-family:'FontAwesome';
    content:"\f068";
    float:right;
  }
  .cart-sec-new p.collapsed:after{ content:"\f067"; }

  .cart-sec-new a:after{
    content:'';
    width:100%;
    height:1px;
    background:#ccc;
    display:block;
    position:absolute;
    left:0;
    top:47px;
  }

  .foot-buttons{ display:flex; justify-content:flex-end; gap:10px; margin-top:12px; }
  button.save-btn{ border:1px solid #c9302c; padding:6px 30px; background:#fff; font-weight:600; }
  button.conti-btn{ border:1px solid #c9302c; padding:6px 30px; background:#c9302c; color:#fff; font-weight:600; }

  .wd-50-dd{ margin:0; }
  .card-num{ display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; gap:10px; }
  .wd-50-dd select{
    border:1px solid #ccc;
    border-radius:4px;
    padding:6px 12px;
    height:34px;
    box-shadow: inset 0 1px 1px rgba(0,0,0,.075);
  }

  @media (min-width:768px){
    .max-width-50{ max-width:50%; }
  }
</style>
@endpush

@section('content')
{{-- Banner --}}
<section class="wow fadeIn cover-background account-info-section-banner"
         style="background-image:url({{ asset('assets/images/account-info.png') }});">
</section>

<section class="account-info-section">
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <h1>Billing &amp; Payment</h1>

        {{-- Billing methods (static placeholder; wire to Stripe/DB later) --}}
        <div class="cart-sec">
          <p>Due Balance <b>${{ number_format((float)($dueBalance ?? 0), 2) }}</b></p>

          <p class="heading-card-dd">Billing methods</p>

          @php
            $primaryMethod = $primaryMethod ?? null;   // e.g. ['brand'=>'mastercard','last4'=>'0645','id'=>...]
            $additionalMethods = $additionalMethods ?? []; // array of methods
          @endphp

          <p>Primary</p>
          <div class="master-card-dd">
            <div style="display:-webkit-inline-box;">
              <img src="{{ asset('assets/images/cart/2.png') }}" alt="Card">
              <p style="margin-left:10px">
                {{ $primaryMethod ? ucfirst($primaryMethod['brand']).' ending in '.$primaryMethod['last4'] : 'No primary billing method' }}
              </p>
            </div>
            <div>
              <a href="{{ $primaryMethod ? route('buyer.billing.edit', $primaryMethod['id'] ?? 0) : 'javascript:void(0);' }}">
                <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          <p>Additional</p>
          @forelse($additionalMethods as $m)
            <div class="master-card-dd">
              <div style="display:-webkit-inline-box;">
                <img src="{{ asset('assets/images/cart/1.png') }}" alt="Card">
                <p style="margin-left:10px">{{ ucfirst($m['brand'] ?? 'Card') }} ending in {{ $m['last4'] ?? '----' }}</p>
              </div>
              <div>
                <a href="{{ route('buyer.billing.edit', $m['id'] ?? 0) }}">
                  <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                </a>
              </div>
            </div>
          @empty
            <p class="text-muted" style="margin-top:6px;">No additional billing methods.</p>
          @endforelse
        </div>

        {{-- Add billing method (UI only; real tokenization must be Stripe-side) --}}
        <form method="POST" action="{{ route('buyer.billing.store') }}" id="billing-method-form" autocomplete="off">
          @csrf

          <div class="cart-sec" style="padding:20px 20px 10px 20px;">
            <p class="heading-card-dd">Add a billing method</p>

            {{-- Bank --}}
            <div class="cart-sec-new">
              <p data-toggle="collapse" href="#collapseBank" role="button" aria-expanded="false" aria-controls="collapseBank" class="collapsed">
                <a class="btn-billing-method">
                  <input type="radio" name="payment_method" value="bank" style="width:auto;">
                  Bank account
                </a>
              </p>

              <div class="collapse" id="collapseBank">
                <div class="card-body">
                  <div class="form-row row">
                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label">Account Holder</label>
                      <input class="form-control" name="bank[account_holder]" type="text">
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label">Account Type</label>
                      <select name="bank[account_type]" class="form-control">
                        <option value="">Select</option>
                        <option value="checking">Checking</option>
                        <option value="savings">Savings</option>
                      </select>
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label">Routing Number</label>
                      <input class="form-control" name="bank[routing_number]" type="text" inputmode="numeric">
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label">Account Number</label>
                      <input class="form-control" name="bank[account_number]" type="text" inputmode="numeric">
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label">Note: Your payment information is stored securely</label>
                      <img src="{{ asset('assets/images/card-format.png') }}" alt="Payment info">
                    </div>
                  </div>
                </div>
              </div>
            </div>

            {{-- Card --}}
            <div class="cart-sec-new">
              <p data-toggle="collapse" href="#collapseCard" role="button" aria-expanded="false" aria-controls="collapseCard" class="collapsed">
                <a class="btn-billing-method">
                  <input type="radio" name="payment_method" value="card" style="width:auto;">
                  Payment Card
                </a>
              </p>

              <div class="collapse" id="collapseCard">
                <div class="card-body max-width-50">
                  <div class="form-row row">
                    <div class="col-xs-12 col-md-12 form-group wd-50-dd">
                      <div class="card-num">
                        <div><label class="control-label required">Card Number</label></div>
                        <div>
                          <img src="{{ asset('assets/images/discover.png') }}" alt="Discover">
                          <img src="{{ asset('assets/images/amex.png') }}" alt="AmEx">
                          <img src="{{ asset('assets/images/mastercard.png') }}" alt="Mastercard">
                          <img src="{{ asset('assets/images/visa.png') }}" alt="Visa">
                        </div>
                      </div>
                      <input class="form-control" name="card[number]" type="text" inputmode="numeric" placeholder="•••• •••• •••• ••••">
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label required">First Name</label>
                      <input class="form-control" name="card[first_name]" type="text" placeholder="First Name">
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label required">Last Name</label>
                      <input class="form-control" name="card[last_name]" type="text" placeholder="Last Name">
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label required">Expiration (MM/YY)</label>
                      <input class="form-control" name="card[exp]" type="text" inputmode="numeric" placeholder="MM/YY">
                    </div>

                    <div class="col-xs-12 col-md-6 form-group wd-50-dd">
                      <label class="control-label required">Card Security Code</label>
                      <input class="form-control" name="card[cvc]" type="text" inputmode="numeric" placeholder="CVC">
                    </div>

                    {{-- IMPORTANT:
                       In production you should NOT post raw card/bank details to Laravel.
                       Use Stripe Elements/Checkout to tokenize in-browser, then post token/payment_method_id only. --}}
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="foot-buttons">
            <button type="submit" class="save-btn">Save</button>
            <a href="{{ route('buyer.dashboard') }}" class="conti-btn" style="display:inline-flex; align-items:center;">Continue</a>
          </div>
        </form>

      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
/**
 * 2026 stabilization:
 * - No CDN includes; avoid runtime drift.
 * - No @vite here; layouts.talent must load app-v2.
 * - This form is UI-only unless you implement Stripe tokenization.
 *
 * Small UX: auto-open the correct collapse on radio change.
 */
(function () {
  const form = document.getElementById('billing-method-form');
  if (!form) return;

  const bankRadio = form.querySelector('input[type="radio"][name="payment_method"][value="bank"]');
  const cardRadio = form.querySelector('input[type="radio"][name="payment_method"][value="card"]');

  function toggle(method) {
    // Bootstrap collapse requires its JS (already assumed globally for legacy)
    const bank = document.getElementById('collapseBank');
    const card = document.getElementById('collapseCard');
    if (!bank || !card) return;

    if (method === 'bank') {
      if (window.jQuery && window.jQuery(bank).collapse) { window.jQuery(bank).collapse('show'); window.jQuery(card).collapse('hide'); }
    } else if (method === 'card') {
      if (window.jQuery && window.jQuery(card).collapse) { window.jQuery(card).collapse('show'); window.jQuery(bank).collapse('hide'); }
    }
  }

  if (bankRadio) bankRadio.addEventListener('change', () => toggle('bank'));
  if (cardRadio) cardRadio.addEventListener('change', () => toggle('card'));
})();
</script>
@endpush

{{-- REQUIRED in layouts.talent.blade.php (ONLY place @vite should exist):
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
