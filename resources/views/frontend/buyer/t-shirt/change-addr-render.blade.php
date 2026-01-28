@php
  // Safe defaults to prevent crashes if $address is null/missing
  $address = $address ?? null;
  $type = strtolower((string) data_get($address, 'address_type', ''));
  $isShipping = $type === 'shipping';
  $isBilling  = $type === 'billing';

  // Normalize fields (avoid "Trying to access property on null")
  $name    = data_get($address, 'name', '');
  $street  = data_get($address, 'street', '');
  $addr1   = data_get($address, 'address', '');
  $city    = data_get($address, 'city', '');
  $state   = data_get($address, 'state', '');
  $country = data_get($address, 'country', '');
  $zip     = data_get($address, 'zipcode', '');
  $phone   = data_get($address, 'phone', '');

  $line1 = trim(collect([$street, $addr1])->filter()->implode(', '));
  $line2 = trim(collect([$city, $state])->filter()->implode(', '));
  $line3 = trim($country . ($zip ? " ({$zip})" : ''));
@endphp

@if($address && ($isShipping || $isBilling))
  <div class="{{ $isShipping ? 'chshaddr' : 'chbladdr' }}">
    @if($name)    <p>{{ $name }}</p> @endif
    @if($line1)   <p>{{ $line1 }}</p> @endif
    @if($line2)   <p>{{ $line2 }}</p> @endif
    @if($line3)   <p>{{ $line3 }}</p> @endif
    @if($phone)   <p>phone - {{ $phone }}</p> @endif
  </div>
@endif
