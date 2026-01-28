{{-- resources/views/frontend/sidebar/partials/seller-account.blade.php (2026 Vite+Ziggy safe) --}}
@php
  $user = Auth::user();
  $userId = $user?->id;
  $username = $user?->username ?? '';

  // Safer file check: Auth::user()->profile_pic is often a relative path; file_exists() expects absolute.
  $profilePic = $user?->profile_pic;
  $defaultPic = asset('assets/images/buyer/b-acount.png');

  $profileSrc = $defaultPic;
  if (!empty($profilePic)) {
      $abs = public_path($profilePic);
      if (is_file($abs)) {
          $profileSrc = asset($profilePic);
      }
  }

  $awardCount = $userId ? (int) getSellerTalentAward($userId) : 0;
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
    margin: 10px 0;
  }
  .seller-header-n p{ margin: 6px 0; }
  .seller-header-n a{ text-decoration:none; }
  .seller-header-n .msg-count-out{ margin-left:4px; }
</style>
@endpush

<div class="buyer-acont">
  <h3>{{ $username }}</h3>

  <img
    src="{{ $profileSrc }}"
    alt="Seller profile picture"
    loading="lazy"
    decoding="async"
  >

  <div class="seller-header-n">
    <p>
      <a href="{{ route('seller.chatMessagees') }}">
        <i class="fa fa-envelope" aria-hidden="true"></i>
        Inbox
        <span class="msg-count-out">(<span class="msg-count">0</span>)</span>
      </a>
    </p>

    <p>
      <a href="javascript:void(0)" data-toggle="modal" data-target="#seller-dashboard-award-modal">
        <i class="fa fa-trophy" aria-hidden="true" style="color:#ebc205;"></i>
        Awards ({{ $awardCount }})
      </a>
    </p>
  </div>

  <a href="javascript:void(0)" data-toggle="modal" data-target="#profile-imageModal">
    Change Profile Picture
  </a>

  <a href="{{ route('seller.edit') }}">
    Edit Account
  </a>
</div>

@include('frontend.sidebar.riders')

{{-- IMPORTANT:
 - No @vite here. layouts.talent must load app-v2.
 - If you want inbox count live: fetch via endpoint in app-v2.js and update .msg-count.
--}}
