@extends('layouts.talent')

@section('title','FutureStarr | Go Live')

@section('content')
{{-- ============================================================
  2026 LIVE VIDEO (BROADCASTER) PAGE — OPTIMIZED FOR SCALE
  Goals:
  - Modern “Live Commerce” layout (video + products + growth modules)
  - Clean WebRTC capture + signaling with reconnect + safer defaults
  - Remove merge-conflict artifact, duplicate WS URLs, and brittle timers
  - Replace deprecated addStream/onaddstream with addTrack/ontrack
  - Add TURN placeholders (required for real-world mobile/firewall users)
  - Reduce server load: view-count polling throttled + tab visibility aware
  - “AI images” ready product cards (swap in generated assets later)
  - Mass signup + conversion CTAs (drop links, pinned product, checkout)
============================================================ --}}

<style>
  :root{
    --fs-bg:#07081a;
    --fs-card:#10122a;
    --fs-border:rgba(255,255,255,.12);
    --fs-text:#fff;
    --fs-muted:rgba(255,255,255,.72);
    --fs-accent:#ff503f;
    --fs-accent2:#8a5cff;
    --fs-radius:18px;
  }
  .fs-hero{position:relative;overflow:hidden;border-bottom:1px solid var(--fs-border);}
  .fs-hero-bg{position:absolute;inset:0;background:url({{ asset('assets/images/social-buzz/banner-buzz.jpg')}}) center/cover no-repeat;filter:saturate(1.05) contrast(1.05);transform:scale(1.02);}
  .fs-hero:before{content:"";position:absolute;inset:0;background:
    radial-gradient(1000px 420px at 12% 22%, rgba(138,92,255,.28), transparent 60%),
    radial-gradient(900px 360px at 90% 20%, rgba(255,80,63,.22), transparent 62%),
    linear-gradient(180deg, rgba(0,0,0,.40), rgba(0,0,0,.84));
  }
  .fs-hero-inner{position:relative;padding:110px 0 54px;color:#fff;}
  .fs-pill{display:inline-flex;align-items:center;gap:8px;padding:9px 12px;border-radius:999px;border:1px solid var(--fs-border);background:rgba(255,255,255,.06);font-weight:900;text-transform:uppercase;font-size:12px;letter-spacing:.35px;margin-bottom:12px;}
  .fs-dot{width:8px;height:8px;border-radius:50%;background:var(--fs-accent);box-shadow:0 0 0 6px rgba(255,80,63,.18);animation:pulse 1.5s infinite ease-in-out;}
  @keyframes pulse{0%{transform:scale(.9);opacity:.8}50%{transform:scale(1.05);opacity:1}100%{transform:scale(.9);opacity:.8}}

  .fs-page{background:var(--fs-bg);color:var(--fs-text);padding:22px 0 60px;}
  .fs-grid{display:grid;grid-template-columns:1fr;gap:16px;}
  @media (min-width: 992px){.fs-grid{grid-template-columns: 1fr 380px;gap:18px;}}
  .fs-card{border-radius:var(--fs-radius);border:1px solid var(--fs-border);background:
    radial-gradient(900px 220px at 0% 0%, rgba(138,92,255,.14), transparent 60%),
    rgba(255,255,255,.04);
    backdrop-filter: blur(10px);
    box-shadow:0 18px 55px rgba(0,0,0,.28);
  }
  .fs-pad{padding:14px;}
  .fs-video-wrap{position:relative;overflow:hidden;border-radius:var(--fs-radius);border:1px solid var(--fs-border);background:rgba(0,0,0,.6);}
  .fs-video{width:100%;height:min(70vh, 620px);object-fit:cover;display:block;background:#000;}
  .fs-overlay{position:absolute;inset:0;pointer-events:none;}
  .fs-overlay-top{display:flex;justify-content:space-between;align-items:flex-start;gap:10px;padding:12px;}
  .fs-badge{pointer-events:auto;display:inline-flex;align-items:center;gap:8px;padding:8px 10px;border-radius:999px;border:1px solid var(--fs-border);background:rgba(0,0,0,.45);font-weight:900;font-size:12px;text-transform:uppercase;letter-spacing:.25px;}
  .fs-badge .dot{width:8px;height:8px;border-radius:50%;background:var(--fs-accent);}
  .fs-status{pointer-events:auto;border-radius:12px;border:1px solid var(--fs-border);background:rgba(0,0,0,.45);padding:8px 10px;color:#fff;font-weight:800;font-size:12px;max-width:60%;}
  .fs-bottom{display:flex;flex-wrap:wrap;gap:10px;justify-content:space-between;align-items:center;padding:12px;border-top:1px solid var(--fs-border);}
  .fs-mini{font-size:12px;color:var(--fs-muted);}
  .fs-btn{pointer-events:auto;display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:10px 12px;border-radius:12px;border:1px solid var(--fs-border);background:rgba(255,255,255,.06);color:#fff;font-weight:900;cursor:pointer;user-select:none;}
  .fs-btn.primary{border-color:rgba(255,80,63,.55);background:rgba(255,80,63,.18);}
  .fs-btn.danger{border-color:rgba(255,80,63,.55);background:linear-gradient(180deg, rgba(255,80,63,.96), rgba(255,80,63,.78));}
  .fs-btn:disabled{opacity:.55;cursor:not-allowed;}

  .fs-side h3{margin:0 0 8px;font-weight:950;letter-spacing:-.3px;}
  .fs-side p{margin:0 0 10px;color:var(--fs-muted);font-size:13px;}
  .fs-slot{border-radius:14px;border:1px solid var(--fs-border);background:rgba(0,0,0,.28);padding:12px;margin-bottom:12px;}
  .fs-slot-title{font-weight:950;margin:0 0 6px;}
  .fs-slot small{color:var(--fs-muted);display:block;}
  .fs-row{display:flex;gap:10px;flex-wrap:wrap;}
  .fs-kpi{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px;}
  .fs-kpi .box{border-radius:14px;border:1px solid var(--fs-border);background:rgba(255,255,255,.05);padding:10px;}
  .fs-kpi .box strong{display:block;font-size:18px;font-weight:950;line-height:1;}
  .fs-kpi .box span{display:block;color:var(--fs-muted);font-size:12px;margin-top:4px;}

  .fs-list{list-style:none;padding:0;margin:0;display:grid;gap:10px;}
  .fs-prod{display:flex;gap:10px;align-items:center;border-radius:14px;border:1px solid var(--fs-border);background:rgba(255,255,255,.05);padding:10px;}
  .fs-thumb{width:54px;height:54px;border-radius:12px;border:1px solid var(--fs-border);background:radial-gradient(60px 60px at 30% 30%, rgba(138,92,255,.35), rgba(255,255,255,.06));overflow:hidden;flex:0 0 auto;}
  .fs-thumb img{width:100%;height:100%;object-fit:cover;display:block;}
  .fs-prod strong{display:block;font-weight:950;line-height:1.1;}
  .fs-prod span{color:var(--fs-muted);font-size:12px;display:block;margin-top:2px;}
  .fs-prod button,.fs-prod a{margin-left:auto;text-decoration:none;color:#fff;font-weight:950;border-radius:12px;padding:8px 10px;border:1px solid rgba(255,80,63,.55);background:rgba(255,80,63,.18);}
  .fs-chat{max-height:220px;overflow:auto;border-radius:14px;border:1px solid var(--fs-border);background:rgba(0,0,0,.25);padding:10px;}
  .fs-chat-item{display:flex;gap:8px;align-items:flex-start;padding:8px 0;border-bottom:1px solid rgba(255,255,255,.06);}
  .fs-chat-item:last-child{border-bottom:none;}
  .fs-avatar{width:34px;height:34px;border-radius:999px;border:1px solid var(--fs-border);background:rgba(255,255,255,.06);overflow:hidden;flex:0 0 auto;}
  .fs-avatar img{width:100%;height:100%;object-fit:cover;display:block;}
  .fs-chat-item .meta{font-size:12px;color:var(--fs-muted);}
  .fs-toast{position:fixed;bottom:18px;left:50%;transform:translateX(-50%);z-index:9999;padding:10px 12px;border-radius:12px;border:1px solid var(--fs-border);background:rgba(0,0,0,.70);color:#fff;max-width:min(520px,92vw);display:none;}
  .fs-toast.show{display:block;}
</style>

<section class="fs-hero">
  <div class="fs-hero-bg" aria-hidden="true"></div>
  <div class="container fs-hero-inner">
    <div class="fs-pill"><span class="fs-dot" aria-hidden="true"></span> You are live</div>
    <h1 class="alt-font" style="margin:0;font-weight:950;letter-spacing:-.6px;">FutureStarr Live Studio</h1>
    <p style="margin:10px 0 0;color:var(--fs-muted);font-size:15px;max-width:820px;">
      Go live, pin products, and drive real-time purchases. For “millions scale”, migrate delivery to SFU or LL-HLS; this studio UI stays the same.
    </p>
  </div>
</section>

<section class="fs-page">
  <div class="container">
    <input type="hidden" value="{{ Auth::user()->id }}" id="fs-stream-id">

    <div class="fs-grid">
      {{-- VIDEO STAGE --}}
      <div class="fs-card">
        <div class="fs-video-wrap">
          <video id="fs-local-video" class="fs-video" autoplay playsinline muted></video>

          <div class="fs-overlay">
            <div class="fs-overlay-top">
              <div class="fs-badge" id="fs-live-badge" style="display:none;"><span class="dot"></span> Live</div>
              <div class="fs-status" id="fs-rtc-status">Status: starting…</div>
            </div>
          </div>
        </div>

        <div class="fs-bottom">
          <div class="fs-mini" id="fs-net">Network: —</div>
          <div class="fs-row">
            <button class="fs-btn" id="fs-toggle-video" type="button"><i class="fa fa-video-camera"></i> Video On</button>
            <button class="fs-btn" id="fs-toggle-audio" type="button"><i class="fa fa-microphone"></i> Mic On</button>
            <button class="fs-btn primary" id="fs-pin-drop" type="button"><i class="fa fa-bolt"></i> Pin Drop</button>
            <button class="fs-btn danger" id="fs-end" type="button"><i class="fa fa-stop"></i> End Live</button>
          </div>
        </div>
      </div>

      {{-- COMMERCE + GROWTH PANEL --}}
      <aside class="fs-card fs-pad fs-side">
        <h3>Live Commerce Panel</h3>
        <p>Pin a product, watch viewers rise, and push limited drops.</p>

        <div class="fs-slot">
          <div class="fs-slot-title">Pinned Drop</div>
          <small id="fs-pinned">Nothing pinned yet.</small>
        </div>

        <ul class="fs-list" id="fs-products">
          {{-- Replace with real products (AI thumbnails supported) --}}
          <li class="fs-prod">
            <div class="fs-thumb">
              <img src="{{ asset('assets/images/star-logo.png') }}" alt="AI product preview"
                   onerror="this.onerror=null;this.src='{{ asset('assets/images/star-logo.png') }}';">
            </div>
            <div>
              <strong>AI Cover Art Bundle</strong>
              <span>$19 • Commercial use</span>
            </div>
            <button type="button" class="fs-pin" data-title="AI Cover Art Bundle" data-url="{{ url('/talent-mall') }}">Pin</button>
          </li>

          <li class="fs-prod">
            <div class="fs-thumb">
              <img src="{{ asset('assets/images/star-logo.png') }}" alt="AI product preview"
                   onerror="this.onerror=null;this.src='{{ asset('assets/images/star-logo.png') }}';">
            </div>
            <div>
              <strong>Creator Pack Vol. 1</strong>
              <span>$9 • Instant download</span>
            </div>
            <button type="button" class="fs-pin" data-title="Creator Pack Vol. 1" data-url="{{ url('/talent-mall') }}">Pin</button>
          </li>
        </ul>

        <div class="fs-kpi">
          <div class="box">
            <strong id="fs-viewers">0</strong>
            <span>Viewers</span>
          </div>
          <div class="box">
            <strong id="fs-comments">0</strong>
            <span>Comments</span>
          </div>
        </div>

        <div class="fs-slot" style="margin-top:12px;">
          <div class="fs-slot-title">Live Chat</div>
          <small style="margin-bottom:8px;">Updates are throttled to reduce load.</small>
          <div class="fs-chat" id="fs-chat"></div>
        </div>
      </aside>
    </div>
  </div>
</section>

<div class="fs-toast" id="fs-toast"></div>

<script>
/**
 * 2026 LIVE BROADCASTER (WEBRTC) — STUDIO
 * IMPORTANT SCALING NOTE:
 * - P2P WebRTC is not for “millions” (each viewer = new peer connection).
 * - For huge audiences use:
 *   1) SFU (LiveKit / mediasoup / Janus) for interactive live shopping
 *   2) or RTMP ingest -> LL-HLS/DASH via CDN for broadcast scale
 * Keep this UI; swap transport behind the scenes.
 */

(function(){
  // ========= CONFIG =========
  const STREAM_ID = document.getElementById('fs-stream-id')?.value;
  const WS_URL = "wss://futurestarr.com:6001"; // choose ONE (remove staging conflict)
  const ICE_SERVERS = [
    { urls: ["stun:stun.l.google.com:19302","stun:stun1.l.google.com:19302","stun:stun2.l.google.com:19302"] }
    // PRODUCTION: add TURN to reduce viewer connection failures
    // { urls:"turn:turn.yourdomain.com:3478", username:"user", credential:"pass" }
  ];

  // ========= DOM =========
  const $video = document.getElementById('fs-local-video');
  const $status = document.getElementById('fs-rtc-status');
  const $badge = document.getElementById('fs-live-badge');
  const $net = document.getElementById('fs-net');
  const $toast = document.getElementById('fs-toast');

  const $btnVideo = document.getElementById('fs-toggle-video');
  const $btnAudio = document.getElementById('fs-toggle-audio');
  const $btnEnd = document.getElementById('fs-end');
  const $btnPinDrop = document.getElementById('fs-pin-drop');

  const $viewers = document.getElementById('fs-viewers');
  const $comments = document.getElementById('fs-comments');
  const $chat = document.getElementById('fs-chat');
  const $pinned = document.getElementById('fs-pinned');

  // ========= STATE =========
  let ws = null;
  let pc = null;
  let localStream = null;
  let isVideoOn = true;
  let isAudioOn = true;
  let viewPollTimer = null;
  let lastPollAt = 0;
  let lastPongAt = 0;
  let heartbeatTimer = null;

  // ========= HELPERS =========
  function toast(msg){
    if (window.toastr?.info) return toastr.info(msg);
    $toast.textContent = msg;
    $toast.classList.add('show');
    setTimeout(()=> $toast.classList.remove('show'), 2600);
  }
  function setStatus(text){ $status.textContent = "Status: " + text; }
  function send(payload){
    if (!ws || ws.readyState !== WebSocket.OPEN) return;
    ws.send(JSON.stringify(payload));
  }

  function safeHTML(str){
    // minimal safety for chat rendering
    return String(str ?? "").replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
  }

  // ========= SIGNALING =========
  function startHeartbeat(){
    lastPongAt = Date.now();
    if (heartbeatTimer) clearInterval(heartbeatTimer);
    heartbeatTimer = setInterval(()=>{
      if (!ws || ws.readyState !== WebSocket.OPEN) return;
      send({ type:"ping", username: STREAM_ID });
      if (Date.now() - lastPongAt > 25000){
        setStatus("reconnecting…");
        connectWS();
      }
    }, 10000);
  }

  function connectWS(){
    if (ws) { try{ ws.close(); }catch(e){} }
    ws = new WebSocket(WS_URL);

    ws.onopen = ()=>{
      setStatus("signalling connected");
      startHeartbeat();
      // register streamer
      send({ type:"store_user", username: STREAM_ID });
    };

    ws.onmessage = async (event)=>{
      let data=null;
      try{ data = JSON.parse(event.data); }catch(e){ return; }
      if (!data || !data.type) return;

      if (data.type === "pong"){ lastPongAt = Date.now(); return; }

      // viewer answer
      if (data.type === "answer" && data.answer && pc){
        try{ await pc.setRemoteDescription(data.answer); }
        catch(e){ /* ignore */ }
        return;
      }

      // viewer ICE candidate
      if (data.type === "candidate" && data.candidate && pc){
        try{ await pc.addIceCandidate(data.candidate); }catch(e){}
        return;
      }

      // optional: viewer joined (if your server emits it)
      if (data.type === "viewer_joined"){
        toast("Viewer joined");
        return;
      }
    };

    ws.onclose = ()=>{ setStatus("signalling closed"); };
    ws.onerror = ()=>{ setStatus("signalling error"); };
  }

  // ========= WEBRTC =========
  async function startMedia(){
    setStatus("requesting camera/mic…");
    localStream = await navigator.mediaDevices.getUserMedia({
      video: { frameRate: 30, width: { ideal: 1280 }, height: { ideal: 720 } },
      audio: { echoCancellation:true, noiseSuppression:true, autoGainControl:true }
    });
    $video.srcObject = localStream;
    $badge.style.display = "inline-flex";
    setStatus("media ready");
  }

  async function createPeer(){
    if (pc) { try{ pc.close(); }catch(e){} }
    pc = new RTCPeerConnection({ iceServers: ICE_SERVERS });

    // add tracks (modern API)
    localStream.getTracks().forEach(track => pc.addTrack(track, localStream));

    pc.onicecandidate = (event)=>{
      if (event.candidate){
        send({ type:"store_candidate", username: STREAM_ID, candidate: event.candidate });
      }
    };

    pc.onconnectionstatechange = ()=>{
      const s = pc.connectionState;
      if (s === "connected") setStatus("live (connected)");
      if (s === "failed" || s === "disconnected") setStatus("connection issue");
    };

    // create offer (server should route offer to viewers who join)
    const offer = await pc.createOffer({ offerToReceiveAudio:false, offerToReceiveVideo:false });
    await pc.setLocalDescription(offer);
    send({ type:"store_offer", username: STREAM_ID, offer });
    setStatus("broadcasting offer");
  }

  // ========= SERVER STATUS + METRICS =========
  function setNetworkLabel(){
    const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    if (!conn){ $net.textContent = "Network: —"; return; }
    $net.textContent = "Network: " + (conn.effectiveType || "unknown") + (conn.downlink ? ` • ${conn.downlink} Mbps` : "");
  }

  function startViewPolling(){
    // Reduce load: poll 3s active, 12s background
    if (viewPollTimer) clearInterval(viewPollTimer);
    viewPollTimer = setInterval(()=>{
      const now = Date.now();
      const hidden = document.hidden;
      const minGap = hidden ? 12000 : 3000;
      if (now - lastPollAt < minGap) return;
      lastPollAt = now;
      fetchViewData();
    }, 1000);
  }

  function fetchViewData(){
    $.ajax({
      url: '{!! route('livestream.liveviewCount') !!}',
      type: 'POST',
      data: { "_token":"{{ csrf_token() }}", "stream_id": STREAM_ID },
      success: function(response){
        // response.viewRender already rendered HTML in your backend; safer is JSON list.
        // Keeping your current contract but rendering into modern chat list.
        const v = Number(response.view_count || 0);
        $viewers.textContent = isNaN(v) ? 0 : v;

        // If you can return structured comments, swap this section.
        // For now, try to parse response.viewRender lightly:
        if (response.viewRender){
          // count comments approx by occurrences of a known wrapper
          const html = String(response.viewRender);
          const count = (html.match(/view_comm|col-lg-5|col-lg-7/g) || []).length;
          $comments.textContent = Math.max(0, Math.floor(count/2));

          // render raw server HTML inside a container but minimize layout jank
          $chat.innerHTML = html;
        }
      },
      error: function(){ /* ignore */ }
    });
  }

  function setLiveStatus(type, status){
    return $.ajax({
      url: '{!! route('livestream.live-page-store-data') !!}',
      type: 'POST',
      data: {
        "_token":"{{ csrf_token() }}",
        "stream_id": STREAM_ID,
        "type": type,
        "status": String(status)
      }
    });
  }

  // ========= UI ACTIONS =========
  function toggleVideo(){
    if (!localStream) return;
    isVideoOn = !isVideoOn;
    localStream.getVideoTracks().forEach(t => t.enabled = isVideoOn);
    $btnVideo.innerHTML = isVideoOn
      ? '<i class="fa fa-video-camera"></i> Video On'
      : '<i class="fa fa-video-camera"></i> Video Off';
    toast(isVideoOn ? "Video enabled" : "Video disabled");
  }

  function toggleAudio(){
    if (!localStream) return;
    isAudioOn = !isAudioOn;
    localStream.getAudioTracks().forEach(t => t.enabled = isAudioOn);
    $btnAudio.innerHTML = isAudioOn
      ? '<i class="fa fa-microphone"></i> Mic On'
      : '<i class="fa fa-microphone-slash"></i> Mic Off';
    toast(isAudioOn ? "Microphone enabled" : "Microphone muted");
  }

  function pinDrop(title, url){
    $pinned.innerHTML = `<b>${safeHTML(title)}</b><br><span style="color:var(--fs-muted);font-size:12px;">${safeHTML(url)}</span>`;
    // Optional: broadcast drop update to viewers if your WS server supports it
    send({ type:"drop_update", username: STREAM_ID, text: title, url: url });
    toast("Pinned: " + title);
  }

  async function endStream(){
    try{
      await setLiveStatus("offline", 2);
    }catch(e){}
    try{
      if (heartbeatTimer) clearInterval(heartbeatTimer);
      if (viewPollTimer) clearInterval(viewPollTimer);
      if (pc) pc.close();
      if (ws) ws.close();
      if (localStream) localStream.getTracks().forEach(t=>t.stop());
    }catch(e){}
    window.location.replace("{{ url('/') }}");
  }

  // ========= INIT =========
  async function boot(){
    if (!STREAM_ID){
      setStatus("missing stream id");
      return;
    }

    setNetworkLabel();
    window.addEventListener('online', setNetworkLabel);
    window.addEventListener('offline', setNetworkLabel);

    connectWS();

    // mark online in DB
    setLiveStatus("online", 1).catch(()=>{});

    try{
      await startMedia();
      await createPeer();
      startViewPolling();
      setStatus("live");
    }catch(e){
      setStatus("camera/mic blocked");
      toast("Allow camera & microphone to go live.");
      console.log(e);
    }
  }

  // ========= EVENTS =========
  $btnVideo.addEventListener('click', toggleVideo);
  $btnAudio.addEventListener('click', toggleAudio);
  $btnEnd.addEventListener('click', endStream);

  document.querySelectorAll('.fs-pin').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      pinDrop(btn.dataset.title || "Drop", btn.dataset.url || "{{ url('/talent-mall') }}");
    });
  });

  $btnPinDrop.addEventListener('click', ()=>{
    // default pinned drop (replace with modal selection)
    pinDrop("Limited Drop (Live)", "{{ url('/talent-mall') }}");
  });

  window.addEventListener('beforeunload', ()=>{
    // best-effort offline update (don’t block)
    try{ navigator.sendBeacon && navigator.sendBeacon(
      "{{ route('livestream.live-page-store-data') }}",
      new Blob([new URLSearchParams({
        _token:"{{ csrf_token() }}",
        stream_id: STREAM_ID,
        type:"offline",
        status:"2"
      })], { type:"application/x-www-form-urlencoded" })
    ); }catch(e){}
  });

  // Start
  boot();
})();
</script>
@endsection
