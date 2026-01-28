{{-- 2026-optimized chat thread renderer (incoming + outgoing)
     Fixes/Upgrades:
     - No raw PHP tags; uses Blade/@php
     - Robust media detection via pathinfo + strtolower (no explode bugs)
     - Escapes message text/usernames
     - Safer null handling for public_profile/profile_pic
     - Correct avatar source for Auth user (no receiver-based conditional)
     - Adds alt/aria + lazy loading + noopener
     - Supports common image/video extensions; fallback link for unknown
--}}

@php
  $auth = auth()->user();
  $authId = (int) ($auth?->id ?? 0);

  // Receiver data (the person you're chatting with)
  $receiverName = (string) data_get($receiver, 'username', 'User');
  $receiverRolePath = ((int) data_get($receiver, 'role_id') === 3) ? 'buyer' : 'seller';
  $receiverPublic = (string) data_get($receiver, 'public_profile', '');
  $receiverProfileUrl = $receiverPublic !== '' ? url($receiverRolePath.'/'.$receiverPublic) : 'javascript:void(0)';

  $receiverPic = data_get($receiver, 'profile_pic')
    ? asset($receiver->profile_pic)
    : asset('assets/images/buyer/b-acount.png');

  // Auth user (me)
  $authRolePath = ((int) data_get($auth, 'role_id') === 3) ? 'buyer' : 'seller';
  $authPublic = (string) data_get($auth, 'public_profile', '');
  $authProfileUrl = $authPublic !== '' ? url($authRolePath.'/'.$authPublic) : 'javascript:void(0)';

  $authPic = data_get($auth, 'profile_pic')
    ? asset($auth->profile_pic)
    : asset('assets/images/buyer/b-acount.png');

  $fallbackPic = asset('assets/images/buyer/b-acount.png');

  $imgExts = ['jpg','jpeg','png','gif','webp','bmp','svg'];
  $vidExts = ['mp4','webm','ogg','mov','m4v','mkv'];
@endphp

@foreach(($messages ?? []) as $mess)
  @php
    $isIncoming = (int)($mess->received_by ?? 0) === $authId;

    $createdAt = !empty($mess->created_at)
      ? \Carbon\Carbon::parse($mess->created_at)->format('m/d/Y g:i A')
      : '';

    $text = (string) ($mess->message ?? '');

    $mediaPath = (string) ($mess->message_media ?? '');
    $hasMedia  = $mediaPath !== '';
    $ext = $hasMedia ? strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION)) : '';
    $isImage = $hasMedia && in_array($ext, $imgExts, true);
    $isVideo = $hasMedia && in_array($ext, $vidExts, true);
    $mediaUrl = $hasMedia ? asset($mediaPath) : '';
  @endphp

  <div class="direct-chat-msg{{ $isIncoming ? '' : ' right' }}" data-message-id="{{ (int)($mess->id ?? 0) }}">
    <div class="direct-chat-info clearfix">
      @if($isIncoming)
        <span class="direct-chat-name pull-left">{{ e($receiverName) }}</span>
        @if($createdAt)
          <span class="direct-chat-timestamp pull-right">{{ $createdAt }}</span>
        @endif
      @else
        <span class="direct-chat-name pull-right">{{ e((string) data_get($auth, 'username', 'Me')) }}</span>
        @if($createdAt)
          <span class="direct-chat-timestamp pull-left">{{ $createdAt }}</span>
        @endif
      @endif
    </div>

    {{-- Avatar (links to public profile if available) --}}
    @if($isIncoming)
      <a
        href="{{ $receiverProfileUrl }}"
        target="_blank"
        rel="noopener"
        data-turbolinks="false"
        style="display:inline;padding:0;border:none;"
        aria-label="Open {{ e($receiverName) }} public profile"
      >
        <img
          class="direct-chat-img"
          src="{{ $receiverPic }}"
          alt="{{ e($receiverName) }}"
          loading="lazy"
          onerror="this.onerror=null;this.src='{{ $fallbackPic }}';"
        >
      </a>
    @else
      <a
        href="{{ $authProfileUrl }}"
        target="_blank"
        rel="noopener"
        data-turbolinks="false"
        style="display:inline;padding:0;border:none;"
        aria-label="Open my public profile"
      >
        <img
          class="direct-chat-img"
          src="{{ $authPic }}"
          alt="{{ e((string) data_get($auth, 'username', 'Me')) }}"
          loading="lazy"
          onerror="this.onerror=null;this.src='{{ $fallbackPic }}';"
        >
      </a>
    @endif

    <div class="direct-chat-text">
      @if($text !== '')
        <span style="display:block;">{{ e($text) }}</span>
      @endif

      @if($hasMedia)
        <div class="direct-chat-media" style="margin-top:10px;">
          @if($isImage)
            <a href="{{ $mediaUrl }}" target="_blank" rel="noopener" aria-label="Open image attachment">
              <img
                src="{{ $mediaUrl }}"
                alt="Attachment"
                loading="lazy"
                style="max-width:200px;width:100%;height:auto;border-radius:8px;"
                onerror="this.onerror=null;this.style.display='none';"
              >
            </a>
          @elseif($isVideo)
            <video
              controls
              preload="metadata"
              playsinline
              style="max-width:200px;width:100%;height:auto;min-height:160px;border-radius:8px;"
              aria-label="Video attachment"
            >
              <source src="{{ $mediaUrl }}" type="video/{{ $ext === 'mp4' ? 'mp4' : $ext }}">
              Your browser does not support HTML5 video.
            </video>
            <div style="margin-top:6px;">
              <a href="{{ $mediaUrl }}" target="_blank" rel="noopener">Open video</a>
            </div>
          @else
            <a href="{{ $mediaUrl }}" target="_blank" rel="noopener">Open attachment</a>
          @endif
        </div>
      @endif
    </div>
  </div>
@endforeach
