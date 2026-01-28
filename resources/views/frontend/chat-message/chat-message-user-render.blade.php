{{-- 2026-optimized message list row
  Improvements:
  - Removes inline styles where possible; keeps minimal to avoid layout break
  - Uses role->route mapping safely
  - Escapes output (username/message)
  - Adds a11y (alt text, aria-labels)
  - Robust date handling
  - Uses event-safe JS calls (quoted strings, ints)
  - Adds lazy-loading + fallback avatar
--}}

@php
  $fallbackPic = asset('assets/images/buyer/b-acount.png');

  // Map role -> profile base path
  $profileBase = match ((int)($mess->role_id ?? 0)) {
    3 => 'buyer',
    4 => 'seller',
    default => null,
  };

  $profileSlug = (string)($mess->public_profile ?? '');
  $profileUrl  = ($profileBase && $profileSlug)
    ? url($profileBase . '/' . $profileSlug)
    : 'javascript:void(0);';

  $avatar = !empty($mess->profile_pic) ? asset($mess->profile_pic) : $fallbackPic;

  $username = (string)($mess->username ?? 'User');
  $message  = (string)($mess->message ?? '');

  $createdAt = '';
  if (!empty($mess->created_at)) {
    try {
      $createdAt = \Carbon\Carbon::parse($mess->created_at)->format('m/d/Y g:i A');
    } catch (\Throwable $e) {
      $createdAt = '';
    }
  }

  $sentBy = (int)($mess->sent_by ?? 0);
  $msgId  = (int)($mess->id ?? 0);
@endphp

@foreach($messages as $mess)
  @php
    // re-bind per-iteration (Blade scope)
    $fallbackPic = asset('assets/images/buyer/b-acount.png');
    $profileBase = match ((int)($mess->role_id ?? 0)) { 3 => 'buyer', 4 => 'seller', default => null };
    $profileSlug = (string)($mess->public_profile ?? '');
    $profileUrl  = ($profileBase && $profileSlug) ? url($profileBase.'/'.$profileSlug) : 'javascript:void(0);';
    $avatar      = !empty($mess->profile_pic) ? asset($mess->profile_pic) : $fallbackPic;
    $username    = (string)($mess->username ?? 'User');
    $message     = (string)($mess->message ?? '');
    $createdAt   = '';
    if (!empty($mess->created_at)) {
      try { $createdAt = \Carbon\Carbon::parse($mess->created_at)->format('m/d/Y g:i A'); } catch (\Throwable $e) { $createdAt = ''; }
    }
    $sentBy      = (int)($mess->sent_by ?? 0);
    $msgId       = (int)($mess->id ?? 0);
  @endphp

  <div class="get-all-users" style="margin-bottom:15px;" data-mid="{{ $msgId }}" data-sid="{{ $sentBy }}">
    <div class="col-sm-3 col-md-3 col-xs-3 get-all-users-mob1">
      <a
        target="_blank"
        rel="noopener"
        href="{{ $profileUrl }}"
        data-turbolinks="false"
        aria-label="Open {{ e($username) }} public profile"
      >
        <img
          class="sidebar-pic"
          src="{{ $avatar }}"
          alt="{{ e($username) }} avatar"
          loading="lazy"
          onerror="this.onerror=null;this.src='{{ $fallbackPic }}';"
        >
      </a>
    </div>

    <div class="col-sm-8 col-md-8 col-xs-8 get-all-users-mob2" style="cursor:pointer;margin-left:-15px;">
      <p class="ttlusr" style="margin: -7px 0 0 0;">{{ e($username) }}</p>

      @if($createdAt)
        <p class="msg-time" style="margin: -7px 0 0 0; font-size:11px !important; color:#999 !important;">
          {{ $createdAt }}
        </p>
      @endif

      <p class="faded-text" style="text-align:left;margin: -7px 0 0 0; color:#777 !important;">
        {{ e($message) }}
      </p>
    </div>

    <div class="col-sm-1 col-md-1 col-xs-1" style="cursor:pointer;margin-right:-15px;">
      <div class="message-point">
        <span class="message-check">
          <input
            type="checkbox"
            name="remember"
            data-sid="{{ $sentBy }}"
            data-mid="{{ $msgId }}"
            aria-label="Select message from {{ e($username) }}"
          >
        </span>

        <span class="message-del">
          <a
            href="javascript:void(0);"
            data-turbolinks="false"
            aria-label="Delete message"
            onclick="return deletemessage({{ $sentBy }}, {{ $msgId }});"
          >
            <i class="fa fa-trash" aria-hidden="true"></i>
          </a>
        </span>
      </div>
    </div>
  </div>
@endforeach
