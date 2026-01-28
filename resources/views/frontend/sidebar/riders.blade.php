{{-- resources/views/frontend/sidebar/riders.blade.php (RE-OPTIMIZED 2026: Vite/Ziggy/Inertia safe) --}}
@php
  $viewerId = Auth::check() ? Auth::id() : null;

  $riders = $viewerId ? riders($viewerId) : collect();
  $following = $viewerId ? following($viewerId) : collect();

  /**
   * Safe avatar resolver (prevents file_exists() bugs + broken relative paths)
   */
  $avatarUrl = function ($user) {
      $default = asset('assets/images/buyer/b-acount.png');

      $pic = $user->profile_pic ?? null;
      if (!$pic) return $default;

      $abs = public_path($pic);
      return is_file($abs) ? asset($pic) : $default;
  };

  /**
   * Safe public profile route resolver
   */
  $publicProfileUrl = function ($user) {
      $public = $user->public_profile ?? null;
      if (!$public) return 'javascript:void(0)';

      return match ($user->role ?? null) {
          'seller' => route('seller-public-profile', $public),
          'buyer'  => route('buyer-public-profile', $public),
          default  => 'javascript:void(0)',
      };
  };
@endphp

@push('head')
<style>
  /* NOTE: move into app-v2.css when convenient */
  .modal-body{ overflow:auto; }

  .rider-main-block{
    width:100%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    margin-bottom:8px;
  }
  .rider-main-block > div{ margin:0; }

  .avatar-seller-rider{ width:70px; flex:0 0 70px; }
  .avatar-seller-rider img{
    width:50px; height:50px;
    border-radius:999px;
    object-fit:cover;
    display:block;
  }

  .name-seller-rider{ flex:1 1 auto; min-width: 0; }
  .name-seller-rider p{ margin:0; color:#fff; font-weight:700; text-transform:uppercase; }

  .seller-buyer{ width:120px; text-align:center; }
  .seller-buyer p{ margin:0; color:#fff !important; font-weight:700; text-transform:uppercase; }

  .following-btn{ width:150px; text-align:right; }

  .pop-bg{
    background:#2C3150;
    border:1px solid #2C3150;
    border-radius:8px;
    padding:10px;
  }

  .riders-list a.btn.btn-info{
    background:#21a6bb;
    border:none;
    padding:10px 18px !important;
  }

  @media (max-width:960px){
    .rider-main-block{ flex-wrap:wrap; }
    .seller-buyer, .following-btn{ width:48%; text-align:left; }
    .following-btn{ text-align:right; }
  }
  @media (max-width:450px){
    .seller-buyer, .following-btn{ width:100%; text-align:left; }
    .avatar-seller-rider{ width:70px; }
  }
</style>
@endpush

{{-- =========================
     Riders Modal (Bootstrap 5)
     ========================= --}}
<div class="modal fade riders-list" id="exampleModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Riders ({{ $riders->count() }})</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="container">
          <div class="row">
            @if($riders->count())
              @foreach($riders as $value)
                @php
                  $profileLink = $publicProfileUrl($value);
                  $img = $avatarUrl($value);
                @endphp

                <div class="rider-main-block pop-bg">
                  <div class="avatar-seller-rider">
                    <a href="{{ $profileLink }}" target="_blank" rel="noopener">
                      <img src="{{ $img }}" alt="User avatar" loading="lazy" decoding="async">
                    </a>
                  </div>

                  <div class="name-seller-rider">
                    <p>{{ ($value->first_name ?? '').' '.($value->last_name ?? '') }}</p>
                  </div>

                  <div class="seller-buyer seller">
                    <p>{{ $value->role ?? '' }}</p>
                  </div>

                  <div class="following-btn">
                    <a style="background:green;" type="button" class="btn btn-info" href="javascript:void(0)">Followers</a>
                  </div>
                </div>
              @endforeach
            @else
              <div class="mb-5 text-center" style="width:100%;">
                <img src="{{ asset('assets/images/No_data.png') }}" alt="No Data">
                <h4 class="text-center text-danger">No Riders yet!</h4>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- =========================
     Following Modal (Bootstrap 5)
     Use THIS ONE going forward.
     ========================= --}}
