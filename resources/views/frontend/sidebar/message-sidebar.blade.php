{{-- resources/views/frontend/sidebar/partials/buyer-account.blade.php (2026 Vite+Ziggy safe) --}}
@php
  $user = Auth::user();
  $userId = $user?->id;

  $username = $user?->username ?? '';

  // Safer file check: profile_pic is usually a relative path; file_exists() needs an absolute path.
  $profilePic = $user?->profile_pic;
  $defaultPic = asset('assets/images/buyer/b-acount.png');

  $profileSrc = $defaultPic;
  if (!empty($profilePic)) {
      $abs = public_path($profilePic);
      if (is_file($abs)) {
          $profileSrc = asset($profilePic);
      }
  }

  $purchaseTotal = $userId ? buyerTotalPurchase($userId) : 0;
@endphp

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .buyer-acont img{
    width:100%;
    max-width:220px;
    height:auto;
    border-radius:12px;
    object-fit:cover;
    object-position:center;
    display:block;
    margin:10px 0;
  }
  .buyer-acont p{ margin: 8px 0; }
</style>
@endpush

<div class="buyer-acont">
  <h3>{{ $username }}</h3>

  <img
    src="{{ $profileSrc }}"
    alt="Buyer profile picture"
    loading="lazy"
    decoding="async"
  >

  <p>
    <i class="fa fa-shopping-cart" aria-hidden="true"></i>
    Purchases (${{ is_numeric($purchaseTotal) ? number_format((float)$purchaseTotal, 2) : $purchaseTotal }})
  </p>

  <a href="javascript:void(0)" data-toggle="modal" data-target="#profile-imageModal">
    Change Profile Picture
  </a>

  <a href="{{ route('buyer.edit') }}">
    Edit Account
  </a>
</div>

@include('frontend.sidebar.riders')

{{-- IMPORTANT:
 - No @vite here. layouts.talent must load:
   @routes
   @vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
 - This avoids Vite manifest 500s from partials.
--}}
