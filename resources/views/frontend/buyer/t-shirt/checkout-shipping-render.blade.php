@php
  // Safe defaults (prevents crashes if variables are missing)
  $shipping = $shipping ?? collect();
  $cart = $cart ?? null;

  $selectedShippingId = (int) data_get($cart, 'shipping_id', 0);

  // Currency formatting (consistent display)
  $money = function ($v) {
    $n = is_numeric($v) ? (float) $v : 0.0;
    return number_format($n, 2, '.', ',');
  };
@endphp

<div class="check-side">

  {{-- Shipping Options --}}
  <div class="shipping-info" role="radiogroup" aria-label="Shipping options">
    @forelse($shipping as $ship)
      @php
        $shipId = (int) data_get($ship, 'id', 0);
        $isSelected = $shipId > 0 && $shipId === $selectedShippingId;

        $name = data_get($ship, 'name', 'Shipping');
        $price = data_get($ship, 'price', 0);
        $details = data_get($ship, 'details', '');
      @endphp

      <div class="form-check {{ $isSelected ? 'is-selected' : '' }}"
           @if($isSelected)
             style="background-color:#f5f4f4;border:1px solid #c9302c;font-weight:600;"
           @endif>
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
          <span>{{ $name }} - ${{ $money($price) }}</span>
          @if($details)
            <span class="d-block">{{ $details }}</span>
          @endif
        </label>
      </div>

    @empty
      <div class="alert alert-warning mb-0">
        No shipping options available.
      </div>
    @endforelse
  </div>

  {{-- Cart Summary --}}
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

    {{-- Use a named route if available; url() kept as fallback-safe --}}
    <a href="{{ url('buyer/t-shirt-payment') }}"
       class="btn payment_btn"
       aria-label="Go to payment">
      Go To Payment&nbsp;
      <span style="font-size:24px;"><i class="fa fa-angle-right" aria-hidden="true"></i></span>
    </a>
  </div>

</div>