<div class="modal fade riders-list" id="followingmodal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="followingmodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="followingmodalLabel">Following ({{ $following->count() }})</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <div class="container">
          <div class="row">
            @if($following->count())
              @foreach($following as $value)
                @php
                  $profileLink = $publicProfileUrl($value);
                  $img = $avatarUrl($value);

                  // Use encrypted ids exactly once; avoid repeating inline crypto in multiple places
                  $followedEnc = Crypt::encryptString($value->user_id);
                  $viewerEnc = $viewerId ? Crypt::encryptString($viewerId) : null;

                  $unfollowUrl = $viewerEnc
                      ? route('unfollow.user', [$followedEnc, $viewerEnc])
                      : 'javascript:void(0)';
                @endphp

                <div class="rider-main-block pop-bg">
                  <div class="avatar-seller-rider">
                    <a href="{{ $profileLink }}" target="_blank" rel="noopener">
                      <img src="{{ $img }}" alt="User avatar" loading="lazy" decoding="async">
                    </a>
                  </div>

                  <div class="name-seller-rider">
                    <p>{{ ($value->first_name ?? '').' '.($value->last_name ?? '') }}</p>
                  </div>

                  <div class="seller-buyer buyer">
                    <p>{{ $value->role ?? '' }}</p>
                  </div>

                  <div class="following-btn">
                    <a
                      style="background:green;"
                      type="button"
                      class="btn btn-info js-unfollow"
                      href="javascript:void(0)"
                      id="un-follow-{{ $followedEnc }}"
                      data-url="{{ $unfollowUrl }}"
                      title="unfollow"
                    >Following</a>
                  </div>
                </div>
              @endforeach
            @else
              <div class="mb-5 text-center" style="width:100%;">
                <img src="{{ asset('assets/images/No_data.png') }}" alt="No Data">
                <h4 class="text-center text-danger">You are not following anyone yet!</h4>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- =========================
     LEGACY Bootstrap 3 modal (DUPLICATE)
     Recommendation: delete after confirming no callers use #user-rider.
     If you MUST keep temporarily, keep it but do not add new features to it.
     ========================= --}}
{{-- <div class="modal fade riders-list" id="user-rider" tabindex="-1" role="dialog"> ... </div> --}}

@push('scripts')
<script>
/**
 * Vite-friendly: no jQuery required.
 * If legacy pages still load jQuery, this still works.
 */
document.addEventListener('click', async (e) => {
  const btn = e.target.closest('.js-unfollow');
  if (!btn) return;

  const url = btn.getAttribute('data-url');
  if (!url || url === 'javascript:void(0)') return;

  try {
    btn.setAttribute('aria-busy', 'true');

    const res = await fetch(url, {
      method: 'POST',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({})
    });

    // If your route expects GET, change method above. Prefer POST for state changes.
    const data = await res.json().catch(() => ({}));

    if (!res.ok) throw data;

    // Minimal UX: remove the block from DOM
    const card = btn.closest('.rider-main-block');
    if (card) card.remove();

    // Optional: update modal title count
    const title = document.querySelector('#followingmodalLabel');
    if (title) {
      const match = title.textContent.match(/\((\d+)\)/);
      if (match) {
        const n = Math.max(0, parseInt(match[1], 10) - 1);
        title.textContent = `Following (${n})`;
      }
    }

    // If toastr exists, use it; otherwise silent.
    if (window.toastr) toastr.success(data?.message || 'Unfollowed.');
  } catch (err) {
    if (window.toastr) toastr.error(err?.message || 'Unable to unfollow right now.');
  } finally {
    btn.removeAttribute('aria-busy');
  }
});
</script>
@endpush

{{-- IMPORTANT:
 - No @vite in this partial. layouts.talent must load app-v2 and include:
   <meta name="csrf-token" content="{{ csrf_token() }}">
   @routes
   @vite(['resources/css/app-v2.css','resources/js/app-v2.js'])
 - This refactor removes repeated file_exists() pitfalls that can cause 500s.
 - It also removes duplicate following modal (#user-rider) from the “source of truth”.
--}}
