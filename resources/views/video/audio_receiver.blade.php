{{-- resources/views/.../call-accept.blade.php --}}
@extends('layouts.talent')

@section('title', 'Call | Future Starr')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center py-10">
    <div class="container">
        <div class="max-w-xl mx-auto bg-white/90 backdrop-blur rounded-2xl shadow-sm border border-gray-100 p-6">

            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-extrabold text-gray-900">Incoming Call</h1>
                    <p class="text-sm text-gray-600 mt-1">Tap accept to join audio.</p>
                </div>

                <button
                    id="join-call-btn"
                    type="button"
                    class="inline-flex items-center justify-center rounded-full px-5 py-2.5 font-bold text-sm
                           bg-emerald-600 text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-300"
                >
                    Accept
                </button>
            </div>

            {{-- Server-provided identities --}}
            <input type="hidden" id="username-input" value="{{ $id ?? '' }}">
            <input type="hidden" id="callee-name" value="{{ $full_name ?? '' }}">
            <input type="hidden" id="callee-avatar" value="{{ $avatar_url ?? '' }}">

            {{-- CALL UI --}}
            <div id="video-call-div" class="hidden mt-6">
                {{-- local/remote hidden (audio-only) --}}
                <video id="local-video" class="hidden" muted autoplay playsinline></video>
                <video id="remote-video" class="hidden" autoplay playsinline></video>

                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 text-center">
                    <div class="flex flex-col items-center justify-center">
                        <img
                            id="audio_callthisuser"
                            class="h-20 w-20 rounded-full object-cover border border-gray-200 shadow-sm"
                            src="{{ $avatar_url ?? 'https://www.futurestarr.com/assets/images/star-logo.png' }}"
                            alt="Caller"
                            onerror="this.src='/assets/images/star-logo.png'"
                        >
                        <span id="audio_callthisusername" class="mt-3 text-base font-bold text-gray-900">
                            {{ $full_name ?? 'Caller' }}
                        </span>
                        <span id="call-status" class="mt-1 text-sm text-gray-600">Connecting…</span>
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

                        <button
                            id="hangup-btn"
                            type="button"
                            class="inline-flex items-center justify-center rounded-full px-4 py-2 text-sm font-bold
                                   bg-red-600 text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-200"
                        >
                            Hang up
                        </button>
                    </div>
                </div>
            </div>

            <p class="text-xs text-gray-500 mt-5">
                Tip: If audio permission is blocked, allow microphone access and retry.
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
/**
 * 2026 SAFE NOTES
 * - No inline <style> or full HTML doc inside a Blade view
 * - Avoid deprecated WebRTC APIs: use getUserMedia + addTrack/ontrack
 * - WebSocket guarded + clean shutdown to prevent leaks
 * - Audio-only call: video not requested
 */

(() => {
  // ---------- Config ----------
  const WS_URL = "wss://futurestarr.com:3002";
  const ICE_SERVERS = [{ urls: [
    "stun:stun.l.google.com:19302",
    "stun:stun1.l.google.com:19302",
    "stun:stun2.l.google.com:19302",
  ]}];

  // ---------- Elements ----------
  const joinBtn = document.getElementById('join-call-btn');
  const wrap = document.getElementById('video-call-div');
  const usernameInput = document.getElementById('username-input');
  const localVideo = document.getElementById('local-video');
  const remoteVideo = document.getElementById('remote-video');
  const statusEl = document.getElementById('call-status');
  const muteBtn = document.getElementById('mute-audio-btn');
  const hangupBtn = document.getElementById('hangup-btn');

  // ---------- State ----------
  let ws = null;
  let pc = null;
  let localStream = null;
  let username = (usernameInput?.value || "").toString().trim();
  let isMuted = false;
  let hasJoined = false;

  function setStatus(text) {
    if (statusEl) statusEl.textContent = text;
  }

  function safeSend(payload) {
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify({ ...payload, username }));
  }

  function ensureUIJoined() {
    if (!wrap) return;
    wrap.classList.remove('hidden');
  }

  async function initWebSocket() {
    if (ws && (ws.readyState === WebSocket.OPEN || ws.readyState === WebSocket.CONNECTING)) return;

    ws = new WebSocket(WS_URL);

    ws.onopen = () => {
      setStatus("Connected. Joining…");
      safeSend({ type: "join_call" });
    };

    ws.onmessage = (event) => {
      let data;
      try { data = JSON.parse(event.data); } catch { return; }
      if (!data || !data.type) return;

      switch (data.type) {
        case "offer":
          if (!pc) return;
          pc.setRemoteDescription(data.offer)
            .then(() => pc.createAnswer())
            .then((answer) => pc.setLocalDescription(answer).then(() => answer))
            .then((answer) => safeSend({ type: "send_answer", answer }))
            .catch((e) => console.error("offer/answer error:", e));
          break;

        case "candidate":
          if (!pc || !data.candidate) return;
          pc.addIceCandidate(data.candidate).catch(() => {});
          break;

        case "hangup":
          // Optional: if your signalling server emits this
          cleanup("Call ended");
          break;
      }
    };

    ws.onerror = () => setStatus("Connection error");
    ws.onclose = () => {
      // If the user is still on the page and joined, show status
      if (hasJoined) setStatus("Disconnected");
    };
  }

  async function initPeer() {
    pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    pc.onicecandidate = (e) => {
      if (!e.candidate) return;
      safeSend({ type: "send_candidate", candidate: e.candidate });
    };

    pc.onconnectionstatechange = () => {
      const s = pc.connectionState;
      if (s === "connected") setStatus("Live");
      if (s === "failed") setStatus("Connection failed");
      if (s === "disconnected") setStatus("Disconnected");
      if (s === "closed") setStatus("Closed");
    };

    pc.ontrack = (event) => {
      // Audio-only: remote stream will contain audio track(s)
      const [stream] = event.streams || [];
      if (stream && remoteVideo) remoteVideo.srcObject = stream;
    };
  }

  async function initMedia() {
    // Audio-only
    localStream = await navigator.mediaDevices.getUserMedia({ audio: true, video: false });
    if (localVideo) localVideo.srcObject = localStream;

    // addTrack (modern) instead of addStream (deprecated)
    localStream.getTracks().forEach((t) => pc.addTrack(t, localStream));
  }

  async function joinCall() {
    if (hasJoined) return;
    if (!username) {
      setStatus("Missing call id");
      return;
    }

    hasJoined = true;
    ensureUIJoined();
    setStatus("Requesting microphone…");

    try {
      await initWebSocket();
      await initPeer();
      await initMedia();
      setStatus("Connecting…");
      // join_call already sent on ws open; if ws is already open, ensure we sent it:
      safeSend({ type: "join_call" });
    } catch (e) {
      console.error(e);
      setStatus("Mic permission denied or unavailable");
      cleanup("Unable to start call");
    }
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
    try { safeSend({ type: "hangup" }); } catch {}
    if (message) setStatus(message);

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

    hasJoined = false;
  }

  // ---------- Events ----------
  joinBtn?.addEventListener('click', joinCall);
  muteBtn?.addEventListener('click', toggleMute);
  hangupBtn?.addEventListener('click', () => cleanup("Call ended"));

  // Auto-join (kept from your original intent, but safe)
  window.setTimeout(() => {
    // Only auto-join if the button exists and we have a username token
    if (joinBtn && username) joinCall();
  }, 600);

  // Prevent leaks if user navigates away
  window.addEventListener('beforeunload', () => cleanup());
})();
</script>
@endpush
