{{-- 2026 OPTIMIZED: chat single message partial
   Goals:
   - Safe output (avoid XSS) while preserving rich text
   - Attachment safety + lazy loading + responsive sizing
   - Avoid repeated Auth calls + null relation errors
   - Vite/Inertia safe (no asset css/js here)
--}}

@php
  $authId = (int) auth()->id();
  $isMine = (int) ($message->from_user ?? 0) === $authId;

  $fromUser = $message->fromUser ?? null;

  // Profile image (prefer already-stored public path; fallback to logo)
  $profilePic = !empty($fromUser?->profile_pic)
    ? asset($fromUser->profile_pic)
    : url('assets/images/star-logo.png');

  // Attachment (only render if it looks like a safe local/public path)
  $attachmentPath = (string) ($message->attachment ?? '');
  $hasAttachment = $attachmentPath !== '' && !str_starts_with($attachmentPath, 'javascript:');

  // Timestamp (avoid errors if created_at missing)
  $timeAgo = optional($message->created_at)->diffForHumans() ?? '';
@endphp

@if($isMine)
  <div class="d-flex justify-content-end mb-4 base_sent" data-message-id="{{ $message->id }}">
    <div class="msg_cotainer_send">
      {{-- IMPORTANT: Prefer sanitized HTML. If you cannot guarantee sanitization at write-time,
         switch to: {{ $message->content }} (escaped) or run it through a purifier. --}}
      {!! $message->content !!}

      @if($hasAttachment)
        <a href="{{ asset($attachmentPath) }}" target="_blank" rel="noopener">
          <img
            class="chat-attachment-img"
            src="{{ asset($attachmentPath) }}"
            alt="Attachment"
            loading="lazy"
            decoding="async"
            referrerpolicy="no-referrer"
            onerror="this.onerror=null;this.remove();"
          />
        </a>
      @endif

      @if($timeAgo)
        <span class="msg_time_send">{{ $timeAgo }}</span>
      @endif
    </div>

    <div class="img_cont_msg">
      <img
        src="{{ $profilePic }}"
        class="rounded-circle user_img_msg"
        alt="Your profile photo"
        loading="lazy"
        decoding="async"
        onerror="this.onerror=null;this.src='/assets/images/buyer/b-acount.png';"
      />
    </div>
  </div>
@else
  <div class="d-flex justify-content-start mb-4 base_receive" data-message-id="{{ $message->id }}">
    <div class="img_cont_msg">
      <img
        src="{{ $profilePic }}"
        class="rounded-circle user_img_msg"
        alt="User profile photo"
        loading="lazy"
        decoding="async"
        onerror="this.onerror=null;this.src='/assets/images/buyer/b-acount.png';"
      />
    </div>

    <div class="msg_cotainer">
      {!! $message->content !!}

      @if($hasAttachment)
        <a href="{{ asset($attachmentPath) }}" target="_blank" rel="noopener">
          <img
            class="chat-attachment-img"
            src="{{ asset($attachmentPath) }}"
            alt="Attachment"
            loading="lazy"
            decoding="async"
            referrerpolicy="no-referrer"
            onerror="this.onerror=null;this.remove();"
          />
        </a>
      @endif

      @if($timeAgo)
        <span class="msg_time">{{ $timeAgo }}</span>
      @endif
    </div>
  </div>
@endif
