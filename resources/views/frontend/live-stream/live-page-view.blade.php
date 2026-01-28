@extends('layouts.talent')

@section('title','FutureStarr | Live Video')

@section('content')
{{-- ============================================================
  2026 LIVE VIDEO (VIEWER) PAGE — OPTIMIZED
  Replaces: <img src=""> frame streaming (base64 screenshots) which:
  - has no audio, high latency, heavy CPU/network, doesn’t scale well
  - breaks “modern live shopping” expectations

  This version:
  - Modern hero + conversion layout
  - WebRTC viewer (low latency, real video+audio)
  - Overlay modules for mass signups + digital product sales
  - Works with your existing signaling pattern (wss://futurestarr.com:3002)
  - Has reconnect/status, CTA gating (login/register), product drop slots
============================================================ --}}

<style>
  :root{
    --fs-bg:#07081a;
    --fs-card:#10122a;
    --fs-border:rgba(255,255,255,.12);
    --fs-text:#ffffff;
    --fs-muted:rgba(255,255,255,.72);
    --fs-accent:#ff503f;
    --fs-accent2:#8a5cff;
    --fs-radius:18px;
  }

  .fs-hero{
    position:relative;
    overflow:hidden;
    border-bottom:1px solid var(--fs-border);
  }
  .fs-hero-bg{
    position:absolute; inset:0;
    background-image:url({{ asset('assets/images/social-buzz/banner-buzz.jpg') }});
    background-size:cover;
    background-position:center;
    transform:scale(1.02);
    filter:saturate(1.05) contrast(1.05);
  }
  .fs-hero::before{
    content:"";
    position:absolute; inset:0;
    background:
      radial-gradient(1000px 420px at 12% 22%, rgba(138,92,255,.28), transparent 60%),
      radial-gradient(900px 360px at 90% 20%, rgba(255,80,63,.22), transparent 62%),
      linear-gradient(180deg, rgba(0,0,0,.35), rgba(0,0,0,.78));
    pointer-events:none;
  }
  .fs-hero-inner{ position:relative; padding: 110px 0 54px; color:#fff; }
  .fs-pill{
    display:inline-flex; align-items:center; gap:8px;
    padding: 9px 12px; border-radius:999px;
    border:1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    font-weight: 900; text-transform: uppercase; font-size: 12px;
    letter-spacing:.35px;
    margin-bottom: 12px;
  }
  .fs-live-dot{
    width:8px;height:8px;border-radius:50%;
    background: var(--fs-accent);
    box-shadow: 0 0 0 6px rgba(255,80,63,.18);
    animation: fsPulse 1.5s infinite ease-in-out;
  }
  @keyframes fsPulse { 0%{transform:scale(.9);opacity:.8} 50%{transform:scale(1.05);opacity:1} 100%{transform:scale(.9);opacity:.8} }

  .fs-hero h1{ margin:0; font-weight: 950; letter-spacing:-.6px; }
  .fs-hero p{ margin:10px 0 0; color: var(--fs-muted); font-size: 15px; max-width: 760px; }

  .fs-page{ background: var(--fs-bg); color: var(--fs-text); padding: 22px 0 52px; }

  .fs-grid{ display:grid; grid-template-columns: 1fr; gap:16px; }
  @media (min-width: 992px){
    .fs-grid{ grid-template-columns: 1fr 360px; gap:18px; }
  }

  .fs-card{
    border-radius: var(--fs-radius);
    border: 1px solid var(--fs-border);
    background:
      radial-gradient(900px 220px at 0% 0%, rgba(138,92,255,.14), transparent 60%),
      rgba(255,255,255,.04);
    backdrop-filter: blur(10px);
    box-shadow: 0 18px 55px rgba(0,0,0,.28);
  }
  .fs-pad{ padding: 14px; }

  .fs-video-wrap{
    position:relative;
    overflow:hidden;
    border-radius: var(--fs-radius);
    border: 1px solid var(--fs-border);
    background: rgba(0,0,0,.6);
  }
  .fs-video{
    width:100%;
    height: min(70vh, 620px);
    display:block;
    object-fit: cover;
    background:#000;
  }

  .fs-overlay{
    position:absolute;
    inset:0;
    pointer-events:none;
  }
  .fs-overlay-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:10px;
    padding: 12px;
  }

  .fs-badge{
    pointer-events:auto;
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding: 8px 10px;
    border-radius: 999px;
    border:1px solid var(--fs-border);
    background: rgba(0,0,0,.45);
    color:#fff;
    font-weight: 900;
    font-size: 12px;
    letter-spacing:.25px;
    text-transform: uppercase;
  }
  .fs-badge .dot{ width:8px;height:8px;border-radius:50%; background: var(--fs-accent); }

  .fs-cta-float{
    pointer-events:auto;
    border-radius: 14px;
    border:1px solid rgba(255,80,63,.55);
    background: linear-gradient(180deg, rgba(255,80,63,.96), rgba(255,80,63,.78));
    padding: 10px 12px;
    color:#fff;
    font-weight: 950;
    display:inline-flex;
    align-items:center;
    gap:8px;
    cursor:pointer;
    user-select:none;
  }

  .fs-bottom{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:space-between;
    align-items:center;
    padding: 12px;
    border-top:1px solid var(--fs-border);
  }
  .fs-mini{ font-size: 12px; color: var(--fs-muted); }

  .fs-btn{
    display:inline-flex; align-items:center; justify-content:center; gap:8px;
    padding: 10px 12px; border-radius: 12px;
    border:1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    color:#fff;
    font-weight: 900;
    cursor:pointer;
    user-select:none;
  }
  .fs-btn:disabled{ opacity:.55; cursor:not-allowed; }

  .fs-side h3{ margin:0 0 8px; font-weight: 950; letter-spacing:-.3px; }
  .fs-side p{ margin:0 0 10px; color: var(--fs-muted); font-size: 13px; }

  .fs-slot{
    border-radius: 14px;
    border:1px solid var(--fs-border);
    background: rgba(0,0,0,.28);
    padding: 12px;
    margin-bottom: 12px;
  }
  .fs-slot-title{ font-weight: 950; margin:0 0 6px; }
  .fs-slot small{ color: var(--fs-muted); display:block; }

  .fs-list{ list-style:none; padding:0; margin:0; display:grid; gap:10px; }
  .fs-prod{
    display:flex; gap:10px; align-items:center;
    border-radius: 14px; border:1px solid var(--fs-border);
    background: rgba(255,255,255,.05);
    padding: 10px;
  }
  .fs-thumb{
    width:54px; height:54px; border-radius: 12px;
    border:1px solid var(--fs-border);
    background: radial-gradient(60px 60px at 30% 30%, rgba(138,92,255,.35), rgba(255,255,255,.06));
    overflow:hidden;
    flex: 0 0 auto;
  }
  .fs-thumb img{ width:100%; height:100%; object-fit:cover; display:block; }
  .fs-prod strong{ display:block; font-weight: 950; line-height:1.1; }
  .fs-prod span{ color: var(--fs-muted); font-size: 12px; display:block; margin-top:2px; }
  .fs-prod a{
    margin-left:auto;
    text-decoration:none;
    color:#fff;
    font-weight: 950;
    border-radius: 12px;
    padding: 8px 10px;
    border:1px solid rgba(255,80,63,.55);
    background: rgba(255,80,63,.18);
  }

  .fs-toast{
    position: fixed;
    bottom: 18px; left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
    padding: 10px 12px;
    border-radius: 12px;
    border: 1px solid var(--fs-border);
    background: rgba(0,0,0,.70);
    color: #fff;
    max-width: min(520px, 92vw);
    display:none;
  }
  .fs-toast.show{ display:block; }
</style>

<section class="fs-hero">
  <div class="fs-hero-bg" aria-hidden="true"></div>
  <div class="container fs-hero-inner">
    <div class="fs-pill"><span class="fs-live-dot" aria-hidden="true"></span> Live Video</div>
    <h1>FutureStarr Live</h1>
    <p>Watch live, chat, and grab limited digital drops in real time. Low-latency WebRTC viewer.</p>
  </div>
</section>

<section class="fs-page">
  <div class="container">
    <input type="hidden" value="{{ $livestream_data_get->user_id }}" id="live_page_userid">

    <div class="fs-grid">
      {{-- MAIN: VIDEO --}}
      <div class="fs-card">
        <div class="fs-video-wrap">
          {{-- Replace legacy <img> with real video --}}
          <video id="fs-remote-video" class="fs-video" autoplay playsinline controls></video>

          <div class="fs-overlay">
            <div class="fs-overlay-top">
              <div class="fs-badge" id="fs-live-badge"><span class="dot"></span> Live</div>

              {{-- Primary conversion CTA (gated) --}}
              <button class="fs-cta-float" id="fs-cta" type="button">
                <i class="fa fa-bolt" aria-hidden="true"></i>
                Claim Drop
              </button>
            </div>
          </div>
        </div>

        <div class="fs-bottom">
          <div class="fs-mini" id="fs-status">Status: connecting…</div>
          <div class="fs-row">
            <button class="fs-btn" id="fs-retry" type="button" style="display:none;">
              <i class="fa fa-refresh" aria-hidden="true"></i> Retry
            </button>
            <button class="fs-btn" id="fs-mute" type="button">
              <i class="fa fa-volume-up" aria-hidden="true"></i> Audio On
            </button>
          </div>
        </div>
      </div>

      {{-- SIDE: SALES + SIGNUP MODULES --}}
      <aside class="fs-card fs-pad fs-side">
        <h3>Live Shopping</h3>
        <p>Featured drops update during the stream. Click to buy instantly.</p>

        <div class="fs-slot">
          <div class="fs-slot-title">Next Drop</div>
          <small id="fs-next-drop">Waiting for host…</small>
        </div>

        <ul class="fs-list" id="fs-products">
          {{-- AI image-ready product slots (replace with real data) --}}
          <li class="fs-prod">
            <div class="fs-thumb">
              <img src="{{ asset('assets/images/star-logo.png') }}" alt="AI product preview"
                   onerror="this.onerror=null;this.src='{{ asset('assets/images/star-logo.png') }}';">
            </div>
            <div>
              <strong>Creator Pack Vol. 1</strong>
              <span>$9 • Instant download</span>
            </div>
            <a href="{{ url('/talent-mall') }}" data-turbolinks="false">Buy</a>
          </li>

          <li class="fs-prod">
            <div class="fs-thumb">
              <img src="{{ asset('assets/images/star-logo.png') }}" alt="AI product preview"
                   onerror="this.onerror=null;this.src='{{ asset('assets/images/star-logo.png') }}';">
            </div>
            <div>
              <strong>AI Cover Art Bundle</strong>
              <span>$19 • Commercial use</span>
            </div>
            <a href="{{ url('/talent-mall') }}" data-turbolinks="false">Buy</a>
          </li>
        </ul>

        <div class="fs-slot" style="margin-top:12px;">
          <div class="fs-slot-title">Mass signup loop</div>
          <small>
            Gate the “Claim Drop” button to account creation. After signup, redirect back here and unlock checkout.
          </small>
        </div>
      </aside>
    </div>
  </div>
</section>

<div class="fs-toast" id="fs-toast"></div>

<script>
/**
 * 2026 VIEWER (WebRTC) CLIENT
 * - Replaces legacy WS screenshot streaming.
 * - Connects to signalling server and joins broadcaster room by user_id.
 *
 * Your broadcaster page (optimized earlier) should:
 * - announce broadcaster_online
 * - create offers per viewer_joined (P2P) OR publish to SFU (recommended for scale)
 *
 * For "millions" scale:
 * - Use SFU (LiveKit/mediasoup/Janus) or RTMP->LL-HLS for CDN delivery.
 * - Keep this UI; swap signalling + playback to HLS when audience is large.
 */
(function(){
  const SIGNAL_WS_URL = "wss://futurestarr.com:3002";
  const ICE_SERVERS = [
    { urls: ["stun:stun.l.google.com:19302","stun:stun1.l.google.com:19302","stun:stun2.l.google.com:19302"] }
    // Production: add TURN for viewers on mobile networks / corporate firewalls
  ];

  const broadcasterId = document.getElementById('live_page_userid')?.value;

  const $video  = document.getElementById('fs-remote-video');
  const $status = document.getElementById('fs-status');
  const $retry  = document.getElementById('fs-retry');
  const $mute   = document.getElementById('fs-mute');
  const $cta    = document.getElementById('fs-cta');
  const $toast  = document.getElementById('fs-toast');
  const $nextDrop = document.getElementById('fs-next-drop');

  let ws = null;
  let pc = null;
  let isAudioOn = true;
  let lastPongAt = 0;
  let heartbeatTimer = null;

  function toast(msg){
    if (window.toastr?.info) return toastr.info(msg);
    $toast.textContent = msg;
    $toast.classList.add('show');
    setTimeout(()=> $toast.classList.remove('show'), 2800);
  }

  function setStatus(text){
    $status.textContent = "Status: " + text;
  }

  function send(payload){
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify(payload));
  }

  function cleanup(){
    try{ if (pc) pc.close(); }catch(e){}
    pc = null;
    try{ if (ws) ws.close(); }catch(e){}
    ws = null;
    if (heartbeatTimer) clearInterval(heartbeatTimer);
    heartbeatTimer = null;
    $retry.style.display = "inline-flex";
  }

  function startHeartbeat(){
    lastPongAt = Date.now();
    if (heartbeatTimer) clearInterval(heartbeatTimer);
    heartbeatTimer = setInterval(()=>{
      if (!ws || ws.readyState !== WebSocket.OPEN) return;
      send({ type:"ping" });
      if (Date.now() - lastPongAt > 25000){
        setStatus("reconnecting…");
        connect();
      }
    }, 10000);
  }

  async function connect(){
    cleanup();
    setStatus("connecting…");
    $retry.style.display = "none";

    // WebSocket signalling
    ws = new WebSocket(SIGNAL_WS_URL);

    ws.onopen = async ()=>{
      setStatus("signalling connected");
      startHeartbeat();

      // Create peer connection
      pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

      pc.onicecandidate = (event)=>{
        if (event.candidate){
          send({ type:"candidate", broadcaster_id: broadcasterId, candidate: event.candidate });
        }
      };

      pc.ontrack = (event)=>{
        // remote stream
        if ($video.srcObject !== event.streams[0]){
          $video.srcObject = event.streams[0];
          setStatus("live");
        }
      };

      pc.onconnectionstatechange = ()=>{
        const s = pc.connectionState;
        if (s === "failed" || s === "disconnected"){
          setStatus("connection issue");
          $retry.style.display = "inline-flex";
        }
      };

      // Join broadcaster room
      send({ type:"viewer_join", broadcaster_id: broadcasterId });
      setStatus("joining stream…");
    };

    ws.onmessage = async (event)=>{
      let data = null;
      try{ data = JSON.parse(event.data); }catch(e){ return; }
      if (!data || !data.type) return;

      if (data.type === "pong"){ lastPongAt = Date.now(); return; }

      // Broadcaster sends us an offer
      if (data.type === "offer" && data.offer){
        try{
          await pc.setRemoteDescription(data.offer);
          const answer = await pc.createAnswer();
          await pc.setLocalDescription(answer);
          send({ type:"answer", broadcaster_id: broadcasterId, answer });
          setStatus("negotiating…");
        }catch(e){
          setStatus("error");
          $retry.style.display = "inline-flex";
        }
        return;
      }

      // ICE candidate
      if (data.type === "candidate" && data.candidate){
        try{ await pc.addIceCandidate(data.candidate); }catch(e){}
        return;
      }

      // Optional: product drops / livestream metadata updates from server
      if (data.type === "drop_update"){
        $nextDrop.textContent = data.text || "Drop updated.";
        toast("New drop announced.");
        return;
      }
    };

    ws.onerror = ()=>{
      setStatus("signalling error");
      $retry.style.display = "inline-flex";
    };

    ws.onclose = ()=>{
      setStatus("disconnected");
      $retry.style.display = "inline-flex";
    };
  }

  // Audio toggle
  function toggleAudio(){
    isAudioOn = !isAudioOn;
    $video.muted = !isAudioOn ? true : false;
    // Most browsers block autoplay audio; user gesture unlocks.
    if (isAudioOn) $video.muted = false;
    $mute.innerHTML = isAudioOn
      ? '<i class="fa fa-volume-up" aria-hidden="true"></i> Audio On'
      : '<i class="fa fa-volume-off" aria-hidden="true"></i> Audio Off';
  }

  // CTA gating (mass signups)
  $cta.addEventListener('click', ()=>{
    const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
    if (!isLoggedIn){
      toast("Create a free account to claim drops.");
      window.location.href = "{{ url('/register') }}";
      return;
    }
    // Replace with your actual checkout/deep-link logic:
    toast("Drop unlocked. Redirecting to checkout…");
    window.location.href = "{{ url('/talent-mall') }}";
  });

  $mute.addEventListener('click', toggleAudio);
  $retry.addEventListener('click', connect);

  // Kick off
  if (!broadcasterId){
    setStatus("missing broadcaster id");
    $retry.style.display = "inline-flex";
  } else {
    connect();
  }

  window.addEventListener('beforeunload', cleanup);
})();
</script>
@endsection
