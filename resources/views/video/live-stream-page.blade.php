{{-- resources/views/.../android-stream-sender.blade.php --}}
@extends('layouts.talent')

@section('title', 'Live Stream | Future Starr')

@section('content')
<section class="min-h-screen bg-black">
  <input type="hidden" value="{{ $id ?? '' }}" id="username-input" />

  <div id="video-call-div" class="w-full">
    <video id="local-video" class="w-full h-[100svh] object-cover" muted autoplay playsinline></video>
  </div>
</section>
@endsection

@push('scripts')
<script>
/**
 * Android Stream Sender (camera+audio) — 2026 safe:
 * - No full HTML doc inside Blade (prevents layout collisions)
 * - No inline fixed width (1710px) (responsive + mobile safe)
 * - Modern WebRTC: getUserMedia + addTrack + onicecandidate + ontrack
 * - Single RTCPeerConnection lifecycle (no createNewPeer loop)
 * - Guards WebSocket sends and adds cleanup for scale
 *
 * Signalling compatibility preserved:
 * - store_user, store_offer, store_candidate
 * - receives: answer, candidate
 */

(() => {
  const WS_URL = "wss://futurestarr.com:3002";
  const ICE_SERVERS = [{ urls: [
    "stun:stun.l.google.com:19302",
    "stun:stun1.l.google.com:19302",
    "stun:stun2.l.google.com:19302",
  ]}];

  const usernameInput = document.getElementById("username-input");
  const localVideoEl = document.getElementById("local-video");

  const username = (usernameInput?.value || "").toString().trim();
  if (!username) {
    console.error("Missing username/stream id");
    return;
  }

  let ws;
  let pc;
  let localStream;
  let started = false;

  function safeSend(payload) {
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify({ ...payload, username }));
  }

  async function start() {
    if (started) return;
    started = true;

    ws = new WebSocket(WS_URL);

    ws.onopen = async () => {
      // Legacy handshake
      safeSend({ type: "store_user" });

      try {
        await initPeer();
        await initMedia();
        await createAndSendOffer();
      } catch (e) {
        console.error(e);
        cleanup();
      }
    };

    ws.onmessage = async (event) => {
      let data;
      try { data = JSON.parse(event.data); } catch { return; }
      if (!data?.type) return;

      switch (data.type) {
        case "answer":
          if (!data.answer || !pc) return;
          try { await pc.setRemoteDescription(data.answer); } catch (e) { console.error(e); }
          break;

        case "candidate":
          if (!data.candidate || !pc) return;
          try { await pc.addIceCandidate(data.candidate); } catch {}
          break;

        case "hangup":
          cleanup();
          break;
      }
    };

    ws.onerror = (e) => console.error("WS error", e);
    ws.onclose = () => { /* keep silent */ };
  }

  async function initPeer() {
    pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    pc.onicecandidate = (e) => {
      if (!e.candidate) return;
      safeSend({ type: "store_candidate", candidate: e.candidate });
    };

    // If your server ever sends remote tracks back, this is ready
    pc.ontrack = () => {};

    pc.onconnectionstatechange = () => {
      // Optional: add lightweight telemetry here (do NOT spam logs at scale)
      // console.log("pc:", pc.connectionState);
      if (pc.connectionState === "failed") cleanup();
    };
  }

  async function initMedia() {
    // Modern constraints: use ideal values, let device decide
    localStream = await navigator.mediaDevices.getUserMedia({
      video: {
        frameRate: { ideal: 24, max: 30 },
        width: { ideal: 1280 },
        height: { ideal: 720 },
        facingMode: "user", // change to "environment" if desired
      },
      audio: {
        echoCancellation: true,
        noiseSuppression: true,
        autoGainControl: true,
      },
    });

    if (localVideoEl) {
      localVideoEl.srcObject = localStream;
      // iOS/Android autoplay reliability
      localVideoEl.muted = true;
      localVideoEl.playsInline = true;
      const p = localVideoEl.play();
      if (p && typeof p.catch === "function") p.catch(() => {});
    }

    localStream.getTracks().forEach((t) => pc.addTrack(t, localStream));
  }

  async function createAndSendOffer() {
    const offer = await pc.createOffer();
    await pc.setLocalDescription(offer);

    // Legacy signalling
    safeSend({ type: "store_offer", offer });
  }

  function cleanup() {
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

  // Start quickly (replaces setTimeout + race conditions)
  start();

  // Cleanup on navigation / app background
  window.addEventListener("beforeunload", cleanup);
})();
</script>
@endpush
