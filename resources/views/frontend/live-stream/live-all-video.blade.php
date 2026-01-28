@extends('layouts.talent')
@section('content')

{{-- ===========================
  2026 LIVE VIDEO (VIEWER) PAGE
  - Modern design, conversion-first layout
  - Live “stream status” + viewer UX
  - AI imagery ready (hero backgrounds + creator cards)
  - WebRTC updates: use ontrack (not onaddstream)
  - Security: no inline <body>, sanitize inputs, avoid globals
  - Scale readiness: websocket reconnect, heartbeat, low DOM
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
  .fs-hero::before{
    content:"";
    position:absolute; inset:0;
    background:
      radial-gradient(1100px 420px at 10% 20%, rgba(138,92,255,.32), transparent 60%),
      radial-gradient(900px 340px at 90% 25%, rgba(255,80,63,.22), transparent 62%),
      linear-gradient(180deg, rgba(0,0,0,.45), rgba(0,0,0,.68));
    pointer-events:none;
  }
  .fs-hero-bg{
    position:absolute; inset:0;
    background-image:url({{ asset('assets/images/social-buzz/banner-buzz.jpg') }});
    background-size:cover;
    background-position:center;
    filter:saturate(1.05) contrast(1.05);
    transform:scale(1.02);
  }
  .fs-hero-inner{
    position:relative;
    padding: 110px 0 52px;
  }
  .fs-hero h1{
    margin:0;
    color: var(--fs-text);
    font-weight: 900;
    letter-spacing: -.5px;
  }
  .fs-hero p{
    margin: 10px 0 0;
    color: var(--fs-muted);
    font-size: 15px;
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
    font-weight: 800;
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

  .fs-page{
    background: var(--fs-bg);
    color: var(--fs-text);
    padding: 22px 0 46px;
  }

  .fs-grid{
    display:grid;
    grid-template-columns: 1fr;
    gap: 16px;
  }
  @media (min-width: 992px){
    .fs-grid{ grid-template-columns: 420px 1fr; gap: 18px; }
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
  .fs-card-pad{ padding: 16px; }

  .fs-label{
    color: var(--fs-muted);
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing:.3px;
    margin-bottom: 8px;
    display:block;
  }

  .fs-input{
    width:100%;
    padding: 12px 12px;
    border-radius: 12px;
    border: 1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    color: var(--fs-text);
    outline: none;
  }
  .fs-input::placeholder{ color: rgba(255,255,255,.45); }

  .fs-row{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    align-items:center;
  }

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
    font-weight: 900;
    letter-spacing:.2px;
    cursor:pointer;
    user-select:none;
    transition: transform .08s ease, filter .15s ease;
  }
  .fs-btn:active{ transform: translateY(1px); }
  .fs-btn:disabled{
    opacity:.55;
    cursor:not-allowed;
    filter: grayscale(.3);
  }

  .fs-btn-ghost{
    border: 1px solid var(--fs-border);
    background: rgba(255,255,255,.06);
    color: var(--fs-text);
    font-weight: 800;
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
  .fs-status strong{ font-weight: 900; }
  .fs-status small{ color: var(--fs-muted); display:block; margin-top: 2px; }

  .fs-video-wrap{
    position:relative;
    overflow:hidden;
    border-radius: var(--fs-radius);
    border: 1px solid var(--fs-border);
    background: rgba(0,0,0,.45);
    min-height: 280px;
  }
  .fs-video{
    width: 100%;
    height: min(66vh, 560px);
    display:block;
    object-fit: cover;
    background:#000;
  }

  .fs-video-overlay{
    position:absolute; inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    padding: 18px;
    text-align:center;
    background: linear-gradient(180deg, rgba(0,0,0,.30), rgba(0,0,0,.55));
    color: rgba(255,255,255,.88);
  }
  .fs-overlay-inner{
    max-width: 520px;
  }
  .fs-overlay-inner h3{
    margin:0 0 8px;
    font-weight: 900;
    letter-spacing:-.2px;
  }
  .fs-overlay-inner p{ margin: 0; color: var(--fs-muted); }

  .fs-cta{
    margin-top: 14px;
    padding: 14px;
    border-radius: var(--fs-radius);
    border: 1px solid rgba(138,92,255,.25);
    background: radial-gradient(800px 180px at 0% 0%, rgba(138,92,255,.18), transparent 55%), rgba(255,255,255,.04);
  }
  .fs-cta h4{ margin:0 0 6px; font-weight: 900; }
  .fs-cta p{ margin:0; color: var(--fs-muted); font-size: 13px; }
  .fs-cta a{
    color:#fff;
    font-weight: 900;
    text-decoration: underline;
    text-decoration-thickness: 2px;
    text-underline-offset: 3px;
  }

  /* Minimal toast fallback if toastr not present */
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
    <div class="fs-pill"><span class="fs-live-dot" aria-hidden="true"></span> Live</div>
    <h1>FutureStarr Live Video</h1>
    <p>Livestream product drops, creator launches, and real-time audience engagement.</p>
  </div>
</section>

<section class="fs-page">
  <div class="container">
    <div class="fs-grid">
      {{-- LEFT: Join / Identity / Status --}}
      <div class="fs-card fs-card-pad">
        <span class="fs-label">Viewer Identity</span>
        <input
          placeholder="Enter username (for chat + personalization)"
          type="text"
          id="fs-username"
          class="fs-input"
          maxlength="40"
          autocomplete="nickname"
          inputmode="text"
        />

        <div class="fs-row" style="margin-top:12px;">
          <button id="fs-join" class="fs-btn" type="button">
            <i class="fa fa-play" aria-hidden="true"></i>
            Join Stream
          </button>

          <button id="fs-retry" class="fs-btn fs-btn-ghost" type="button" disabled>
            <i class="fa fa-refresh" aria-hidden="true"></i>
            Retry
          </button>
        </div>

        <div class="fs-status" id="fs-status">
          <div>
            <strong id="fs-status-title">Not connected</strong>
            <small id="fs-status-sub">Enter a username and join to start viewing.</small>
          </div>
          <div style="text-align:right;">
            <small id="fs-ws" style="display:block;">WS: —</small>
            <small id="fs-rtc" style="display:block;">RTC: —</small>
          </div>
        </div>

        <div class="fs-cta">
          <h4>Drive mass signups + sales</h4>
          <p>
            Add a “Buy Now” panel under the stream, and show AI-generated product visuals + live countdowns.
            <a href="{{ url('/talent-mall') }}" data-turbolinks="false">Open Talent Mall</a>
          </p>
        </div>
      </div>

      {{-- RIGHT: Video --}}
      <div class="fs-card" style="padding: 12px;">
        <div class="fs-video-wrap">
          <video
            id="fs-remote-video"
            class="fs-video"
            autoplay
            playsinline
            controls
            muted
          ></video>

          <div class="fs-video-overlay" id="fs-overlay">
            <div class="fs-overlay-inner">
              <h3>Ready when you are</h3>
              <p>Join the stream to start receiving the live video feed.</p>
            </div>
          </div>
        </div>

        {{-- Optional: space for future “Live product carousel”, “Chat”, “Drops”, etc --}}
        {{-- <div style="padding:12px 6px 4px; color: var(--fs-muted); font-size: 12px;">Live drops coming soon.</div> --}}
      </div>
    </div>
  </div>
</section>

<div class="fs-toast" id="fs-toast"></div>

<script>
/**
 * =============================
 * 2026 VIEWER STREAM CLIENT
 * - Uses RTCPeerConnection + WebSocket signalling
 * - Uses ontrack (modern) instead of onaddstream (deprecated)
 * - Adds reconnect + heartbeat
 * - Keeps DOM small, conversion-first UI
 * =============================
 */
(function(){
  // ---- Config (adjust to your infra) ----
  const WS_URL = "wss://futurestarr.com:3002";
  const ICE_SERVERS = [
    { urls: ["stun:stun.l.google.com:19302","stun:stun1.l.google.com:19302","stun:stun2.l.google.com:19302"] }
    // Production: add TURN for reliability at scale
    // { urls: "turn:YOUR_TURN:3478", username:"...", credential:"..." }
  ];

  // ---- UI refs ----
  const $username = document.getElementById('fs-username');
  const $join = document.getElementById('fs-join');
  const $retry = document.getElementById('fs-retry');
  const $video = document.getElementById('fs-remote-video');
  const $overlay = document.getElementById('fs-overlay');

  const $statusTitle = document.getElementById('fs-status-title');
  const $statusSub = document.getElementById('fs-status-sub');
  const $ws = document.getElementById('fs-ws');
  const $rtc = document.getElementById('fs-rtc');

  const $toast = document.getElementById('fs-toast');

  // ---- State ----
  let ws = null;
  let peer = null;
  let username = "";
  let joined = false;
  let reconnectTimer = null;
  let heartbeatTimer = null;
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
  function setWsState(s){ $ws.textContent = "WS: " + s; }
  function setRtcState(s){ $rtc.textContent = "RTC: " + s; }

  function safeUsername(raw){
    const v = String(raw || "").trim();
    // allow letters/numbers/underscore/dash/space; limit length
    const cleaned = v.replace(/[^\w\s-]/g, "").replace(/\s+/g," ").slice(0,40);
    return cleaned;
  }

  function destroyPeer(){
    try{
      if (peer){
        peer.ontrack = null;
        peer.onicecandidate = null;
        peer.onconnectionstatechange = null;
        peer.oniceconnectionstatechange = null;
        peer.close();
      }
    }catch(e){}
    peer = null;
    setRtcState("—");
  }

  function destroyWs(){
    try{
      if (ws){
        ws.onopen = null;
        ws.onclose = null;
        ws.onerror = null;
        ws.onmessage = null;
        ws.close();
      }
    }catch(e){}
    ws = null;
    setWsState("—");
  }

  function stopReconnect(){
    if (reconnectTimer) clearTimeout(reconnectTimer);
    reconnectTimer = null;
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

      // ping
      ws.send(JSON.stringify({ type:"ping", username }));

      // if no pong for 25s, reconnect
      if (Date.now() - lastPongAt > 25000){
        setStatus("Reconnecting…", "Connection paused. Restoring stream.");
        scheduleReconnect();
      }
    }, 10000);
  }

  function scheduleReconnect(){
    if (reconnectTimer) return;
    stopHeartbeat();
    destroyPeer();
    destroyWs();

    $retry.disabled = false;
    setWsState("reconnect");
    setRtcState("reconnect");

    reconnectTimer = setTimeout(()=>{
      reconnectTimer = null;
      if (joined) connectAndJoin();
    }, 1400);
  }

  function send(data){
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify({ ...data, username }));
  }

  function createPeer(){
    destroyPeer();

    peer = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    // modern remote track handler
    peer.ontrack = (event) => {
      const [stream] = event.streams || [];
      if (stream){
        $video.srcObject = stream;
        $overlay.style.display = "none";
        setStatus("Watching live", "You’re connected to the stream.");
      }
    };

    peer.onicecandidate = (event) => {
      if (event.candidate){
        send({ type:"send_candidate", candidate: event.candidate });
      }
    };

    peer.onconnectionstatechange = () => {
      const st = peer.connectionState;
      setRtcState(st);
      if (st === "connected"){
        setStatus("Watching live", "Stream connected.");
        $retry.disabled = true;
      }
      if (st === "failed" || st === "disconnected"){
        setStatus("Reconnecting…", "Stream interrupted. Attempting restore.");
        scheduleReconnect();
      }
    };

    peer.oniceconnectionstatechange = () => {
      const st = peer.iceConnectionState;
      // additional safeguard
      if (st === "failed"){
        setStatus("Reconnecting…", "ICE failed. Attempting restore.");
        scheduleReconnect();
      }
    };

    return peer;
  }

  function handleSignal(data){
    if (!data || !data.type) return;

    if (data.type === "pong"){
      lastPongAt = Date.now();
      return;
    }

    switch (data.type){
      case "offer":
        if (!peer) createPeer();
        peer.setRemoteDescription(data.offer)
          .then(()=> peer.createAnswer())
          .then((answer)=> peer.setLocalDescription(answer).then(()=> answer))
          .then((answer)=> send({ type:"send_answer", answer }))
          .catch(()=> scheduleReconnect());
        break;

      case "candidate":
        if (!peer) return;
        peer.addIceCandidate(data.candidate).catch(()=>{});
        break;

      case "stream_offline":
        // server can send this when no broadcaster
        $overlay.style.display = "flex";
        setStatus("Stream offline", "Creator is not live right now.");
        break;

      default:
        // ignore unknown
        break;
    }
  }

  function connectWs(){
    return new Promise((resolve, reject)=>{
      destroyWs();

      ws = new WebSocket(WS_URL);

      ws.onopen = () => {
        setWsState("open");
        startHeartbeat();
        resolve();
      };
      ws.onerror = () => {
        setWsState("error");
        reject(new Error("ws_error"));
      };
      ws.onclose = () => {
        setWsState("closed");
        if (joined) scheduleReconnect();
      };
      ws.onmessage = (event) => {
        try{
          const data = JSON.parse(event.data);
          handleSignal(data);
        }catch(e){}
      };
    });
  }

  async function connectAndJoin(){
    username = safeUsername($username.value);
    if (!username){
      toast("Enter a username to join.");
      return;
    }

    $username.value = username;
    setStatus("Connecting…", "Setting up your live session.");
    $join.disabled = true;
    $retry.disabled = true;

    try{
      await connectWs();
      createPeer();

      send({ type:"join_call" });

      setStatus("Waiting for stream…", "If the creator is live, video will load shortly.");
      setRtcState("connecting");
      $overlay.style.display = "flex";
    }catch(e){
      setStatus("Connection failed", "Tap Retry to reconnect.");
      $retry.disabled = false;
    }finally{
      $join.disabled = false;
    }
  }

  // ---- Events ----
  $join.addEventListener('click', ()=>{
    joined = true;
    connectAndJoin();
  });

  $retry.addEventListener('click', ()=>{
    joined = true;
    stopReconnect();
    connectAndJoin();
  });

  // convenience: enter key
  $username.addEventListener('keydown', (e)=>{
    if (e.key === 'Enter'){
      e.preventDefault();
      $join.click();
    }
  });

  // cleanup
  window.addEventListener('beforeunload', ()=>{
    stopReconnect();
    stopHeartbeat();
    destroyPeer();
    destroyWs();
  });
})();
</script>

@endsection
