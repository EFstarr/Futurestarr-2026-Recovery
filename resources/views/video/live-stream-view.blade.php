{{-- resources/views/.../android-stream-receiver.blade.php --}}
@extends('layouts.talent')

@section('title', 'Live Stream Viewer | Future Starr')

@section('content')
<section class="min-h-screen bg-black">
  <input type="hidden" value="{{ $id ?? '' }}" id="username-input" />

  <div id="video-call-div" class="w-full">
    <video
      id="remote-video"
      class="w-full h-[100svh] object-cover bg-black"
      autoplay
      playsinline
    ></video>
  </div>
</section>
@endsection

@push('scripts')
<script>
/**
 * Android Stream Receiver (viewer) — 2026 safe:
 * - No full HTML document inside Blade (prevents layout collisions)
 * - Removes invalid nested <style> tags and fixed 1710px width
 * - Modern WebRTC: ontrack + addIceCandidate + setRemoteDescription
 * - Preserves signalling contract:
 *   - receives: offer, candidate
 *   - sends: join_call, send_answer, send_candidate
 * - Adds guardrails for WS + autoplay on Android/iOS WebView
 */

(() => {
  const WS_URL = "wss://futurestarr.com:3002";
  const ICE_SERVERS = [{ urls: [
    "stun:stun.l.google.com:19302",
    "stun:stun1.l.google.com:19302",
    "stun:stun2.l.google.com:19302",
  ]}];

  const usernameInput = document.getElementById("username-input");
  const remoteVideoEl = document.getElementById("remote-video");

  const username = (usernameInput?.value || "").toString().trim();
  if (!username) {
    console.error("Missing username/stream id");
    return;
  }

  let ws;
  let pc;
  let joined = false;

  function safeSend(payload) {
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify({ ...payload, username }));
  }

  async function initPeer() {
    pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    pc.onicecandidate = (e) => {
      if (!e.candidate) return;
      safeSend({ type: "send_candidate", candidate: e.candidate });
    };

    pc.ontrack = (e) => {
      // Most servers send a single stream; prefer e.streams[0]
      const stream = e.streams && e.streams[0] ? e.streams[0] : null;
      if (stream && remoteVideoEl) {
        remoteVideoEl.srcObject = stream;
        remoteVideoEl.playsInline = true;

        // Autoplay reliability: attempt play, ignore failures until user gesture
        const p = remoteVideoEl.play();
        if (p && typeof p.catch === "function") p.catch(() => {});
      }
    };

    pc.onconnectionstatechange = () => {
      if (pc.connectionState === "failed") cleanup();
    };
  }

  async function handleOffer(offer) {
    if (!pc) await initPeer();

    try {
      await pc.setRemoteDescription(offer);
      const answer = await pc.createAnswer();
      await pc.setLocalDescription(answer);
      safeSend({ type: "send_answer", answer });
    } catch (e) {
      console.error("Offer/Answer error:", e);
    }
  }

  async function handleCandidate(candidate) {
    if (!pc) return;
    try { await pc.addIceCandidate(candidate); } catch {}
  }

  function start() {
    if (joined) return;
    joined = true;

    ws = new WebSocket(WS_URL);

    ws.onopen = async () => {
      await initPeer();
      safeSend({ type: "join_call" });
    };

    ws.onmessage = async (event) => {
      let data;
      try { data = JSON.parse(event.data); } catch { return; }
      if (!data?.type) return;

      switch (data.type) {
        case "offer":
          if (data.offer) await handleOffer(data.offer);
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
    ws.onclose = () => { /* no-op */ };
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

    joined = false;
  }

  // Start immediately (no setTimeout races)
  start();

  window.addEventListener("beforeunload", cleanup);
})();
</script>
@endpush
