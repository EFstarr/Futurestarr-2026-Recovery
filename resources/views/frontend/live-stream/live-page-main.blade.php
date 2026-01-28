@extends('layouts.talent')

@section('content')
{{-- ===========================
  2026 LIVE USER (BROADCASTER) PAGE
  GOALS:
  - Modern conversion-first design (creator growth + sales)
  - LiveStream upgrades: real WebRTC broadcast (not base64 frames)
  - AI images-ready: hero + creator/product visuals placeholders
  - Scale: low bandwidth, adaptive bitrate, TURN-ready, reconnect, status UI
  - Security: CSP-friendly, no inline <body>, no jQuery requirement, sanitize
  NOTE:
  - Your old approach sends base64 PNG frames over WS at FPS=3 (expensive, laggy,
    non-audio, doesn’t scale to “millions”).
  - This version uses WebRTC for video/audio + WebSocket signaling to your
    existing signaling server pattern.
=========================== --}}

<style>
  :root{
    --fs-bg:#07081a;
    --fs-card:#10122a;
    --fs-border:rgba(255,255,255,.10);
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
    filter:saturate(1.05) contrast(1.05);
    transform:scale(1.02);
  }
  .fs-hero::before{
    content:"";
    position:absolute; inset:0;
    background:
      radial-gradient(1100px 420px at 10% 20%, rgba(138,92,255,.32), transparent 60%),
      radial-gradient(900px 340px at 90% 25%, rgba(255,80,63,.22), transparent 62%),
      linear-gradient(180deg, rgba(0,0,0,.45), rgba(0,0,0,.70));
    pointer-events:none;
  }
  .fs-hero-inner{
    position:relative;
    padding: 110px 0 52px;
  }
  .fs-pill{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding: 9px 12px;
    border-radius:999px;
    border:1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    color: var(--fs-text);
    font-weight: 900;
    text-transform: uppercase;
    font-size: 12px;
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

  .fs-hero h1{ margin:0; color:#fff; font-weight: 950; letter-spacing:-.6px; }
  .fs-hero p{ margin:10px 0 0; color:var(--fs-muted); font-size:15px; max-width: 760px; }

  .fs-page{
    background: var(--fs-bg);
    color: var(--fs-text);
    padding: 22px 0 50px;
  }

  .fs-grid{
    display:grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }
  @media (min-width: 992px){
    .fs-grid{ grid-template-columns: 440px 1fr; gap: 18px; }
  }

  .fs-card{
    border-radius: var(--fs-radius);
    border: 1px solid var(--fs-border);
    background:
      radial-gradient(900px 220px at 0% 0%, rgba(138,92,255,.16), transparent 60%),
      rgba(255,255,255,.04);
    backdrop-filter: blur(10px);
    box-shadow: 0 18px 55px rgba(0,0,0,.28);
  }
  .fs-pad{ padding: 16px; }

  .fs-label{
    color: var(--fs-muted);
    font-size: 12px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing:.3px;
    margin-bottom: 8px;
    display:block;
  }

  .fs-input, .fs-select{
    width:100%;
    padding: 12px 12px;
    border-radius: 12px;
    border: 1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    color: var(--fs-text);
    outline: none;
  }

  .fs-row{ display:flex; gap:10px; flex-wrap:wrap; align-items:center; }

  .fs-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap: 10px;
    padding: 11px 14px;
    border-radius: 12px;
    border: 1px solid rgba(255,80,63,.55);
    background: linear-gradient(180deg, rgba(255,80,63,.95), rgba(255,80,63,.78));
    color:#fff;
    font-weight: 950;
    letter-spacing:.2px;
    cursor:pointer;
    user-select:none;
    transition: transform .08s ease, filter .15s ease;
  }
  .fs-btn:active{ transform: translateY(1px); }
  .fs-btn:disabled{ opacity:.55; cursor:not-allowed; filter: grayscale(.25); }

  .fs-btn-ghost{
    border: 1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    color: var(--fs-text);
    font-weight: 900;
  }

  .fs-status{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 14px;
    border: 1px solid var(--fs-border);
    background: rgba(255,255,255,.05);
    margin-top: 12px;
  }
  .fs-status strong{ font-weight: 950; }
  .fs-status small{ color: var(--fs-muted); display:block; margin-top: 2px; }

  .fs-video-wrap{
    position:relative;
    overflow:hidden;
    border-radius: var(--fs-radius);
    border: 1px solid var(--fs-border);
    background: rgba(0,0,0,.55);
  }
  .fs-video{
    width: 100%;
    height: min(70vh, 620px);
    display:block;
    object-fit: cover;
    background:#000;
  }

  .fs-bottom-bar{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    justify-content:space-between;
    align-items:center;
    padding: 12px;
  }

  .fs-mini{
    font-size: 12px;
    color: var(--fs-muted);
  }

  .fs-cta{
    margin-top: 14px;
    padding: 14px;
    border-radius: var(--fs-radius);
    border: 1px solid rgba(138,92,255,.25);
    background: radial-gradient(800px 180px at 0% 0%, rgba(138,92,255,.18), transparent 55%), rgba(255,255,255,.04);
  }
  .fs-cta h4{ margin:0 0 6px; font-weight: 950; }
  .fs-cta p{ margin:0; color: var(--fs-muted); font-size: 13px; }
  .fs-cta a{
    color:#fff;
    font-weight: 950;
    text-decoration: underline;
    text-decoration-thickness: 2px;
    text-underline-offset: 3px;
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
    <div class="fs-pill"><span class="fs-live-dot" aria-hidden="true"></span> Live Broadcast</div>
    <h1>FutureStarr Live User</h1>
    <p>Go live, push product drops, and drive real-time signups. Built for low-latency and high scale (WebRTC).</p>
  </div>
</section>

<section class="fs-page">
  <div class="container">
    <input type="hidden" value="{{ Auth::user()->id }}" id="live_page_userid">

    <div class="fs-grid">
      {{-- LEFT: Stream controls / conversion modules --}}
      <div class="fs-card fs-pad">
        <span class="fs-label">Broadcaster identity</span>
        <input id="fs-username" class="fs-input" type="text" maxlength="40" placeholder="Public username for the live room" value="{{ Auth::user()->username ?? '' }}">

        <div style="margin-top:12px;">
          <span class="fs-label">Stream quality</span>
          <select id="fs-quality" class="fs-select">
            <option value="high">High (720p, best for Wi-Fi)</option>
            <option value="balanced" selected>Balanced (540p, recommended)</option>
            <option value="low">Low (360p, mobile + weak signal)</option>
          </select>
        </div>

        <div class="fs-row" style="margin-top:12px;">
          <button id="fs-start" class="fs-btn" type="button">
            <i class="fa fa-video-camera" aria-hidden="true"></i>
            Start Live
          </button>

          <button id="fs-stop" class="fs-btn fs-btn-ghost" type="button" disabled>
            <i class="fa fa-stop" aria-hidden="true"></i>
            End
          </button>

          <button id="fs-mic" class="fs-btn fs-btn-ghost" type="button" disabled>
            <i class="fa fa-microphone" aria-hidden="true"></i>
            Mic On
          </button>

          <button id="fs-cam" class="fs-btn fs-btn-ghost" type="button" disabled>
            <i class="fa fa-camera" aria-hidden="true"></i>
            Cam On
          </button>
        </div>

        <div class="fs-status" id="fs-status">
          <div>
            <strong id="fs-status-title">Offline</strong>
            <small id="fs-status-sub">Click “Start Live” to begin broadcasting.</small>
          </div>
          <div style="text-align:right;">
            <small id="fs-ws" style="display:block;">WS: —</small>
            <small id="fs-rtc" style="display:block;">RTC: —</small>
          </div>
        </div>

        {{-- Conversion modules (placeholders) --}}
        <div class="fs-cta">
          <h4>AI visuals + product drops</h4>
          <p>
            Show AI-generated hero cards for your featured products while live.
            Add a “Buy Now” button that deep-links to the product checkout.
            <a href="{{ url('/talent-mall') }}" data-turbolinks="false">Manage products</a>
          </p>
        </div>

        <div class="fs-cta" style="margin-top:12px;">
          <h4>Growth loop (mass signups)</h4>
          <p>
            Add a live giveaway banner + referral code overlay. Viewers join to unlock downloads.
            (Implement as a right-side overlay below the video.)
          </p>
        </div>
      </div>

      {{-- RIGHT: Video --}}
      <div class="fs-card" style="padding: 12px;">
        <div class="fs-video-wrap">
          <video id="fs-local-video" class="fs-video" autoplay playsinline muted></video>
        </div>

        <div class="fs-bottom-bar">
          <div class="fs-mini" id="fs-metrics">Bitrate: — • FPS: — • Viewers: —</div>
          <div class="fs-mini">Tip: Add TURN servers for mobile carriers + enterprise firewalls.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="fs-toast" id="fs-toast"></div>

<script>
/**
 * =============================
 * 2026 BROADCASTER (WebRTC) CLIENT
 * Replaces: base64 frame streaming over WS (not scalable)
 *
 * Assumptions:
 * - You already run a signalling server at wss://futurestarr.com:3002 (viewer page)
 * - This broadcaster page should talk to a broadcaster signalling endpoint.
 *   If you already use wss://futurestarr.com:3002 for all signalling, keep it.
 * - Server should route offers/answers/candidates by "room"/"username".
 *
 * IMPORTANT:
 * - For true “millions” scale, you don’t do 1 broadcaster -> millions via P2P.
 *   You need SFU (Mediasoup/Janus/LiveKit/Agora) or CDN HLS/LL-HLS pipeline.
 *   This code is the correct client direction; the backend must be SFU-ready.
 * =============================
 */
(function(){
  // ---- Update these to match your infra ----
  const SIGNAL_WS_URL = "wss://futurestarr.com:3002"; // signaling server
  const ICE_SERVERS = [
    { urls: ["stun:stun.l.google.com:19302","stun:stun1.l.google.com:19302","stun:stun2.l.google.com:19302"] }
    // Production: add TURN for reliability
    // { urls: "turn:YOUR_TURN:3478", username:"...", credential:"..." }
  ];

  // ---- UI ----
  const $uid = document.getElementById('live_page_userid');
  const $username = document.getElementById('fs-username');
  const $quality = document.getElementById('fs-quality');

  const $start = document.getElementById('fs-start');
  const $stop = document.getElementById('fs-stop');
  const $mic = document.getElementById('fs-mic');
  const $cam = document.getElementById('fs-cam');

  const $video = document.getElementById('fs-local-video');

  const $statusTitle = document.getElementById('fs-status-title');
  const $statusSub = document.getElementById('fs-status-sub');
  const $wsState = document.getElementById('fs-ws');
  const $rtcState = document.getElementById('fs-rtc');
  const $metrics = document.getElementById('fs-metrics');
  const $toast = document.getElementById('fs-toast');

  // ---- State ----
  let ws = null;
  let peerMap = new Map(); // viewerId -> RTCPeerConnection (P2P mode)
  let localStream = null;
  let joined = false;
  let heartbeatTimer = null;
  let metricsTimer = null;
  let isMicOn = true;
  let isCamOn = true;
  let lastPongAt = 0;

  function toast(msg){
    if (window.toastr?.info) return toastr.info(msg);
    $toast.textContent = msg;
    $toast.classList.add('show');
    setTimeout(()=> $toast.classList.remove('show'), 2800);
  }

  function setStatus(title, sub){
    $statusTitle.textContent = title;
    $statusSub.textContent = sub || "";
  }
  function setWs(s){ $wsState.textContent = "WS: " + s; }
  function setRtc(s){ $rtcState.textContent = "RTC: " + s; }

  function safeUsername(raw){
    const v = String(raw || "").trim();
    return v.replace(/[^\w\s-]/g, "").replace(/\s+/g," ").slice(0,40);
  }

  function qualityConstraints(mode){
    // Balanced default (mobile-friendly)
    if (mode === "high"){
      return {
        video: { width: { ideal: 1280 }, height: { ideal: 720 }, frameRate: { ideal: 24, max: 30 } },
        audio: { echoCancellation:true, noiseSuppression:true, autoGainControl:true }
      };
    }
    if (mode === "low"){
      return {
        video: { width: { ideal: 640 }, height: { ideal: 360 }, frameRate: { ideal: 18, max: 24 } },
        audio: { echoCancellation:true, noiseSuppression:true, autoGainControl:true }
      };
    }
    return {
      video: { width: { ideal: 960 }, height: { ideal: 540 }, frameRate: { ideal: 22, max: 30 } },
      audio: { echoCancellation:true, noiseSuppression:true, autoGainControl:true }
    };
  }

  function send(data){
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify({
      ...data,
      user_id: $uid?.value || null,
      username: safeUsername($username.value)
    }));
  }

  function destroyAllPeers(){
    for (const [, pc] of peerMap){
      try{ pc.close(); }catch(e){}
    }
    peerMap.clear();
  }

  function stopHeartbeat(){
    if (heartbeatTimer) clearInterval(heartbeatTimer);
    heartbeatTimer = null;
  }
  function startHeartbeat(){
    stopHeartbeat();
    lastPongAt = Date.now();
    heartbeatTimer = setInterval(()=>{
      if (!ws || ws.readyState !== WebSocket.OPEN) return;
      send({ type:"ping" });
      if (Date.now() - lastPongAt > 25000){
        setStatus("Reconnecting…", "Connection paused. Restoring live session.");
        reconnectWs();
      }
    }, 10000);
  }

  function stopMetrics(){
    if (metricsTimer) clearInterval(metricsTimer);
    metricsTimer = null;
    $metrics.textContent = "Bitrate: — • FPS: — • Viewers: —";
  }

  function startMetrics(){
    stopMetrics();
    metricsTimer = setInterval(async ()=>{
      // In P2P mode, bitrate is per-peer. We'll estimate from the first connection.
      const first = peerMap.values().next().value;
      if (!first) {
        $metrics.textContent = "Bitrate: — • FPS: — • Viewers: 0";
        return;
      }
      try{
        const stats = await first.getStats();
        let out = null;
        stats.forEach(r=>{
          if (r.type === "outbound-rtp" && r.kind === "video") out = r;
        });
        if (!out){
          $metrics.textContent = `Bitrate: — • FPS: — • Viewers: ${peerMap.size}`;
          return;
        }
        // naive bitrate display (bytesSent delta would be better; keep light)
        const fps = out.framesPerSecond ?? "—";
        $metrics.textContent = `Bitrate: live • FPS: ${fps} • Viewers: ${peerMap.size}`;
      }catch(e){}
    }, 2500);
  }

  function connectWs(){
    return new Promise((resolve, reject)=>{
      if (ws) try{ ws.close(); }catch(e){}
      ws = new WebSocket(SIGNAL_WS_URL);

      ws.onopen = ()=>{
        setWs("open");
        startHeartbeat();
        resolve();
      };
      ws.onerror = ()=>{
        setWs("error");
        reject(new Error("ws_error"));
      };
      ws.onclose = ()=>{
        setWs("closed");
        if (joined) reconnectWs();
      };
      ws.onmessage = (event)=>{
        let data = null;
        try{ data = JSON.parse(event.data); }catch(e){ return; }
        handleSignal(data);
      };
    });
  }

  function reconnectWs(){
    stopHeartbeat();
    setWs("reconnect");
    // do not kill local media; keep camera on
    setTimeout(async ()=>{
      try{
        await connectWs();
        // announce broadcaster live
        send({ type:"broadcaster_online" });
        setStatus("Live", "Reconnected. Broadcasting continues.");
      }catch(e){
        setStatus("Connection failed", "Retry by clicking Start Live again.");
      }
    }, 1400);
  }

  async function startLocalMedia(){
    const name = safeUsername($username.value);
    if (!name){
      toast("Set a username before going live.");
      return false;
    }

    try{
      const constraints = qualityConstraints($quality.value);
      localStream = await navigator.mediaDevices.getUserMedia(constraints);
      $video.srcObject = localStream;

      // default toggles
      isMicOn = true;
      isCamOn = true;
      $mic.disabled = false;
      $cam.disabled = false;
      $mic.innerHTML = '<i class="fa fa-microphone" aria-hidden="true"></i> Mic On';
      $cam.innerHTML = '<i class="fa fa-camera" aria-hidden="true"></i> Cam On';
      return true;
    }catch(e){
      toast("Camera/mic permission denied or not available.");
      return false;
    }
  }

  function stopLocalMedia(){
    try{
      if (localStream){
        localStream.getTracks().forEach(t=> t.stop());
      }
    }catch(e){}
    localStream = null;
    $video.srcObject = null;
    $mic.disabled = true;
    $cam.disabled = true;
  }

  function createPeerForViewer(viewerId){
    const pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    // add tracks
    if (localStream){
      localStream.getTracks().forEach(track=>{
        pc.addTrack(track, localStream);
      });
    }

    pc.onicecandidate = (event)=>{
      if (event.candidate){
        send({ type:"send_candidate", target: viewerId, candidate: event.candidate });
      }
    };

    pc.onconnectionstatechange = ()=>{
      setRtc(pc.connectionState);
      if (pc.connectionState === "failed" || pc.connectionState === "disconnected"){
        // remove dead peer
        try{ pc.close(); }catch(e){}
        peerMap.delete(viewerId);
      }
    };

    peerMap.set(viewerId, pc);
    return pc;
  }

  async function handleSignal(data){
    if (!data || !data.type) return;

    if (data.type === "pong"){
      lastPongAt = Date.now();
      return;
    }

    // Viewer joins -> broadcaster creates offer to that viewer (P2P mode)
    // NOTE: For real scale, replace with SFU publish (single upstream).
    if (data.type === "viewer_joined"){
      if (!joined || !localStream) return;

      const viewerId = data.viewer_id;
      if (!viewerId) return;

      const pc = createPeerForViewer(viewerId);
      try{
        const offer = await pc.createOffer({ offerToReceiveAudio:false, offerToReceiveVideo:false });
        await pc.setLocalDescription(offer);
        send({ type:"offer", target: viewerId, offer });
        setStatus("Live", "Broadcasting to viewers.");
        setRtc("connecting");
        startMetrics();
      }catch(e){}
      return;
    }

    // Viewer answer to our offer
    if (data.type === "answer" || data.type === "send_answer"){
      const viewerId = data.viewer_id || data.from || data.target;
      const pc = peerMap.get(viewerId);
      if (!pc) return;
      try{
        await pc.setRemoteDescription(data.answer);
      }catch(e){}
      return;
    }

    // ICE candidate from viewer
    if (data.type === "candidate"){
      const viewerId = data.viewer_id || data.from;
      const pc = peerMap.get(viewerId);
      if (!pc) return;
      try{ await pc.addIceCandidate(data.candidate); }catch(e){}
      return;
    }
  }

  async function goLive(){
    const ok = await startLocalMedia();
    if (!ok) return;

    setStatus("Connecting…", "Opening live session.");
    $start.disabled = true;

    try{
      await connectWs();
      joined = true;

      // announce broadcaster online
      send({ type:"broadcaster_online" });

      $stop.disabled = false;
      $start.disabled = true;

      setStatus("Live", "You’re live. Viewers can join now.");
      setWs("open");
      setRtc("ready");
      startMetrics();
      toast("You are live.");
    }catch(e){
      setStatus("Connection failed", "Could not open signalling. Try again.");
      $start.disabled = false;
      $stop.disabled = true;
      stopLocalMedia();
    }
  }

  function endLive(){
    joined = false;
    try{ send({ type:"broadcaster_offline" }); }catch(e){}
    stopHeartbeat();
    stopMetrics();
    destroyAllPeers();
    try{ if (ws) ws.close(); }catch(e){}
    ws = null;

    stopLocalMedia();

    $start.disabled = false;
    $stop.disabled = true;

    setStatus("Offline", "Broadcast ended.");
    setWs("—");
    setRtc("—");
    toast("Live ended.");
  }

  function toggleMic(){
    if (!localStream) return;
    const track = localStream.getAudioTracks()[0];
    if (!track) return;
    isMicOn = !isMicOn;
    track.enabled = isMicOn;
    $mic.innerHTML = isMicOn
      ? '<i class="fa fa-microphone" aria-hidden="true"></i> Mic On'
      : '<i class="fa fa-microphone-slash" aria-hidden="true"></i> Mic Off';
  }

  function toggleCam(){
    if (!localStream) return;
    const track = localStream.getVideoTracks()[0];
    if (!track) return;
    isCamOn = !isCamOn;
    track.enabled = isCamOn;
    $cam.innerHTML = isCamOn
      ? '<i class="fa fa-camera" aria-hidden="true"></i> Cam On'
      : '<i class="fa fa-video-camera" aria-hidden="true"></i> Cam Off';
  }

  // ---- Events ----
  $start.addEventListener('click', goLive);
  $stop.addEventListener('click', endLive);
  $mic.addEventListener('click', toggleMic);
  $cam.addEventListener('click', toggleCam);

  window.addEventListener('beforeunload', ()=>{
    try{ endLive(); }catch(e){}
  });

})();
</script>

@endsection
