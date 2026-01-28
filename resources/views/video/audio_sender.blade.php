{{-- resources/views/.../call-sender.blade.php --}}
@extends('layouts.talent')

@section('title', 'Call | Future Starr')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center py-10">
    <div class="container">
        <div class="max-w-xl mx-auto bg-white/90 backdrop-blur rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-extrabold text-gray-900">Calling…</h1>
                    <p class="text-sm text-gray-600 mt-1">Connecting audio call.</p>
                </div>

                <button
                    id="hangup-btn"
                    type="button"
                    class="inline-flex items-center justify-center rounded-full px-5 py-2.5 font-bold text-sm
                           bg-red-600 text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-200"
                >
                    Hang up
                </button>
            </div>

            {{-- Server-provided identities --}}
            <input type="hidden" id="username-input" value="{{ $id ?? '' }}">
            <input type="hidden" id="callee-name" value="{{ $full_name ?? '' }}">
            <input type="hidden" id="callee-avatar" value="{{ $avatar_url ?? '' }}">

            <div id="call-ui" class="mt-6">
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 text-center">
                    <div class="flex flex-col items-center justify-center">
                        <img
                            id="audio_callthisuser"
                            class="h-20 w-20 rounded-full object-cover border border-gray-200 shadow-sm"
                            src="{{ $avatar_url ?? 'https://www.futurestarr.com/assets/images/star-logo.png' }}"
                            alt="User"
                            onerror="this.src='/assets/images/star-logo.png'"
                        >
                        <span id="audio_callthisusername" class="mt-3 text-base font-bold text-gray-900">
                            {{ $full_name ?? 'User' }}
                        </span>
                        <span id="call-status" class="mt-1 text-sm text-gray-600">Dialing…</span>
                    </div>

                    <div class="mt-6 flex items-center justify-center gap-4">
                        <button
                            id="mute-audio-btn"
                            type="button"
                            class="inline-flex items-center justify-center rounded-full px-4 py-2 text-sm font-bold
                                   border border-gray-200 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200"
                            aria-pressed="false"
                        >
                            Mute
                        </button>
                    </div>
                </div>
            </div>

            {{-- audio-only: keep hidden video elements for streams --}}
            <video id="local-video" class="hidden" muted autoplay playsinline></video>
            <video id="remote-video" class="hidden" autoplay playsinline></video>

            <p class="text-xs text-gray-500 mt-5">
                If audio permission is blocked, allow microphone access and retry.
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
/**
 * Sender (caller) — 2026 safe:
 * - No full HTML doc in a Blade view
 * - No jQuery/bootstrap CDN
 * - Modern WebRTC: mediaDevices.getUserMedia + addTrack + ontrack
 * - WebSocket send guarded, cleanup on unload
 *
 * Signalling compatibility:
 * Your legacy server uses: store_user, store_offer, store_candidate, answer, candidate
 * This script keeps those message types so the backend doesn’t need changes.
 */

