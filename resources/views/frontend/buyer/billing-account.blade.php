{{-- 2026-optimized Buyer Billing & Payment (Blade) --}}
@extends('layouts.talent')

@section('title', 'Future Starr | Buyer Dashboard')

@section('content')
@php
  $cards = $cards ?? collect();
  $csrf  = csrf_token();

  // Prefer config/services.php or config/stripe.php for keys; env() in views is not ideal.
  $stripeKey = config('services.stripe.key') ?? config('stripe.key') ?? env('STRIPE_KEY_PK_TEST');
@endphp

<style>
  /* 2026: keep page CSS scoped, avoid overriding global styles */
  .fs-billing {
    padding: 30px 0;
    background: #fff;
  }

  .fs-billing__title {
    font-size: 28px;
    font-weight: 700;
    margin: 0 0 18px;
  }

  .fs-billing__panel {
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 16px;
  }

  .fs-billing__panelHeader {
    font-weight: 700;
    background: #ebebeb;
    padding: 10px;
    border-radius: 6px;
    margin: 10px 0 12px;
  }

  .fs-billing__row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 0;
    border-top: 1px solid #e6e6e6;
  }

  .fs-billing__row:first-of-type { border-top: 0; }

  .fs-billing__cardLeft {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .fs-billing__cardText {
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .fs-billing__iconBtn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 8px;
    border: 1px solid #ddd;
    background: #fff;
    cursor: pointer;
  }

  .fs-billing__iconBtn i { font-size: 18px; color: #333; }
  .fs-billing__iconBtn:hover { border-color: #c9302c; }

  .fs-billing__btnPrimary {
    width: 100%;
    font-weight: 600;
  }

  .fs-billing__muted { color: #777; }

  /* Modal form tweaks */
  .fs-billing .form-control[disabled] { background: #f6f6f6; }

  @media (min-width: 768px) {
    .fs-billing__panel--half { max-width: 720px; }
  }
</style>

<link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css') }}">

{{-- Banner --}}
<section class="wow fadeIn cover-background account-info-section-banner"
  style="background-image:url('{{ asset('assets/images/account-info.png') }}');">
</section>

<section class="fs-billing">
  <div class="container">
    <div class="row">
      <div class="col-12">

        <h1 class="fs-billing__title">Billing &amp; Payment</h1>

        <div class="fs-billing__panel fs-billing__panel--half">
          <p class="mb-2">Due Balance <b>$0.00</b></p>

          <p class="fs-billing__panelHeader">Billing methods</p>

          @if($cards->count() > 0)
            @foreach($cards as $card)
              <div class="fs-billing__row">
                <div class="fs-billing__cardLeft">
                  <img src="{{ asset('assets/images/cart/2.png') }}" alt="Card" width="34" height="22">
                  <p class="fs-billing__cardText">
                    ({{ $card->brand ?? 'Card' }}) ending in {{ $card->last4 ? $card->last4 : '****' }}
                  </p>
                </div>

                <button
                  type="button"
                  class="fs-billing__iconBtn js-edit-card"
                  data-card-id="{{ $card->id }}"
                  aria-label="Edit card ending in {{ $card->last4 ?? '****' }}"
                >
                  <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                </button>
              </div>
            @endforeach
          @else
            <p class="fs-billing__muted mb-0">No billing methods saved.</p>
          @endif
        </div>

        <div class="fs-billing__panel fs-billing__panel--half">
          <button
            class="btn btn-primary btn-md fs-billing__btnPrimary"
            id="add-card"
            type="button"
            data-toggle="modal"
            data-target="#addCardModal"
          >
            Add Card
          </button>
        </div>

      </div>
    </div>
  </div>
</section>

{{-- Add Card Modal --}}
<div class="modal fade" id="addCardModal" tabindex="-1" role="dialog" aria-labelledby="addCardModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="addCardModalLabel">Add Card</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form id="add-payment-form" method="post" action="{{ route('buyer.billing.account.store') }}"
            data-stripe-publishable-key="{{ $stripeKey }}">
        @csrf

        <div class="modal-body">
          <div class="form-group">
            <label class="control-label required" for="add-card-number">Card Number</label>
            <input
              id="add-card-number"
              autocomplete="cc-number"
              class="form-control js-card-number"
              inputmode="numeric"
              pattern="[0-9 ]*"
              maxlength="19"
              type="text"
              placeholder="1234 1234 1234 1234"
              aria-label="Credit or debit card number"
              required
            >
          </div>

          <div class="form-row row">
            <div class="col-12 col-md-4 form-group">
              <label class="control-label required" for="add-cvc">CVC</label>
              <input
                id="add-cvc"
                autocomplete="cc-csc"
                class="form-control js-card-cvc"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="4"
                type="text"
                placeholder="311"
                required
              >
            </div>

            <div class="col-12 col-md-4 form-group">
              <label class="control-label required" for="add-exp-month">Expiration Month</label>
              <input
                id="add-exp-month"
                autocomplete="cc-exp-month"
                class="form-control js-card-exp-month"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="2"
                type="text"
                placeholder="MM"
                required
              >
            </div>

            <div class="col-12 col-md-4 form-group">
              <label class="control-label required" for="add-exp-year">Expiration Year</label>
              <input
                id="add-exp-year"
                autocomplete="cc-exp-year"
                class="form-control js-card-exp-year"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="4"
                type="text"
                placeholder="YYYY"
                required
              >
            </div>
          </div>

          {{-- token holder (Stripe.js will fill) --}}
          <input type="hidden" name="stripeToken" id="add-stripe-token" value="">
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" type="submit">Save Card</button>
        </div>
      </form>

    </div>
  </div>
</div>

{{-- Update Card Modal --}}
<div class="modal fade" id="updateCardModal" tabindex="-1" role="dialog" aria-labelledby="updateCardModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="updateCardModalLabel">Update Card</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      {{-- NOTE: Updating a saved card number is typically not allowed; only expiry/cvc or replace card. --}}
      <form id="update-card-form" method="post" action="{{ route('buyer.billing.account.post') }}">
        @csrf

        <div class="modal-body">
          <input type="hidden" name="card_id" id="upd-card-id" value="">

          <div class="form-group">
            <label class="control-label" for="upd-card-number">Card</label>
            <input id="upd-card-number" class="form-control" type="text" disabled value="**** **** **** ****">
          </div>

          <div class="form-row row">
            <div class="col-12 col-md-6 form-group">
              <label class="control-label required" for="upd-exp-month">Expiration Month</label>
              <input
                id="upd-exp-month"
                class="form-control"
                name="exp_month"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="2"
                type="text"
                placeholder="MM"
                required
              >
            </div>

            <div class="col-12 col-md-6 form-group">
              <label class="control-label required" for="upd-exp-year">Expiration Year</label>
              <input
                id="upd-exp-year"
                class="form-control"
                name="exp_year"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="4"
                type="text"
                placeholder="YYYY"
                required
              >
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button class="btn btn-primary" type="submit">Update Card</button>
        </div>
      </form>

    </div>
  </div>
</div>

{{-- 2026 JS notes:
   - Prefer Vite-bundled JS; this inline block is kept for drop-in compatibility.
   - If you use Ziggy, replace hard-coded URLs with route() in JS via Ziggy.
--}}
<script>
  (function () {
    const csrf = @json($csrf);

    const getJSON = async (url) => {
      const res = await fetch(url, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });
      if (!res.ok) throw new Error('Request failed');
      return res.json();
    };

    const postForm = async (url, formEl) => {
      const body = new FormData(formEl);
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': csrf,
          'X-Requested-With': 'XMLHttpRequest'
        },
        body
      });
      if (!res.ok) throw new Error('Request failed');
      return res.json().catch(() => ({}));
    };

    // Edit card click
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('.js-edit-card');
      if (!btn) return;

      const cardId = btn.getAttribute('data-card-id');
      if (!cardId) return;

      try {
        // If Ziggy available: route('buyer.card.details', cardId)
        const data = await getJSON(`/buyer/card-details/${encodeURIComponent(cardId)}`);

        document.getElementById('upd-card-id').value = cardId;
        document.getElementById('upd-exp-year').value = data.exp_year || '';
        document.getElementById('upd-exp-month').value = data.exp_month || '';
        document.getElementById('upd-card-number').value = `**** **** **** ${data.last4 || '****'}`;

        $('#updateCardModal').modal('show');
      } catch (err) {
        alert('Unable to load card details. Please try again.');
      }
    });

    // Update card submit (AJAX)
    const updateForm = document.getElementById('update-card-form');
    if (updateForm) {
      updateForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
          await postForm('/buyer/billing-account', updateForm);
          location.reload();
        } catch (err) {
          alert('Unable to update card. Please try again.');
        }
      });
    }

    // Add card submit (AJAX)
    const addForm = document.getElementById('add-payment-form');
    if (addForm) {
      addForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // IMPORTANT:
        // Your original code mixed Stripe tokenization + AJAX posting.
        // 2026 best-practice: use Stripe Elements/PaymentMethods server-side, not raw card fields.
        // This keeps your legacy behavior intact IF Stripe.js v2 is still loaded globally.

        if (typeof Stripe !== 'undefined' && addForm.dataset.stripePublishableKey) {
          try {
            Stripe.setPublishableKey(addForm.dataset.stripePublishableKey);

            Stripe.createToken({
              number: addForm.querySelector('.js-card-number')?.value?.replace(/\s/g, ''),
              cvc: addForm.querySelector('.js-card-cvc')?.value,
              exp_month: addForm.querySelector('.js-card-exp-month')?.value,
              exp_year: addForm.querySelector('.js-card-exp-year')?.value
            }, async function (status, response) {
              if (response?.error) {
                alert(response.error.message || 'Card error. Please check your details.');
                return;
              }
              document.getElementById('add-stripe-token').value = response.id;

              try {
                await postForm('/buyer/billing-account-add', addForm);
                location.reload();
              } catch (err) {
                alert('Unable to save card. Please try again.');
              }
            });

          } catch (err) {
            alert('Stripe is not available. Please try again.');
          }

          return;
        }

        // Fallback: post form without Stripe (not recommended)
        try {
          await postForm('/buyer/billing-account-add', addForm);
          location.reload();
        } catch (err) {
          alert('Unable to save card. Please try again.');
        }
      });
    }

    // simple formatting: card number spacing
    const cardInput = document.querySelector('#add-card-number');
    if (cardInput) {
      cardInput.addEventListener('input', () => {
        const digits = cardInput.value.replace(/\D/g, '').slice(0, 16);
        cardInput.value = digits.replace(/(.{4})/g, '$1 ').trim();
      });
    }
  })();
</script>

@endsection
