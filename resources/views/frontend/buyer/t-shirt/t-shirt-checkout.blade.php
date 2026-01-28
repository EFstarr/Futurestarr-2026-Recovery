{{-- 2026-optimized Checkout (Blade) — safe defaults, reduced duplication, Vite/Inertia/Ziggy-safe --}}
@extends('layouts.talent')

@section('content')
@php
  // Safe defaults (prevents 500s if a controller/route/view path changes)
  $cart     = $cart ?? null;
  $variants = $variants ?? collect();
  $shipping = $shipping ?? collect();

  $shipAddr = data_get($cart, 'shipping_address');
  $billAddr = data_get($cart, 'billing_address');

  $selectedShippingId = (int) data_get($cart, 'shipping_id', 0);

  $money = function ($v) {
    $n = is_numeric($v) ? (float) $v : 0.0;
    return number_format($n, 2, '.', ',');
  };

  $fmtAddrLine = function ($a) {
    $street = data_get($a, 'street', '');
    $addr1  = data_get($a, 'address', '');
    $city   = data_get($a, 'city', '');
    $state  = data_get($a, 'state', '');
    $country= data_get($a, 'country', '');
    $zip    = data_get($a, 'zipcode', '');
    $phone  = data_get($a, 'phone', '');

    return [
      trim(data_get($a, 'name', '')),
      trim(collect([$street, $addr1])->filter()->implode(', ')),
      trim(collect([$city, $state])->filter()->implode(', ')),
      trim($country . ($zip ? " ({$zip})" : '')),
      $phone ? "phone - {$phone}" : '',
    ];
  };
@endphp

