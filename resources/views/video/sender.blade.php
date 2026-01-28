{{-- resources/views/.../video-call-sender.blade.php --}}
@extends('layouts.talent')

@section('title', 'Video Call | Sender')

@section('content')
<section class="min-h-[100svh] bg-black">
  <input type="hidden" id="username-input" value="{{ $id ?? '' }}"/>

  <div id="video-call-div" class="relative w-full min-h-[100svh] bg-black">
    <video
      id="remote-video"
      class="absolute inset-0 w-full h-[100svh] object-cover bg-black"
      autoplay
      playsinline
    ></video>

    <video
      id="local-video"
      class="absolute top-4 left-4 w-[28vw] max-w-[360px] aspect-video rounded-2xl bg-black border border-white/10 shadow-2xl"
      muted
      autoplay
      playsinline
    ></video>

    <div class="absolute left-1/2 -translate-x-1/2 bottom-6 flex gap-3">
      <button id="btn-mute-audio" type="button" class="px-4 py-2 rounded-full bg-white/10 text-white border border-white/10">
        Mute Audio
      </button>
      <button id="btn-mute-video" type="button" class="px-4 py-2 rounded-full bg-white/10 text-white border border-white/10">
        Mute Video
      </button>
      <button id="btn-end" type="button" class="px-4 py-2 rounded-full bg-red-600 text-white">
        End
      </button>
    </div>
  </div>
</section>
@endsection

@push('scripts')
<script>
/**
 * WebRTC Sender — 2026 safe for Blade + Vite:
 * - No full HTML doc inside Blade (prevents layout collisions / 500s)
 * - Removes jQuery/bootstrap CDNs (keep them in Vite if needed elsewhere)
 * - Modern WebRTC: addTrack + ontrack
 * - Preserves signalling contract:
 *   - sends: store_user, store_offer, store_candidate
 *   - receives: answer, candidate
 */

(() => {
  const WS_URL = "wss://futurestarr.com:3002";
  const ICE_SERVERS = [{ urls: [
    "stun:stun.l.google.com:19302",
    "stun:stun1.l.google.com:19302",
    "stun:stun2.l.google.com:19302",
  ]}];

  const username = (document.getElementById("username-input")?.value || "").toString().trim();
  const div = document.getElementById("video-call-div");
  const localVideo = document.getElementById("local-video");
  const remoteVideo = document.getElementById("remote-video");

  const btnMuteAudio = document.getElementById("btn-mute-audio");
  const btnMuteVideo = document.getElementById("btn-mute-video");
  const btnEnd = document.getElementById("btn-end");

  if (!username) {
    console.error("Missing username/sender id");
    return;
  }

  let ws = null;
  let pc = null;
  let localStream = null;

  let audioEnabled = true;
  let videoEnabled = true;

  function safeSend(payload) {
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify({ ...payload, username }));
  }

  async function ensureLocalMedia() {
    if (localStream) return localStream;

    localStream = await navigator.mediaDevices.getUserMedia({
      video: {
        frameRate: { ideal: 24, max: 30 },
        width: { ideal: 720, max: 1280 },
        aspectRatio: 4/3,
      },
      audio: true,
    });

    if (localVideo) {
      localVideo.srcObject = localStream;
      const p = localVideo.play();
      if (p && typeof p.catch === "function") p.catch(() => {});
    }

    return localStream;
  }

  async function ensurePeer() {
    if (pc) return pc;

    pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    pc.onicecandidate = (e) => {
      if (!e.candidate) return;
      safeSend({ type: "store_candidate", candidate: e.candidate });
    };

    pc.ontrack = (e) => {
      const stream = e.streams && e.streams[0] ? e.streams[0] : null;
      if (stream && remoteVideo) {
        remoteVideo.srcObject = stream;
        remoteVideo.playsInline = true;
        const p = remoteVideo.play();
        if (p && typeof p.catch === "function") p.catch(() => {});
      }
    };

    pc.onconnectionstatechange = () => {
      if (!pc) return;
      if (pc.connectionState === "failed" || pc.connectionState === "disconnected") {
        console.warn("Peer connection state:", pc.connectionState);
      }
    };

    const stream = await ensureLocalMedia();
    stream.getTracks().forEach((track) => pc.addTrack(track, stream));

    return pc;
  }

  async function createAndSendOffer() {
    const pcRef = await ensurePeer();
    try {
      const offer = await pcRef.createOffer();
      await pcRef.setLocalDescription(offer);
      safeSend({ type: "store_offer", offer });
    } catch (e) {
      console.error("Offer error:", e);
    }
  }

  async function handleAnswer(answer) {
    if (!pc) return;
    try {
      await pc.setRemoteDescription(answer);
    } catch (e) {
      console.error("Answer error:", e);
    }
  }

  async function handleCandidate(candidate) {
    if (!pc) return;
    try { await pc.addIceCandidate(candidate); } catch {}
  }

  function bindUI() {
    if (btnMuteAudio) {
      btnMuteAudio.addEventListener("click", () => {
        if (!localStream) return;
        audioEnabled = !audioEnabled;
        localStream.getAudioTracks().forEach(t => t.enabled = audioEnabled);
        btnMuteAudio.textContent = audioEnabled ? "Mute Audio" : "Unmute Audio";
      });
    }

    if (btnMuteVideo) {
      btnMuteVideo.addEventListener("click", () => {
        if (!localStream) return;
        videoEnabled = !videoEnabled;
        localStream.getVideoTracks().forEach(t => t.enabled = videoEnabled);
        btnMuteVideo.textContent = videoEnabled ? "Mute Video" : "Unmute Video";
      });
    }

    if (btnEnd) btnEnd.addEventListener("click", cleanup);
  }

  function cleanup() {
    try { safeSend({ type: "hangup" }); } catch {}

    if (pc) {
      try { pc.close(); } catch {}
      pc = null;
    }

    if (ws) {
      try { ws.close(); } catch {}
      ws = null;
    }

    if (localStream) {
      try { localStream.getTracks().forEach(t => t.stop()); } catch {}
      localStream = null;
    }
  }

  function start() {
    bindUI();
    if (div) div.style.display = "block";

    ws = new WebSocket(WS_URL);

    ws.onopen = async () => {
      await ensurePeer();
      // Preserve your existing signalling sequence
      safeSend({ type: "store_user" });
      await createAndSendOffer();
    };

    ws.onmessage = async (event) => {
      let data;
      try { data = JSON.parse(event.data); } catch { return; }
      if (!data?.type) return;

      switch (data.type) {
        case "answer":
          if (data.answer) await handleAnswer(data.answer);
          break;
        case "candidate":
          if (data.candidate) await handleCandidate(data.candidate);
          break;
        case "hangup":
          cleanup();
          break;
      }
    };

    ws.onerror = (e) => console.error("WS error", e);
  }

  start();
  window.addEventListener("beforeunload", cleanup);
})();
</script>
@endpush
