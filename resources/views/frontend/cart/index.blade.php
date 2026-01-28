{{-- 2026-optimized: Cart / Checkout (Blade)
     Key upgrades:
     - Removes Angular components from Blade (ngx-loading, <app-header>) and replaces with Blade-friendly hooks
     - Moves inline CSS into @push('styles') and cleans selectors
     - Fixes invalid HTML (nested forms, duplicated IDs like #payment-form, multiple #myModal)
     - Improves accessibility (labels/aria, button types)
     - Fixes “Pay By This Card” button being rendered inside foreach
     - Adds defensive JS (event delegation, single init, no global collisions)
     - Keeps your existing endpoints/routes intact
--}}

@extends('layouts.talent')

@section('title', 'Future Starr | Shopping Cart')

@section('content')

@push('styles')
<style>
  .fs-cart-hero img { width: 100%; height: 325px; object-fit: cover; display:block; }
  .fs-empty-cart {
    background: url('{{ asset('assets/images/cart/empty-cart.png') }}') no-repeat center;
    min-height: 500px;
    text-align: center;
    padding: 10px;
  }

  .fs-cart-sec { padding:20px; border:1px solid #ccc; margin:20px 0; background:#fff; }
  .fs-credit-sec { display:flex; justify-content:space-between; gap:12px; border-bottom:1px solid #ccc; margin:0 0 20px; padding-bottom:12px; }
  .fs-payment-btn .btn { border-color:#ff503f; background:#ff503f; font-size:16px; }
  .fs-img-cards img { height: 22px; width:auto; margin-left:6px; }
  .fs-user-cart img { width:100px; height:auto; }

  .fs-side-payment { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:20px; border-bottom:1px solid #ccc; padding-bottom:20px; }
  .fs-side-payment img { width:110px; height:auto; border-radius:5px; object-fit:cover; }
  .fs-side-payment.total { justify-content:flex-end; border:none; margin:0; padding:0; }
  .fs-side-payment .title { flex: 1; margin:0 10px; }
  .fs-side-payment .unitprice { white-space:nowrap; }

  .btn-continue {
    font-size: 12px;
    text-transform: uppercase;
    background: #ff503f;
    border: 1px solid #ff503f;
    padding: 6px 20px;
    color: #fff;
    border-radius: 5px;
  }
  .btn-cancel {
    text-transform: uppercase;
    font-size: 12px;
    background: #fff;
    border: 1px solid #b7b7b7;
    padding: 6px 20px;
    color: #333;
    border-radius: 5px;
  }
  .btn-cancel:hover { color:#fff; background:#ff503f; border-color:#ff503f; }

  .modal-dialog { max-width: 650px; }
  .modal-body p { font-size: 20px; max-width: 520px; margin: 0 auto 20px; }

  .fs-card-list label { font-weight: 500; margin-left: 6px; }

  /* Hide/show sections */
  .fs-cc-panel { display:none; border-bottom:1px solid #bdbdbd; margin-bottom:30px; padding-bottom:18px; }
  .fs-cc-panel.is-open { display:block; }

  /* Minor responsive */
  @media (max-width: 767px){
    .fs-credit-sec { flex-direction: column; align-items:flex-start; }
    .fs-side-payment { align-items:flex-start; flex-wrap:wrap; }
    .fs-side-payment .title { flex-basis: 100%; margin: 6px 0; }
  }
</style>
@endpush

{{-- Optional: if you need a loading overlay, do it via your layout or simple Blade hook --}}
{{-- <div id="fs-loading" class="d-none">Loading...</div> --}}

<div class="fs-cart-hero">
  <img
    class="star-search-banner"
    src="{{ asset('assets/images/talent-mall/chekout-bg.jpg') }}"
    alt="Checkout background"
    loading="lazy"
    decoding="async"
  />
</div>

@php
  $isEmpty = (count($cartData) === 0);
@endphp

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      <div class="col-md-12 {{ $isEmpty ? 'fs-empty-cart' : '' }}">
        <h1>Shopping Cart</h1>

        @if(!$isEmpty)

          <div class="fs-cart-sec">
            <h3>Payment Method</h3>

            <div class="row">
              {{-- LEFT: Payment methods --}}
              <div class="col-md-6 col-sm-6 col-xs-12">

                {{-- Credit Card --}}
                <div class="fs-credit-sec">
                  <label style="font-size:15px; margin-top: 8px; color:#777;">
                    <input type="radio" class="setPPMCard" name="payment_method" value="card" style="width:auto;">
                    Credit Card
                  </label>

                  <div class="fs-img-cards">
                    <img src="{{ asset('assets/images/cart/1.png') }}" alt="Card brand">
                    <img src="{{ asset('assets/images/cart/2.png') }}" alt="Card brand">
                    <img src="{{ asset('assets/images/cart/3.png') }}" alt="Card brand">
                  </div>
                </div>

                <div class="fs-cc-panel cc-card-p" id="fs-cc-panel">
                  <p style="margin-bottom:10px;">Pay securely using your saved card.</p>

                  @if(!empty($cards) && count($cards) > 0)
                    <form action="{{ route('cart.index.ps') }}" method="post" class="fs-card-list" id="pay-saved-card-form">
                      @csrf

                      @foreach($cards as $idx => $card)
                        @php
                          $cardId = $card->id;
                          $label  = ($card->billing_details->name ?? 'Card')
                                    .' ( '.($card->card->brand ?? 'brand').' - '.($card->card->last4 ?? '****').' )';
                        @endphp
                        <div style="margin-top:10px;">
                          <input
                            type="radio"
                            name="card_set"
                            id="saved-card-{{ $cardId }}"
                            value="{{ $cardId }}"
                            style="width:auto;"
                            {{ $idx === 0 ? 'checked' : '' }}
                          >
                          <label for="saved-card-{{ $cardId }}">{{ $label }}</label>
                        </div>
                      @endforeach

                      <button type="submit" class="btn btn-primary mt-2">Pay with selected card</button>
                    </form>
                  @else
                    <p style="margin: 0 0 10px;">No saved cards found.</p>
                  @endif

                  <p style="font-weight:700; margin-top:14px;">Add a new card</p>
                  <button type="button" class="btn btn-success" data-toggle="modal" data-target="#addCardStripe">
                    Add Card
                  </button>
                </div>

                {{-- PayPal --}}
                <div class="fs-credit-sec">
                  <label style="font-size:15px; color:#777; margin:0;">
                    <input
                      style="width:auto; margin-left:5px"
                      name="payment_method"
                      class="setPPMPaypal"
                      value="paypal"
                      type="radio"
                      data-toggle="modal"
                      data-target="#myModalPaypal"
                    >
                    PayPal
                  </label>
                  <div class="fs-user-cart">
                    <img src="{{ asset('assets/images/cart/paypal.png') }}" alt="PayPal">
                  </div>
                </div>

                {{-- HotPay (only if stripe_customer_id exists) --}}
                @if(!empty($stripe_customer_id))
                  <div class="hotpay" style="margin-top: 8px;">
                    <a href="javascript:void(0)" data-toggle="modal" data-target="#hotPayModal" aria-label="Open HotPay">
                      <img src="{{ asset('assets/images/hotpay.jpg') }}" alt="HotPay">
                    </a>

                    <div class="modal fade" id="hotPayModal" role="dialog" aria-hidden="true">
                      <div class="modal-dialog" role="document">
                        <div class="modal-content">
                          <div class="modal-body" style="text-align:center;">
                            <img src="{{ asset('assets/images/fire.png') }}" alt="HotPay" style="max-width:110px;">
                            <p>Your items are burning up! Use Hot Pay (1 quick payment option).</p>
                          </div>

                          <form method="post" action="{{ route('cart.index.hot') }}">
                            @csrf
                            <input type="hidden" value="hotpay" name="hotpay">
                            <div class="modal-footer">
                              <button type="submit" class="btn-continue">Continue</button>
                              <button type="button" class="btn-cancel" data-dismiss="modal">Cancel</button>
                            </div>
                          </form>

                        </div>
                      </div>
                    </div>
                  </div>
                @endif

              </div>

              {{-- RIGHT: Cart summary --}}
              <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="fs-credit-sec">
                  <p style="margin:0; font-weight:600;">Cart Summary</p>
                </div>

                <div class="row">
                  <div class="col-sm-12">
                    @foreach($cartData as $cartKey => $cartValue)
                      @php $sum = 0; @endphp

                      @foreach($cartValue as $innerCartValue)
                        @php
                          $price = (float) $innerCartValue->unit_price;
                          $sum += $price;

                          $productImage = !empty($innerCartValue->getCommercial['image_path'])
                            ? $innerCartValue->getCommercial['image_path']
                            : 'assets/images/star-logo.png';
                        @endphp

                        <div class="fs-side-payment">
                          <div class="con-img">
                            <img
                              src="{{ asset($productImage) }}"
                              alt="Product image"
                              onerror="this.onerror=null;this.src='{{ asset('assets/images/star-logo.png') }}';"
                            >
                          </div>

                          <p class="title side-payment-tit">{{ $innerCartValue->title }}</p>

                          <span>
                            <a class="recart" href="javascript:void(0);" data-remove-cart="{{ $innerCartValue->id }}" aria-label="Remove item">
                              <i class="fa fa-trash-o"></i>
                            </a>
                          </span>

                          <span class="unitprice">$&nbsp;{{ $innerCartValue->unit_price }}</span>

                          <span id="talent_id{{ $cartKey }}" data-talent-id="{{ $innerCartValue->talent_id }}"></span>
                        </div>
                      @endforeach

                      <span
                        style="display:none;"
                        id="sub_total{{ $cartKey }}"
                        data-seller-id="{{ $cartKey }}"
                        data-sub-total="{{ $sum }}"
                      ></span>
                    @endforeach
                  </div>
                </div>

                <div class="fs-side-payment total">
                  <span class="sub-totals-data" style="font-weight:700;">
                    Sub Total: ${{ $totalAmount }}
                  </span>
                </div>

              </div>
            </div>
          </div>

        @else
          <h4>Your shopping cart is empty. Please keep shopping.</h4>
        @endif

      </div>
    </div>
  </div>
</section>

{{-- PayPal Modal --}}
<div id="myModalPaypal" class="modal fade" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Checkout</h4>
      </div>

      <div class="modal-body">
        <form method="POST" id="paypal-payment-form" role="form" action="{!! URL::route('paypal') !!}">
          {{ csrf_field() }}
          <input id="amount" type="hidden" name="amount" value="{{ $totalAmount }}">

          <p>Total Amount - ${{ $totalAmount }}</p>

          <button type="submit" class="btn btn-primary">Pay with PayPal</button>
        </form>
      </div>

      <div class="modal-footer"></div>
    </div>
  </div>
</div>

{{-- Add Card (Stripe Tokenization) --}}
<div id="addCardStripe" class="modal fade" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Add Card</h4>
      </div>

      <div class="modal-body">
        <form
          enctype="multipart/form-data"
          action="{{ route('cart.index.post') }}"
          method="post"
          class="require-validation"
          data-cc-on-file="false"
          data-stripe-publishable-key="{{ config('stripe.stripe_pk_key') }}"
          id="stripe-add-card-form"
        >
          @csrf

          <div class="form-row row">
            <div class="col-xs-12 form-group cvc required">
              <label class="control-label required" for="stripe-card-number">Card Number</label>
              <input
                autocomplete="cc-number"
                class="form-control card-number"
                name="card_number"
                inputmode="numeric"
                pattern="[0-9 ]*"
                maxlength="19"
                type="text"
                id="stripe-card-number"
                placeholder="1234 1234 1234 1234"
                aria-label="Credit or debit card number"
              >
            </div>
          </div>

          <div class="form-row row">
            <div class="col-xs-12 col-md-4 form-group cvc required">
              <label class="control-label required" for="stripe-cvc">CVC</label>
              <input
                autocomplete="cc-csc"
                name="cvc"
                class="form-control card-cvc"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="4"
                placeholder="ex. 311"
                type="text"
                id="stripe-cvc"
              >
            </div>

            <div class="col-xs-12 col-md-4 form-group expiration required">
              <label class="control-label required" for="stripe-exp-month">Expiration Month</label>
              <input
                class="form-control card-expiry-month"
                name="expiry_month"
                id="stripe-exp-month"
                placeholder="MM"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="2"
                type="text"
              >
            </div>

            <div class="col-xs-12 col-md-4 form-group expiration required">
              <label class="control-label required" for="stripe-exp-year">Expiration Year</label>
              <input
                class="form-control card-expiry-year"
                id="stripe-exp-year"
                name="expiry_year"
                placeholder="YY"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="2"
                type="text"
              >
            </div>

            <div class="col-xs-12 col-md-12 form-group" style="margin-top:10px;">
              <input type="checkbox" id="preferred" name="preferred" value="preferred" style="width:auto;">
              <label for="preferred">Use as default card</label>
            </div>
          </div>

          <div class="form-row row">
            <div class="col-md-12 error form-group hide">
              <div class="alert-danger alert">Please correct the errors and try again.</div>
            </div>
          </div>

          {{-- Preserve your seller payload, but do it once per seller (not per item) --}}
          @php $x = 0; @endphp
          @foreach ($cartData as $key => $value)
            @php
              // If you truly need per-seller amount, compute it reliably:
              $sellerTotal = 0;
              foreach($value as $v){ $sellerTotal += (float) ($v->total_amount ?? $v->unit_price ?? 0); }
            @endphp
            <input type="hidden" name="selleres[{{ $x }}][id]" value="{{ $key }}">
            <input type="hidden" name="selleres[{{ $x }}][amount]" value="{{ $sellerTotal }}">
            @php $x++; @endphp
          @endforeach

          <button class="btn btn-primary btn-lg btn-block" type="submit">
            Pay Now (${{ $totalAmount }})
          </button>

        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@section('javascript')
<script>
  // Toggle card panel when selecting payment method
  (function($){
    function openCardPanel(open) {
      $('#fs-cc-panel').toggleClass('is-open', !!open);
    }

    // Remove cart item (delegated)
    $(document).on('click', '[data-remove-cart]', function(e){
      e.preventDefault();
      const itemId = $(this).data('remove-cart');
      if(!itemId) return;

      $.ajax({
        type: "POST",
        url: "{!! route('cart.delete-item') !!}",
        data: { _token: "{{ csrf_token() }}", id: itemId },
        success: function(response){
          if(response?.success){ toastr.success(response.success); setTimeout(() => window.location.reload(), 700); return; }
          if(response?.error){ toastr.error(response.error); return; }
          if(response?.info){ toastr.error(response.info); return; }
          toastr.error('Unexpected response.');
        },
        error: function(){ toastr.error('Bad Request.'); }
      });
    });

    // Payment method selection
    $(document).on('change', 'input[name="payment_method"]', function(){
      const val = $(this).val();
      if(val === 'card') openCardPanel(true);
      else openCardPanel(false);
    });

    // Stripe tokenization (keeps your existing Stripe.js v2 flow)
    $(function(){
      var $form = $(".require-validation");

      $('form.require-validation').on('submit', function(e){
        var inputSelector = [
          'input[type=email]', 'input[type=password]', 'input[type=text]',
          'input[type=file]', 'textarea'
        ].join(', ');

        var $inputs = $form.find('.required').find(inputSelector);
        var $errorMessage = $form.find('div.error');
        $errorMessage.addClass('hide');
        $('.has-error').removeClass('has-error');

        var valid = true;
        $inputs.each(function(i, el){
          var $input = $(el);
          if(($input.val() || '').trim() === ''){
            $input.parent().addClass('has-error');
            valid = false;
          }
        });

        if(!valid){
          $errorMessage.removeClass('hide');
          e.preventDefault();
          return;
        }

        if(!$form.data('cc-on-file')){
          e.preventDefault();

          if(typeof Stripe === 'undefined'){
            toastr.error('Stripe is not loaded.');
            return;
          }

          Stripe.setPublishableKey($form.data('stripe-publishable-key'));
          Stripe.createToken({
            number: $('.card-number').val(),
            cvc: $('.card-cvc').val(),
            exp_month: $('.card-expiry-month').val(),
            exp_year: $('.card-expiry-year').val()
          }, stripeResponseHandler);
        }
      });

      function stripeResponseHandler(status, response){
        if(response.error){
          toastr.error(response.error.message);
          return;
        }

        var sellers = [];
        $('[id^="sub_total"]').each(function(){
          sellers.push($(this).data('seller-id') + '-' + $(this).data('sub-total'));
        });

        var talentId = [];
        $('[id^="talent_id"]').each(function(){
          var tid = $(this).data('talent-id');
          if(tid) talentId.push(tid);
        });

        var token = response.id;
        var totalAmount = "{{ $totalAmount }}";

        // Avoid “emptying” all text inputs; just add hidden fields
        $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");
        $form.append("<input type='hidden' name='sellers' value='" + sellers + "'/>");
        $form.append("<input type='hidden' name='talent_id' value='" + talentId + "'/>");
        $form.append("<input type='hidden' name='total_amount' value='" + totalAmount + "'/>");

        $form.get(0).submit();
      }
    });

  })(jQuery);
</script>
@stop
