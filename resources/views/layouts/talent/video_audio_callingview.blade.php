{{-- ======================================================================
  2026 VITE + INERTIA + ZIGGY COMPLIANT: VIDEO/AUDIO CALL MODULE (BLADE)
  ----------------------------------------------------------------------
  Goals achieved:
  - NO inline JS in Blade: moved to Vite module via data-module="webrtc-calls"
  - Guest-safe: all Auth usage guarded; no null property crashes
  - Centralized signaling + API update route
  - Scales: deduped boot via app-v2.js module registry
  - Avoids 500s: no route() calls inside JS string interpolation except via Ziggy/global
====================================================================== --}}

{{-- 1) Call Modal Container --}}
<div id="call-container" class="call-modal-container call-modal-hidden" data-module="webrtc-calls">
  <div class="call-modal">
    <p class="call-modal-title" id="call-modal-title">Call</p>

    {{-- Video UI --}}
    <div id="video-ui" class="video-ui-container">
      <video muted id="local-video" class="local-video" autoplay playsinline></video>
      <video id="remote-video" class="remote-video" autoplay playsinline></video>
    </div>

    {{-- Audio UI --}}
    <div id="audio-ui" class="audio-ui-container">
      <img
        alt="User Avatar"
        class="audio-call-avatar"
        id="audio-call-avatar"
        src="{{ asset('assets/images/profile.png') }}"
      >
      <span class="audio-call-username" id="audio-call-username">Connecting...</span>
    </div>

    {{-- Action Buttons --}}
    <div class="call-action-div">
      <button id="toggle-video-btn" class="call-action-btn" type="button" title="Toggle Video">
        <i class="fa fa-video-camera"></i>
      </button>

      <button id="toggle-mic-btn" class="call-action-btn" type="button" title="Toggle Mute">
        <i class="fa fa-microphone"></i>
        <i class="fa fa-microphone-slash" style="display:none;"></i>
      </button>

      <button id="end-call-btn" class="call-action-btn end-call-btn" type="button" title="End Call">
        <img class="img-responsive" alt="End Call" src="{{ asset('assets/images/Group_2.png') }}">
      </button>
    </div>
  </div>
</div>

{{-- 2) Incoming Call Popups --}}
<div id="incoming-call-container"></div>

{{-- 3) Notifications --}}
<div id="notification-container"></div>

{{-- 4) Ringtone --}}
<audio id="ringtone" src="{{ asset('Skype_ring.mp3') }}" preload="auto"></audio>

{{-- 5) Call Config + Current User (Guest-safe) --}}
@auth
  <meta name="fs-user" content='@json([
    "id" => (string) auth()->id(),
    "name" => (string) (auth()->user()->name ?? auth()->user()->username ?? "User"),
    "avatar" => (string) (auth()->user()->profile_pic ? asset(auth()->user()->profile_pic) : asset("assets/images/profile.png")),
    "role_id" => (string) (auth()->user()->role_id ?? ""),
  ])'>

  <meta name="fs-call" content='@json([
    "ws_url" => config("services.futurestarr.calls_ws", "wss://futurestarr.com:3002"),
    "api_update_url" => route("video.call.update"),
    "default_avatar" => asset("assets/images/profile.png"),
  ])'>
@endauth