{{-- NOTE: CSS should be moved into resources/css/app-v2.css long-term. Kept inline for parity with current build. --}}
<style>
  .ts-checkout{ margin:0; padding:30px 0!important; background-color:#f3f3f3; }
  .ts-checkout .checkout-subheading{ color:#000; font-size:20px; line-height:40px; margin:0 0 25px; font-weight:600; font-family:Open Sans,sans-serif; }
  .ts-checkout .cart_summarytext p{ font-size:14px!important; font-weight:600!important; color:gray!important; }
  .ts-checkout .cart_summary p{ font-size:14px!important; font-weight:500!important; color:gray!important; }
  .ts-checkout .sb_addresstext p{ font-size:14px!important; font-weight:600!important; color:gray!important; line-height:1!important; }
  .ts-checkout .payment_btn{ background-color:#c9302c; width:100%; font-size:12px; color:#fff; }
  .ts-checkout .cart_summarytext .summarytext_shift{ margin-left:40px; }
  .ts-checkout .checkout_footer{ height:70px; width:100%; background-color:#f5f4f4; }
  .ts-checkout i.edit-address{ font-size:16px; margin-left:5px; color:#474747; cursor:pointer; padding:5px; }
  .ts-checkout i.edit-address:hover{ color:#c9302c; }
  .ts-checkout .shipping-info input.form-check-input{ width:14px; height:14px; }
  .ts-checkout .shipping-info label{ padding-left:30px; font-size:14px; font-weight:500; line-height:18px; cursor:pointer; }
  .ts-checkout .shipping-info label span{ display:block; }
  .ts-checkout .shipping-info .form-check{ margin:15px 0; border:1px solid #bbb; padding:8px; border-radius:8px; }
  .ts-checkout .cart{ background:#fff; box-shadow:0 2px 6px 2px #ddd; padding:15px 15px 30px; }
  .ts-checkout .cart .subheading{ font-size:20px; margin-bottom:30px !important; padding-bottom:5px; }
  .ts-checkout .cart .item-detail{ margin-top:15px; }
  .ts-checkout .cart .item-detail h4{ font-size:18px; }
  .ts-checkout .cart .item-detail span{ font-size:15px; display:block; }
  .ts-checkout .check-side{ background-color:#fff; box-shadow:0 2px 6px 2px #ddd; padding:15px 20px 20px; }
  .ts-checkout .row.item-row:not(:last-child){ margin-bottom:30px; border-bottom:1px solid #ddd; padding-bottom:30px; }
  .ts-checkout .row.item-row .pro-rm{ display:inline-block; padding:0 7px; line-height:20px; border-radius:4px; }
  .ts-checkout .add-addr{ text-transform:capitalize; margin-top:10px; display:block; color:#ff214f; }

  @media (max-width:769px){
    .ts-checkout .cart_summarytext .summarytext_shift{ margin-left:0!important; }
    .ts-checkout .cart_summary .product_total{ margin-top:34px; }
  }
  @media (max-width:400px){
    .ts-checkout .cart_summarytext, .ts-checkout .cart_summary{ width:50%; }
    .ts-checkout .cart_summary .product_total{ margin-top:0; }
  }
</style>

{{-- Header --}}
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

      {{-- Left: addresses + cart --}}
      <div class="col-md-8">

        {{-- Addresses --}}
        <div class="row" style="margin-bottom:30px;">
          {{-- Shipping --}}
          <div class="col-md-6 col-sm-6 sb_addresstext">
            <h2 class="checkout-subheading">
              Shipping Address
              @if($shipAddr)
                <i class="fa fa-pencil edit-address" aria-hidden="true" data-toggle="modal" data-target="#shippingAddressModal"></i>
              @endif
            </h2>

            @if(!$shipAddr)
              <div class="chshaddr">
                <a href="javascript:void(0)" data-toggle="modal" data-target="#shippingAddressModal" class="add-addr">Add shipping address</a>
              </div>
            @else
              @php($lines = $fmtAddrLine($shipAddr))
              <div class="chshaddr">
                @foreach($lines as $line)
                  @if($line)<p>{{ $line }}</p>@endif
                @endforeach
              </div>
            @endif
          </div>

          {{-- Billing --}}
          <div class="col-md-6 col-sm-6 sb_addresstext">
            <h2 class="checkout-subheading">
              Billing Address
              @if($billAddr)
                <i class="fa fa-pencil edit-address" aria-hidden="true" data-toggle="modal" data-target="#billingAddressModal"></i>
              @endif
            </h2>

            @if(!$billAddr)
              <div class="chbladdr">
                <a href="javascript:void(0)" data-toggle="modal" data-target="#billingAddressModal" class="add-addr">Add billing address</a>
              </div>
            @else
              @php($lines = $fmtAddrLine($billAddr))
              <div class="chbladdr">
                @foreach($lines as $line)
                  @if($line)<p>{{ $line }}</p>@endif
                @endforeach
              </div>
            @endif
          </div>
        </div>

        {{-- Cart items --}}
        <div class="cart">
          <h2 class="subheading">Cart Item</h2>

          @forelse($variants as $variant)
            @php
              $productName = data_get($variant, 'product.name', 'Product');
              $size = strtoupper((string) data_get($variant, 'size', ''));
              $color = (string) data_get($variant, 'color', '#ffffff');
              $sku = (string) data_get($variant, 'sku', '');
              $price = data_get($variant, 'product.price', 0);
            @endphp

            <div class="row item-row">
              <div class="col-md-2 col-sm-6">
                <img class="p-img" src="{{ asset('/assets/images/tshirt/tshirt-front-left.png') }}" alt="T-shirt front">
              </div>

              <div class="col-md-2 col-sm-6">
                <img class="p-img" src="{{ asset('/assets/images/tshirt/tshirt-back-right.png') }}" alt="T-shirt back">
              </div>

              <div class="col-md-8 col-sm-12">
                <div class="row">
                  <div class="col-md-7 item-detail">
                    <h4>{{ $productName }}</h4>
                    @if($size) <span>Size - {{ $size }}</span> @endif
                    <span>
                      Color -
                      <span style="width:12px;height:12px;display:inline-block;border:1px solid #bbb;background-color:{{ $color }};"></span>
                    </span>

                    {{-- Keep data-sku for legacy JS removal handler --}}
                    <button type="button" data-sku="{{ $sku }}" class="btn btn-danger btn-sm pro-rm">
                      Remove
                    </button>
                  </div>

                  <div class="col-md-2 col-xs-4 item-detail">
                    <span>Qty: 1</span>
                  </div>

                  <div class="col-md-3 col-xs-4 item-detail">
                    <span>$ {{ $money($price) }}</span>
                  </div>
                </div>
              </div>
            </div>

          @empty
            <div class="alert alert-warning mb-0">
              Your cart is empty.
            </div>
          @endforelse
        </div>
      </div>

      {{-- Right: shipping methods + summary --}}
      <div class="col-md-4">
        <div class="check-side">

          {{-- Shipping options --}}
          <div class="shipping-info" role="radiogroup" aria-label="Shipping options">
            @forelse($shipping as $ship)
              @php
                $shipId = (int) data_get($ship, 'id', 0);
                $isSelected = $shipId > 0 && $shipId === $selectedShippingId;
                $shipName = data_get($ship, 'name', 'Shipping');
                $shipPrice = data_get($ship, 'price', 0);
                $shipDetails = data_get($ship, 'details', '');
              @endphp

              <div class="form-check {{ $isSelected ? 'is-selected' : '' }}"
                   @if($isSelected) style="background-color:#f5f4f4;border:1px solid #c9302c;font-weight:600;" @endif>

                <input
                  type="radio"
                  name="shipping_id"
                  id="shipping{{ $shipId }}"
                  class="form-check-input ch-ship"
                  value="{{ $shipId }}"
                  data-sid="{{ $shipId }}"
                  @checked($isSelected)
                  @disabled($shipId === 0)
                >

                <label class="form-check-label" for="shipping{{ $shipId }}">
                  <span>{{ $shipName }} - ${{ $money($shipPrice) }}</span>
                  @if($shipDetails)<span>{{ $shipDetails }}</span>@endif
                </label>
              </div>

            @empty
              <div class="alert alert-warning mb-0">
                No shipping methods available.
              </div>
            @endforelse
          </div>

          {{-- Cart summary --}}
          <div class="checkout-sec">
            <h2 class="checkout-subheading">Cart Summary</h2>

            <div class="row">
              <div class="col-md-6 col-sm-6 col-xs-6 cart_summarytext">
                <p class="summarytext_shift">Subtotal</p>
                <p class="summarytext_shift">Shipping</p>
                <p class="summarytext_shift">Est. Tax</p>
                <p class="summarytext_shift">Total</p>
              </div>

              <div class="col-md-2 col-sm-4 col-xs-4 cart_summary">
                <p>${{ $money(data_get($cart, 'subtotal', 0)) }}</p>
                <p>${{ $money(data_get($cart, 'shipping', 0)) }}</p>
                <p>${{ $money(data_get($cart, 'tax', 0)) }}</p>
                <p class="product_total">${{ $money(data_get($cart, 'total', 0)) }}</p>
              </div>
            </div>

            {{-- Prefer named route if you have it; keep url() as fallback-safe --}}
            <a href="{{ url('buyer/t-shirt-payment') }}"
               class="btn payment_btn"
               aria-label="Go to payment">
              Go To Payment&nbsp;
              <span style="font-size:24px;"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>

  {{-- Address modals partial --}}
  @include('frontend.buyer.t-shirt.address')
</section>
@endsection
