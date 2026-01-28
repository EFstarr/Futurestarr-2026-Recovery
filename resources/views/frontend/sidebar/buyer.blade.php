{{-- resources/views/frontend/sidebar/buyer.blade.php (2026 Vite+Ziggy safe, deduped, no broken markup) --}}
@php
  $user = Auth::user();
  // Hardening: avoid repeated Auth calls + avoid count() warnings
  $userId = $user?->id;
  $username = $user?->username ?? 'Buyer';

  $viewsCount = $userId ? profileViews($userId) : 0;
  $purchaseTotal = $userId ? buyerTotalPurchase($userId) : 0;

  $ridersCount = $userId ? count(riders($userId) ?? []) : 0;
  $followingCount = $userId ? count(following($userId) ?? []) : 0;

  $publicProfileSlug = $user?->public_profile; // expected slug/token
@endphp

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .sidebar-btn { display:flex; flex-wrap:wrap; gap:10px; }
  .sidebar-btn .cta {
    display:flex;
    justify-content:center;
    align-items:center;
    width:100%;
    background:#0f1d6b;
    color:#fff;
    padding:10px;
    font-weight:700;
    border-radius:6px;
    text-decoration:none;
  }

  .buyer-sidebar .custom-button{
    display:flex;
    align-items:center;
    gap:10px;
    width:100%;
    margin:10px 0;
    padding:10px 12px;
    border:1px solid rgba(0,0,0,.08);
    border-radius:8px;
    background:#fff;
    color:#111;
    text-decoration:none;
    cursor:pointer;
  }
  .buyer-sidebar .custom-button i{ width:18px; text-align:center; color:#ff503f; }
  .buyer-sidebar .custom-button:hover{ background:rgba(255,80,63,.06); }

  .unread-msg{
    background:#69d569db;
    padding:3px 7px;
    border-radius:999px;
    color:#000;
    font-size:12px;
    margin-left:auto;
  }
</style>
@endpush

<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
  <h3 class="user-indentify">
    <span class="user-icon"><i class="fa fa-user" aria-hidden="true"></i></span>
    {{ $username }}
  </h3>

  <div class="buyer-sidebar">
    {{-- Views --}}
    <a class="custom-button" href="{{ route('buyer.chatMessagees') }}">
      <i class="fa fa-eye" aria-hidden="true"></i>
      <span>Views ({{ $viewsCount }})</span>
    </a>

    {{-- Purchases (if this should be a page, add a route; otherwise keep as info) --}}
    <a class="custom-button" href="javascript:void(0)" role="button" aria-disabled="true">
      <i class="fa fa-shopping-cart" aria-hidden="true"></i>
      <span>Purchases (${{ is_numeric($purchaseTotal) ? number_format((float)$purchaseTotal, 2) : $purchaseTotal }})</span>
    </a>

    {{-- Riders / Following modals --}}
    <a class="custom-button" href="javascript:void(0)" data-toggle="modal" data-target="#exampleModalLong">
      <i class="fa fa-users" aria-hidden="true"></i>
      <span>Riders ({{ $ridersCount }})</span>
    </a>

    <a class="custom-button" href="javascript:void(0)" data-toggle="modal" data-target="#user-rider">
      <i class="fa fa-user-plus" aria-hidden="true"></i>
      <span>Following ({{ $followingCount }})</span>
    </a>

    {{-- Profile Picture modal --}}
    <a class="custom-button" href="javascript:void(0)" data-toggle="modal" data-target="#profile-imageModal">
      <i class="fa fa-picture-o" aria-hidden="true"></i>
      <span>Profile Picture</span>
    </a>

    {{-- Edit Account --}}
    <a class="custom-button" href="{{ route('buyer.edit') }}">
      <i class="fa fa-pencil-square" aria-hidden="true"></i>
      <span>Edit Account</span>
    </a>

    {{-- Messages --}}
    <a class="custom-button" href="{{ route('buyer.chatMessagees') }}">
      <i class="fa fa-comments" aria-hidden="true"></i>
      <span>Messages</span>
      {{-- Optional: if you have unread count helper, render badge here --}}
      {{-- <span class="unread-msg">{{ buyerUnreadCount($userId) }}</span> --}}
    </a>

    {{-- Public Profile manager --}}
    <a class="custom-button" href="{{ route('buyer.profile.show') }}" aria-label="Manage public profile">
      <i class="fa fa-id-card" aria-hidden="true"></i>
      <span>Manage Public Profile</span>
    </a>

    {{-- Public profile view (only render if token/slug exists) --}}
    @if(!empty($publicProfileSlug))
      <div class="sidebar-btn">
        <a class="cta" target="_blank" rel="noopener"
           href="{{ route('buyer-public-profile', $publicProfileSlug) }}">
          See Public Profile
        </a>
      </div>
    @endif

    {{-- Livestream buttons (future-ready; keep off unless routes are live) --}}
    {{--
    <div class="sidebar-btn">
      <a class="cta" target="_blank" rel="noopener" href="{{ route('livestream.live-page') }}">Go Live</a>
      <a class="cta" target="_blank" rel="noopener" href="{{ route('livestream.live-page-view') }}">Live Video</a>
    </div>
    --}}
  </div>
</div>

{{-- keep includes outside of <a> tags; prior snippet had broken nesting --}}
@include('frontend.sidebar.riders')

{{-- REQUIRED in layouts.talent.blade.php (ONLY place @vite should exist):
@routes
@vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
@stack('head')
...
@stack('scripts')
--}}
