{{-- resources/views/frontend/sidebar/seller.blade.php (RE-OPTIMIZED 2026: Vite/Ziggy/Inertia-safe) --}}
{{-- IMPORTANT:
   - This partial should NOT declare @section('javascript') because it gets included inside many pages.
   - Use @push('scripts') / @push('head') instead to avoid section collisions + missing scripts (common 500/blank-page cause).
   - layouts.talent must load app-v2 via @vite and include csrf meta.
--}}

@php
  $viewerId = Auth::check() ? Auth::id() : null;
  $username = Auth::check() ? (Auth::user()->username ?? '') : '';
  $publicProfileSlug = Auth::check() ? (Auth::user()->public_profile ?? null) : null;

  $ridersCount = $viewerId ? count(riders($viewerId)) : 0;
  $followingCount = $viewerId ? count(following($viewerId)) : 0;

  // If dailySales() can ever throw, guard it
  try {
    $dailySalesCount = $viewerId ? (int) dailySales() : 0;
  } catch (\Throwable $e) {
    $dailySalesCount = 0;
  }

  $publicProfileUrl = $publicProfileSlug
      ? route('seller-public-profile', $publicProfileSlug)
      : 'javascript:void(0)';
@endphp

@push('head')
<style>
  /* NOTE: move into resources/css/app-v2.css when convenient */
  .view{
    border:none !important;
    background:transparent !important;
    color:#000 !important;
  }
  .sidebar-btn{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:space-between;
  }
  .sidebar-btn a{
    flex-basis:47%;
  }
  .sidebar-btn a.full{
    flex-basis:100%;
  }
</style>
@endpush

<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">
  <h3 class="user-indentify" style="margin-top:0!important;">
    <span class="user-icon"><i class="fa fa-user" aria-hidden="true"></i></span>
    {{ $username }}
  </h3>

  <div class="buyer-sidebar">
    {{-- Inbox (count loaded via app-v2 script below) --}}
    <a class="custom-button" href="{{ route('seller.chatMessagees') }}">
      <i class="fa fa-envelope" aria-hidden="true"></i>
      <span>
        Inbox
        <span class="msg-count-out">(<span class="msg-count">0</span>)</span>
      </span>
    </a>

    {{-- Sales --}}
    <a class="custom-button" href="javascript:void(0)" aria-disabled="true">
      <i class="fa fa-shopping-cart" aria-hidden="true"></i>
      <span>Sales ({{ $dailySalesCount }})</span>
    </a>

    {{-- Riders (Bootstrap 5 attributes) --}}
    <a class="custom-button" data-bs-toggle="modal" data-bs-target="#exampleModal" href="javascript:void(0)">
      <i class="fa fa-users" aria-hidden="true"></i>
      <span>Riders ({{ $ridersCount }})</span>
    </a>

    {{-- Following (Bootstrap 5 attributes) --}}
    <a class="custom-button" data-bs-toggle="modal" data-bs-target="#followingmodal" href="javascript:void(0)">
      <i class="fa fa-user-plus" aria-hidden="true"></i>
      <span>Following ({{ $followingCount }})</span>
    </a>

    {{-- Awards (migrate modal triggers to BS5; keep BS3 only if the app still uses it) --}}
    <a class="custom-button" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#seller-dashboard-award-modal">
      <i class="fa fa-trophy" aria-hidden="true" style="color:#ebc205;"></i>
      <span>Awards ({{ Auth::check() ? getSellerTalentAward($viewerId) : 0 }})</span>
    </a>

    {{-- Profile image modal --}}
    <a class="custom-button" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#profile-imageModal">
      <i class="fa fa-picture-o" aria-hidden="true"></i>
      <span>Change Profile Picture</span>
    </a>

    {{-- Settings --}}
    <a class="custom-button" href="{{ route('seller.edit') }}">
      <i class="fa fa-cog" aria-hidden="true"></i>
      <span>Profile Setting</span>
    </a>

    {{-- Public Profile Manager --}}
    <a class="custom-button" href="{{ route('seller.public.profile') }}" alt="public-profile">
      <i class="fa fa-id-card" aria-hidden="true"></i>
      <span>Manage Public Profile</span>
    </a>

    <div class="sidebar-btn">
      <a
        class="margin-top full"
        style="background:#0f1d6b;color:#fff;padding:10px;font-weight:700;border-radius:5px;"
        target="_blank"
        rel="noopener"
        href="{{ $publicProfileUrl }}"
      >
        <i class="fa fa-eye" aria-hidden="true"></i>&nbsp;See Public Profile
      </a>

      {{-- Livestream entrypoint (keep route name stable) --}}
      <a
        class="margin-top"
        style="background:#0f1d6b;color:#fff;padding:10px;font-weight:700;border-radius:5px;"
        target="_blank"
        rel="noopener"
        href="{{ route('livestream.live-page') }}"
      >
        <i class="fa fa-video-camera" aria-hidden="true"></i>&nbsp;Go Live
      </a>
    </div>
  </div>
</div>

{{-- Riders/Following modals partial (already re-optimized) --}}
@include('frontend.sidebar.riders')

@push('scripts')
<script>
/**
 * 2026/Vite-safe inbox count:
 * - No jQuery required.
 * - Uses CSRF meta (should exist in layouts.talent).
 * - Avoids @section collisions by using @push.
 */
(function () {
  const el = document.querySelector('.msg-count');
  if (!el) return;

  const url = @json(url('buyer-seller/inbox-message/same'));

  fetch(url, {
    method: 'GET',
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json'
    }
  })
  .then(r => r.json())
  .then(data => {
    if (typeof data?.count !== 'undefined') el.textContent = data.count;
  })
  .catch(() => {
    // If toastr exists, use it; otherwise fail silently.
    if (window.toastr) toastr.error('Unable to load inbox count.');
  });
})();
</script>
@endpush
