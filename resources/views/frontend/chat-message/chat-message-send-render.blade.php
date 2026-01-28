{{-- 2026-optimized outgoing (right) chat bubble
   Fixes/Upgrades:
   - Robust extension detection (pathinfo + strtolower) instead of explode
   - Escapes message content
   - Better a11y + lazy loading
   - Supports more image/video types + safe fallback link
   - Avoids empty name span; keeps layout with aria-hidden
--}}

@php
  $fallbackPic = asset('assets/images/buyer/b-acount.png');

  $createdAt = !empty($mess->created_at)
    ? \Carbon\Carbon::parse($mess->created_at)->format('m/d/Y g:i A')
    : '';

  $avatar = !empty($mess->profile_pic) ? asset($mess->profile_pic) : $fallbackPic;

  $text = (string)($mess->message ?? '');

  $mediaPath = (string)($mess->message_media ?? '');
  $hasMedia  = $mediaPath !== '';
  $ext       = $hasMedia ? strtolower(pathinfo($mediaPath, PATHINFO_EXTENSION)) : '';

  $imgExts = ['jpg','jpeg','png','gif','webp','bmp','svg'];
  $vidExts = ['mp4','webm','ogg','mov','m4v','mkv'];

  $isImage = $hasMedia && in_array($ext, $imgExts, true);
  $isVideo = $hasMedia && in_array($ext, $vidExts, true);

  $mediaUrl = $hasMedia ? asset($mediaPath) : '';
@endphp

<div class="direct-chat-msg right" data-message-id="{{ (int)($mess->id ?? 0) }}">
  <div class="direct-chat-info clearfix">
    <span class="direct-chat-name pull-right" aria-hidden="true">&nbsp;</span>
    @if($createdAt)
      <span class="direct-chat-timestamp pull-left">{{ $createdAt }}</span>
    @endif
  </div>

  <img
    class="direct-chat-img"
    src="{{ $avatar }}"
    alt="My avatar"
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
          <a href="{{ $mediaUrl }}" target="_blank" rel="noopener">Open attachment</a>
        @endif
      </div>
    @endif
  </div>
</div>