(() => {
  const WS_URL = "wss://futurestarr.com:3002";
  const ICE_SERVERS = [{ urls: [
    "stun:stun.l.google.com:19302",
    "stun:stun1.l.google.com:19302",
    "stun:stun2.l.google.com:19302",
  ]}];

  const usernameInput = document.getElementById('username-input');
  const localVideo = document.getElementById('local-video');
  const remoteVideo = document.getElementById('remote-video');
  const statusEl = document.getElementById('call-status');
  const muteBtn = document.getElementById('mute-audio-btn');
  const hangupBtn = document.getElementById('hangup-btn');

  let ws = null;
  let pc = null;
  let localStream = null;
  let username = (usernameInput?.value || "").toString().trim();
  let isMuted = false;
  let started = false;

  function setStatus(text) {
    if (statusEl) statusEl.textContent = text;
  }

  function safeSend(payload) {
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify({ ...payload, username }));
  }

  async function initWebSocket() {
    ws = new WebSocket(WS_URL);

    ws.onopen = () => {
      setStatus("Connected. Starting…");
      // legacy handshake
      safeSend({ type: "store_user" });
      startCall().catch((e) => {
        console.error(e);
        setStatus("Unable to start call");
        cleanup();
      });
    };

    ws.onmessage = (event) => {
      let data;
      try { data = JSON.parse(event.data); } catch { return; }
      if (!data || !data.type) return;

      switch (data.type) {
        case "answer":
          if (!pc || !data.answer) return;
          pc.setRemoteDescription(data.answer).catch((e) => console.error("setRemoteDescription:", e));
          break;

        case "candidate":
          if (!pc || !data.candidate) return;
          pc.addIceCandidate(data.candidate).catch(() => {});
          break;

        case "hangup":
          cleanup("Call ended");
          break;
      }
    };

    ws.onerror = () => setStatus("Connection error");
    ws.onclose = () => {
      if (started) setStatus("Disconnected");
    };
  }

  async function initPeer() {
    pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    pc.onicecandidate = (e) => {
      if (!e.candidate) return;
      // legacy signalling
      safeSend({ type: "store_candidate", candidate: e.candidate });
    };

    pc.onconnectionstatechange = () => {
      const s = pc.connectionState;
      if (s === "connected") setStatus("Live");
      if (s === "connecting") setStatus("Connecting…");
      if (s === "failed") setStatus("Connection failed");
      if (s === "disconnected") setStatus("Disconnected");
      if (s === "closed") setStatus("Closed");
    };

    pc.ontrack = (event) => {
      const [stream] = event.streams || [];
      if (stream && remoteVideo) remoteVideo.srcObject = stream;
    };
  }

  async function initMedia() {
    localStream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
    if (localVideo) localVideo.srcObject = localStream;

    localStream.getTracks().forEach((t) => pc.addTrack(t, localStream));
  }

  async function createAndSendOffer() {
    const offer = await pc.createOffer();
    await pc.setLocalDescription(offer);

    // legacy signalling
    safeSend({ type: "store_offer", offer });
  }

  async function startCall() {
    if (started) return;
    started = true;

    if (!username) {
      setStatus("Missing call id");
      return;
    }

    setStatus("Requesting microphone…");
    await initPeer();
    await initMedia();

    setStatus("Dialing…");
    await createAndSendOffer();
  }

  function toggleMute() {
    if (!localStream) return;
    const track = localStream.getAudioTracks()[0];
    if (!track) return;

    isMuted = !isMuted;
    track.enabled = !isMuted;

    if (muteBtn) {
      muteBtn.textContent = isMuted ? "Unmute" : "Mute";
      muteBtn.setAttribute("aria-pressed", isMuted ? "true" : "false");
    }
  }

  function cleanup(message) {
    if (message) setStatus(message);

    try { safeSend({ type: "hangup" }); } catch {}

    if (pc) {
      try { pc.getSenders().forEach(s => s.track && s.track.stop()); } catch {}
      try { pc.close(); } catch {}
      pc = null;
    }

    if (localStream) {
      try { localStream.getTracks().forEach(t => t.stop()); } catch {}
      localStream = null;
    }

    if (ws) {
      try { ws.close(); } catch {}
      ws = null;
    }

    started = false;
  }

  // UI events
  muteBtn?.addEventListener('click', toggleMute);
  hangupBtn?.addEventListener('click', () => cleanup("Call ended"));

  // Auto-start quickly (replaces setTimeout + callback chain)
  window.setTimeout(() => {
    if (!username) { setStatus("Missing call id"); return; }
    setStatus("Connecting…");
    initWebSocket().catch((e) => {
      console.error(e);
      setStatus("Unable to connect");
      cleanup();
    });
  }, 300);

  window.addEventListener('beforeunload', () => cleanup());
})();
</script>
@endpush
