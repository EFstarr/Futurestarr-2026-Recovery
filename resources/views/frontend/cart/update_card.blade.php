{{-- 2026-optimized: Update Card (Blade)
     Fixes / upgrades:
     - Removes Angular-only tags (<ngx-loading>, <app-header>) from Blade; uses Blade-friendly hooks
     - Moves CSS into @push('styles'); cleans and namespaces selectors
     - Fixes validation selector bug (.required was on label only); now uses required inputs + robust checks
     - Avoids wiping all text inputs ($form.find('input[type=text]').empty()) which breaks submit
     - Removes irrelevant sellers/talentId logic (belongs to cart checkout, not update-card)
     - Adds basic input constraints (autocomplete hints, inputmode/pattern)
     - Prevents double-submit + shows loading state
     - Keeps Stripe.js v2 tokenization flow for minimal backend impact (recommended upgrade: Elements/SetupIntents)
--}}

@extends('layouts.talent')

@section('title', 'Future Starr | Update Card')

@section('content')

@push('styles')
<style>
  .fs-card-hero img{ width:100%; height:325px; object-fit:cover; display:block; }
  .fs-cart-sec{ padding:20px; border:1px solid #ccc; margin:20px 0; background:#fff; }
  .fs-credit-sec{ display:flex; justify-content:space-between; border-bottom:1px solid #ccc; margin:0 0 20px; padding-bottom:12px; }
  .fs-card-panel{ max-width: 520px; }

  .fs-btn{ font-size:14px; }
  .fs-btn-primary{ background:#ff503f; border-color:#ff503f; color:#fff; }
  .fs-btn-outline{ background:#fff; border:1px solid #b7b7b7; color:#333; }
  .fs-btn-outline:hover{ background:#ff503f; border-color:#ff503f; color:#fff; }

  .fs-hidden{ display:none; }

  .fs-form-error{ display:none; margin-top:10px; }
  .fs-form-error.is-open{ display:block; }

  .fs-loading{ opacity: .7; pointer-events:none; }
</style>
@endpush

<div class="fs-card-hero">
  <img
    class="star-search-banner"
    src="{{ asset('assets/images/talent-mall/chekout-bg.jpg') }}"
    alt="Checkout background"
    loading="lazy"
    decoding="async"
  />
</div>

<section class="buyer-con-section">
  <div class="container">
    <div class="row">
      <div class="col-md-12 col-sm-12 col-xs-12">
        <h1>Update Card</h1>

        <div class="fs-cart-sec">
          <div class="row">
            <div class="col-md-6 col-sm-6 col-xs-12 fs-card-panel">

              {{-- UPDATE FORM --}}
              <div class="card-body inner fs-hidden" id="update_card_form">
                <form
                  role="form"
                  action="{{ route('update.card.post') }}"
                  method="post"
                  class="require-validation"
                  data-cc-on-file="false"
                  data-stripe-publishable-key="{{ env('STRIPE_KEY_PK_LIVE') }}"
                  id="stripe-update-card-form"
                >
                  @csrf

                  <div class="form-row row">
                    <div class="col-xs-12 form-group">
                      <label class="control-label" for="card_number">Card Number</label>
                      <input
                        id="card_number"
                        name="card_number"
                        autocomplete="cc-number"
                        class="form-control card-number"
                        inputmode="numeric"
                        pattern="[0-9 ]*"
                        maxlength="19"
                        type="text"
                        placeholder="1234 1234 1234 1234"
                        aria-label="Credit or debit card number"
                        required
                      >
                    </div>
                  </div>

                  <div class="form-row row">
                    <div class="col-xs-12 col-md-4 form-group">
                      <label class="control-label" for="card_cvc">CVC</label>
                      <input
                        id="card_cvc"
                        autocomplete="cc-csc"
                        class="form-control card-cvc"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="4"
                        placeholder="ex. 311"
                        type="text"
                        required
                      >
                    </div>

                    <div class="col-xs-12 col-md-4 form-group">
                      <label class="control-label" for="card_exp_month">Expiration Month</label>
                      <input
                        id="card_exp_month"
                        class="form-control card-expiry-month"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="2"
                        placeholder="MM"
                        type="text"
                        required
                      >
                    </div>

                    <div class="col-xs-12 col-md-4 form-group">
                      <label class="control-label" for="card_exp_year">Expiration Year</label>
                      <input
                        id="card_exp_year"
                        class="form-control card-expiry-year"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="2"
                        placeholder="YY"
                        type="text"
                        required
                      >
                    </div>
                  </div>

                  <div class="fs-form-error alert alert-danger" id="fs-form-error">
                    Please correct the highlighted fields and try again.
                  </div>

                  <div class="row">
                    <div class="col-xs-12">
                      <button class="btn btn-md btn-block fs-btn fs-btn-primary" type="submit" id="btn_update_card">
                        Update Card
                      </button>
                      <button class="btn btn-md btn-block fs-btn fs-btn-outline" id="cancel" type="button">
                        Cancel
                      </button>
                    </div>
                  </div>
                </form>
              </div>

              {{-- VIEW MODE --}}
              <div class="card-body inner" id="view_card">
                <div class="form-row row">
                  <div class="col-xs-12 form-group">
                    <label class="control-label">Card Number</label>
                    <input
                      disabled
                      class="form-control"
                      type="text"
                      value="**** **** **** {{ $last4 ? $last4 : '****' }}"
                      aria-label="Saved card last four"
                    >
                  </div>
                </div>

                @if(!empty($last4))
                  <div class="row">
                    <div class="col-xs-12">
                      <button class="btn btn-primary btn-md btn-block fs-btn fs-btn-primary" type="button" id="update_card">
                        Update Card
                      </button>
                    </div>
                  </div>
                @endif
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>

@endsection

@section('javascript')
<script>
  (function($){
    const $view = $('#view_card');
    const $formWrap = $('#update_card_form');
    const $form = $('#stripe-update-card-form');
    const $error = $('#fs-form-error');
    const $submitBtn = $('#btn_update_card');

    function showForm(show){
      if(show){
        $view.hide();
        $formWrap.show();
      } else {
        $formWrap.hide();
        $view.show();
        $error.removeClass('is-open');
        $form.get(0)?.reset();
        $submitBtn.prop('disabled', false);
        $form.removeClass('fs-loading');
      }
    }

    $(function(){
      $('#update_card').on('click', function(){ showForm(true); });
      $('#cancel').on('click', function(){ showForm(false); });

      // Stripe v2 tokenization submit handler (minimal-change approach)
      $form.on('submit', function(e){
        e.preventDefault();
        $error.removeClass('is-open');

        // Basic validation
        const cardNumber = ($('.card-number').val() || '').trim();
        const cvc = ($('.card-cvc').val() || '').trim();
        const expMonth = ($('.card-expiry-month').val() || '').trim();
        const expYear = ($('.card-expiry-year').val() || '').trim();

        let valid = true;

        // very light checks (server/Stripe will still validate)
        if(cardNumber.length < 12) valid = false;
        if(cvc.length < 3) valid = false;
        if(expMonth.length < 1 || Number(expMonth) < 1 || Number(expMonth) > 12) valid = false;
        if(expYear.length < 2) valid = false;

        if(!valid){
          $error.addClass('is-open');
          return;
        }

        if(typeof Stripe === 'undefined'){
          toastr.error('Stripe is not loaded.');
          return;
        }

        // Lock UI to prevent double submit
        $submitBtn.prop('disabled', true);
        $form.addClass('fs-loading');

        Stripe.setPublishableKey($form.data('stripe-publishable-key'));

        Stripe.createToken({
          number: cardNumber,
          cvc: cvc,
          exp_month: expMonth,
          exp_year: expYear
        }, function(status, response){
          if(response.error){
            toastr.error(response.error.message);
            $submitBtn.prop('disabled', false);
            $form.removeClass('fs-loading');
            return;
          }

          // Add token to form and submit normally to your backend route
          const token = response.id;

          // Ensure we don't stack multiple hidden inputs
          $form.find('input[name="stripeToken"]').remove();
          $form.append("<input type='hidden' name='stripeToken' value='" + token + "'/>");

          $form.get(0).submit();
        });
      });

    });
  })(jQuery);
</script>
@stop
