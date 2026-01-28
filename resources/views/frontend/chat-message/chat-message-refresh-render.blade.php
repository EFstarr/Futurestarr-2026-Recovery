{{-- 2026-optimized incoming (received) message renderer
     Improvements:
     - Escapes message content
     - Robust media type detection (pathinfo + strtolower)
     - Safer null handling for $receiver fields
     - Adds alt/aria + lazy loading
     - Avoids brittle explode('.')[1] + uppercase checks
     - Supports common image/video extensions; falls back to download link
--}}

@php
  $authId = (int) auth()->id();

  $receiverName = (string) data_get($receiver, 'username', 'User');
  $receiverPic  = data_get($receiver, 'profile_pic')
    ? asset($receiver->profile_pic)
    : asset('assets/images/buyer/b-acount.png');

  $fallbackPic  = asset('assets/images/buyer/b-acount.png');

  $imgExts = ['jpg','jpeg','png','gif','webp','bmp','svg'];
  $vidExts = ['mp4','webm','ogg','mov','m4v','mkv'];
@endphp

@foreach(($messages ?? []) as $mess)
  @continue((int)($mess->received_by ?? 0) !== $authId)

  @php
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

  <div class="direct-chat-msg" data-message-id="{{ (int)($mess->id ?? 0) }}">
    <div class="direct-chat-info clearfix">
      <span class="direct-chat-name pull-left">{{ e($receiverName) }}</span>
      @if($createdAt)
        <span class="direct-chat-timestamp pull-right">{{ $createdAt }}</span>
      @endif
    </div>

    <img
      class="direct-chat-img"
      src="{{ $receiverPic }}"
      alt="{{ e($receiverName) }}"
      loading="lazy"
      onerror="this.onerror=null;this.src='{{ $fallbackPic }}';"
    >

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
            <a href="{{ $mediaUrl }}" target="_blank" rel="noopener" aria-label="Open attachment">
              Open attachment
            </a>
          @endif
        </div>
      @endif
    </div>
  </div>
@endforeach
