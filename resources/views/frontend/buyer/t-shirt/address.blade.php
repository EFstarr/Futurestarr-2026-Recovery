{{-- 2026-optimized: Shipping + Billing Address Modals (Blade) --}}
@php
  // Safe defaults (prevents crashes if $cart is missing)
  $cart = $cart ?? null;
  $shipping = data_get($cart, 'shipping_address');
  $billing  = data_get($cart, 'billing_address');
@endphp

{{-- Shipping Address Modal --}}
<div class="modal fade" id="shippingAddressModal" tabindex="-1" role="dialog" aria-labelledby="shippingAddressModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h4 class="modal-title" id="shippingAddressModalLabel">Shipping Address</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="sbm_addresstext">
          <form
            id="saveShippingAddress"
            method="POST"
            action="{{ route('cart.shipping-address.store') }}"
            class="py-4">
            @csrf

            <div class="form-group">
              <div class="row">
                <div class="col-md-7">
                  <input
                    type="text"
                    name="name"
                    class="form-control @error('shipping.name') is-invalid @enderror"
                    placeholder="Full Name"
                    value="{{ old('shipping.name', data_get($shipping, 'name', '')) }}"
                    required
                    autocomplete="name">
                  @error('shipping.name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="col-md-5">
                  <input
                    type="tel"
                    name="phone"
                    class="form-control @error('shipping.phone') is-invalid @enderror"
                    placeholder="Phone Number"
                    value="{{ old('shipping.phone', data_get($shipping, 'phone', '')) }}"
                    required
                    inputmode="numeric"
                    autocomplete="tel">
                  @error('shipping.phone')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <input
                type="text"
                name="street"
                class="form-control @error('shipping.street') is-invalid @enderror"
                placeholder="Suite or Apartment"
                value="{{ old('shipping.street', data_get($shipping, 'street', '')) }}"
                required
                autocomplete="address-line2">
              @error('shipping.street')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
              @enderror
            </div>

            <div class="form-group">
              <input
                type="text"
                name="address"
                class="form-control @error('shipping.address') is-invalid @enderror"
                placeholder="Address"
                value="{{ old('shipping.address', data_get($shipping, 'address', '')) }}"
                required
                autocomplete="address-line1">
              @error('shipping.address')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
              @enderror
            </div>

            <div class="form-group">
              <div class="row">
                <div class="col-md-6">
                  <input
                    type="text"
                    name="city"
                    class="form-control @error('shipping.city') is-invalid @enderror"
                    placeholder="City"
                    value="{{ old('shipping.city', data_get($shipping, 'city', '')) }}"
                    required
                    autocomplete="address-level2">
                  @error('shipping.city')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="col-md-6">
                  <input
                    type="text"
                    name="state"
                    class="form-control @error('shipping.state') is-invalid @enderror"
                    placeholder="State"
                    value="{{ old('shipping.state', data_get($shipping, 'state', '')) }}"
                    required
                    autocomplete="address-level1">
                  @error('shipping.state')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <div class="row">
                <div class="col-md-6">
                  <input
                    type="text"
                    name="country"
                    class="form-control @error('shipping.country') is-invalid @enderror"
                    placeholder="Country"
                    value="{{ old('shipping.country', data_get($shipping, 'country', '')) }}"
                    required
                    autocomplete="country-name">
                  @error('shipping.country')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="col-md-6">
                  <input
                    type="text"
                    name="zipcode"
                    class="form-control @error('shipping.zipcode') is-invalid @enderror"
                    placeholder="Zipcode"
                    value="{{ old('shipping.zipcode', data_get($shipping, 'zipcode', '')) }}"
                    required
                    inputmode="numeric"
                    autocomplete="postal-code">
                  @error('shipping.zipcode')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
              <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

{{-- Billing Address Modal --}}
<div class="modal fade" id="billingAddressModal" tabindex="-1" role="dialog" aria-labelledby="billingAddressModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header">
        <h4 class="modal-title" id="billingAddressModalLabel">Billing Address</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="sbm_addresstext">
          <form
            id="saveBillingAddress"
            method="POST"
            action="{{ route('cart.billing-address.store') }}"
            class="py-4">
            @csrf

            <div class="form-group">
              <div class="row">
                <div class="col-md-7">
                  <input
                    type="text"
                    name="name"
                    class="form-control @error('billing.name') is-invalid @enderror"
                    placeholder="Full Name"
                    value="{{ old('billing.name', data_get($billing, 'name', '')) }}"
                    required
                    autocomplete="name">
                  @error('billing.name')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="col-md-5">
                  <input
                    type="tel"
                    name="phone"
                    class="form-control @error('billing.phone') is-invalid @enderror"
                    placeholder="Phone Number"
                    value="{{ old('billing.phone', data_get($billing, 'phone', '')) }}"
                    required
                    inputmode="numeric"
                    autocomplete="tel">
                  @error('billing.phone')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <input
                type="text"
                name="street"
                class="form-control @error('billing.street') is-invalid @enderror"
                placeholder="Suite or Apartment"
                value="{{ old('billing.street', data_get($billing, 'street', '')) }}"
                required
                autocomplete="address-line2">
              @error('billing.street')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
              @enderror
            </div>

            <div class="form-group">
              <input
                type="text"
                name="address"
                class="form-control @error('billing.address') is-invalid @enderror"
                placeholder="Address"
                value="{{ old('billing.address', data_get($billing, 'address', '')) }}"
                required
                autocomplete="address-line1">
              @error('billing.address')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
              @enderror
            </div>

            <div class="form-group">
              <div class="row">
                <div class="col-md-6">
                  <input
                    type="text"
                    name="city"
                    class="form-control @error('billing.city') is-invalid @enderror"
                    placeholder="City"
                    value="{{ old('billing.city', data_get($billing, 'city', '')) }}"
                    required
                    autocomplete="address-level2">
                  @error('billing.city')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="col-md-6">
                  <input
                    type="text"
                    name="state"
                    class="form-control @error('billing.state') is-invalid @enderror"
                    placeholder="State"
                    value="{{ old('billing.state', data_get($billing, 'state', '')) }}"
                    required
                    autocomplete="address-level1">
                  @error('billing.state')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>
            </div>

            <div class="form-group">
              <div class="row">
                <div class="col-md-6">
                  <input
                    type="text"
                    name="country"
                    class="form-control @error('billing.country') is-invalid @enderror"
                    placeholder="Country"
                    value="{{ old('billing.country', data_get($billing, 'country', '')) }}"
                    required
                    autocomplete="country-name">
                  @error('billing.country')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>

                <div class="col-md-6">
                  <input
                    type="text"
                    name="zipcode"
                    class="form-control @error('billing.zipcode') is-invalid @enderror"
                    placeholder="Zipcode"
                    value="{{ old('billing.zipcode', data_get($billing, 'zipcode', '')) }}"
                    required
                    inputmode="numeric"
                    autocomplete="postal-code">
                  @error('billing.zipcode')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                  @enderror
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
              <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
