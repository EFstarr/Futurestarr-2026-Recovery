// resources/js/pages/public-profile.js
(() => {
  const cfg = window.FS_PUBLIC_PROFILE || {};
  const $ = window.jQuery;

  // Guard: only run on the public profile page container
  const root = document.querySelector(".fs-public-profile");
  if (!root) return;

  // =========================
  // Live comment (no alerts)
  // =========================
  const sendBtn = root.querySelector(".streamCommentSend");
  if (sendBtn) {
    sendBtn.addEventListener("click", async () => {
      const textarea = root.querySelector(".stream_viewer_comment");
      const comment = (textarea?.value || "").trim();
      const streamId = cfg.sellerId;

      if (!comment || !streamId) return;

      sendBtn.disabled = true;
      try {
        await fetch(cfg.routes.liveComment, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": cfg.csrf,
          },
          body: JSON.stringify({ stream_id: streamId, stream_comment: comment }),
        });

        if (textarea) textarea.value = "";
        // Prefer toastr if present
        if (window.toastr) window.toastr.success("Comment sent");
      } catch (e) {
        if (window.toastr) window.toastr.error("Could not send comment");
      } finally {
        sendBtn.disabled = false;
      }
    });
  }

  // =========================
  // Live stream viewer (WebRTC)
  // =========================
  if (cfg.isLive && cfg.wsUrl && cfg.sellerId) {
    let username = String(cfg.sellerId);
    let peerConn;
    let ws;

    const remoteVideo = document.getElementById("remote-video-stream-view");

    const send = (data) => {
      if (!ws || ws.readyState !== 1) return;
      ws.send(JSON.stringify({ ...data, username }));
    };

    const createAndSendAnswer = () => {
      peerConn.createAnswer()
        .then((answer) => peerConn.setLocalDescription(answer).then(() => answer))
        .then((answer) => send({ type: "send_answer", answer }))
        .catch(() => {});
    };

    const start = () => {
      ws = new WebSocket(cfg.wsUrl);

      ws.onmessage = (event) => {
        const data = JSON.parse(event.data || "{}");
        if (!peerConn) return;

        if (data.type === "offer" && data.offer) {
          peerConn.setRemoteDescription(data.offer).then(createAndSendAnswer).catch(() => {});
        }
        if (data.type === "candidate" && data.candidate) {
          peerConn.addIceCandidate(data.candidate).catch(() => {});
        }
      };

      const configuration = {
        iceServers: [{ urls: ["stun:stun.l.google.com:19302", "stun:stun1.l.google.com:19302", "stun:stun2.l.google.com:19302"] }],
      };
      peerConn = new RTCPeerConnection(configuration);

      peerConn.ontrack = (e) => {
        if (remoteVideo && e.streams && e.streams[0]) {
          remoteVideo.srcObject = e.streams[0];
        }
      };

      peerConn.onicecandidate = (e) => {
        if (!e.candidate) return;
        send({ type: "send_candidate", candidate: e.candidate });
      };

      // Join call
      ws.onopen = () => send({ type: "join_call" });

      // View count (if jQuery exists; otherwise skip)
      if ($ && cfg.routes.streamVisitor) {
        $.ajax({
          url: cfg.routes.streamVisitor,
          type: "POST",
          data: { _token: cfg.csrf, stream_id: username },
        });
      }
    };

    // slight delay so DOM is ready
    setTimeout(start, 500);
  }

  // =========================
  // Profile visitor tracking
  // =========================
  // Remove ipapi dependency (3rd party). Do this server-side or behind your own endpoint.
})();
