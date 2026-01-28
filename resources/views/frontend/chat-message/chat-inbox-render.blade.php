{{-- 2026-optimized message list item loop (Blade)
     Fixes/Upgrades:
     - Removes broken inline JS args (was unquoted + not escaped)
     - Uses data-* attributes instead of onclick string building
     - Single URL resolver for buy/sell/other
     - Escapes user-provided fields (username/message)
     - Hides unread badge when 0
     - Adds aria-labels + safer fallbacks
     - Uses Carbon formatting safely (optional: diffForHumans)
--}}

@php
  $cond = $cond ?? null;

  $baseUrl = match ($cond) {
    'buy'  => url('/buyer/message'),
    'sell' => url('/seller/message'),
    default => 'javascript:void(0)',
  };
@endphp

@foreach(($data['messages'] ?? []) as $mess)
  @php
    $username = (string) ($mess->username ?? '');
    $sentBy   = (int) ($mess->sent_by ?? 0);
    $userId   = (int) ($mess->user_id ?? 0);

    $profilePic = !empty($mess->profile_pic)
      ? asset($mess->profile_pic)
      : asset('assets/images/buyer/b-acount.png');

    $fallbackPic = asset('assets/images/buyer/b-acount.png');

    $unread = (int) ($mess->message_count ?? 0);
    $isOnline = \Illuminate\Support\Facades\Cache::has('user_is_online_' . $userId);

    $createdAt = !empty($mess->created_at)
      ? \Carbon\Carbon::parse($mess->created_at)->format('m/d/Y g:i A')
      : '';

    $snippet = (string) ($mess->message ?? '');
  @endphp

  <a
    href="{{ $baseUrl }}"
    class="user_img"
    data-turbolinks="false"
    data-cond="{{ e((string)$cond) }}"
    data-username="{{ e($username) }}"
    data-sent-id="{{ $sentBy }}"
    aria-label="Open conversation with {{ e($username) }}"
    onclick="return (typeof getMessage === 'function') ? getMessage(this.dataset.username, this.dataset.sentId) : true;"
  >
    <div class="chat_list">
      <div class="chat_people">
        <div class="chat_img {{ $isOnline ? 'online' : '' }}">
          <img
            src="{{ $profilePic }}"
            alt="{{ e($username) }}"
            loading="lazy"
            referrerpolicy="no-referrer"
            onerror="this.onerror=null;this.src='{{ $fallbackPic }}';"
          >
        </div>

        <div class="chat_ib">
          <h5>
            {{ e($username) }}

            @if($unread > 0)
              <span class="unread-msg" aria-label="{{ $unread }} unread messages">
                {{ $unread }}
              </span>
            @endif

            @if($createdAt)
              <span class="chat_date">{{ $createdAt }}</span>
            @endif
          </h5>

          <p>{{ e(\Illuminate\Support\Str::limit($snippet, 120)) }}</p>
        </div>
      </div>
    </div>
  </a>
@endforeach
// Optional 2026 helper (recommended): attach once instead of inline onclick
// document.addEventListener('click', (e) => {
//   const a = e.target.closest('a.user_img');
//   if (!a) return;
//   if (typeof getMessage === 'function') {
//     e.preventDefault();
//     getMessage(a.dataset.username, a.dataset.sentId);
//   }
// });
