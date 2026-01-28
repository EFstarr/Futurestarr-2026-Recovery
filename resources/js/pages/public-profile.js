/* 2026: no jQuery dependency, modern WebRTC, safe DOM bindings */
(function () {
  const qs = (s, root = document) => root.querySelector(s);
  const qsa = (s, root = document) => Array.from(root.querySelectorAll(s));

  // ---------- Product Search (client-side filter hook) ----------
  const search = qs("#fsProductSearch");
  const grid = qs("#fsProductsGrid");
  if (search && grid) {
    search.addEventListener("input", () => {
      const term = (search.value || "").trim().toLowerCase();
      qsa(".fs-product", grid).forEach((card) => {
        const title = card.getAttribute("data-title") || "";
        card.style.display = title.includes(term) ? "" : "none";
      });
    });
  }

  // ---------- Save Comment (delegated) ----------
  document.addEventListener("click", async (e) => {
    const btn = e.target.closest('[data-action="save-comment"]');
    if (!btn) return;

    const url = btn.getAttribute("data-url");
    const postId = btn.getAttribute("data-post-id");
    const csrf = btn.getAttribute("data-csrf");
    const textarea = qs(`#comment_txt_${postId}`);
    const comment = textarea ? textarea.value.trim() : "";

    if (!url || !postId) return;

    btn.disabled = true;
    try {
      const res = await fetch(url, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": csrf || "",
          "Accept": "application/json",
        },
        body: JSON.stringify({ post_id: postId, comment }),
      });
      const data = await res.json().catch(() => ({}));

      // If you have toastr available globally, this will work. Otherwise replace with UI message.
      if (window.toastr) {
        if (data.success) window.toastr.success(data.success);
        else if (data.validation_error) window.toastr.warning(data.validation_error);
        else if (data.error) window.toastr.error(data.error);
        else window.toastr.info("Comment saved.");
      }

      if (data.success) setTimeout(() => window.location.reload(), 800);
    } catch (err) {
      if (window.toastr) window.toastr.error("Failed to save comment.");
    } finally {
      btn.disabled = false;
    }
  });

  // ---------- Rider Join ----------
  const addRiderBtn = qs("#fsAddRiderBtn");
  if (addRiderBtn) {
    addRiderBtn.addEventListener("click", async () => {
      const url = addRiderBtn.getAttribute("data-url");
      const to = addRiderBtn.getAttribute("data-to");
      const from = addRiderBtn.getAttribute("data-from");
      const csrf = addRiderBtn.getAttribute("data-csrf");

      if (!url) return;
      addRiderBtn.disabled = true;

      try {
        const res = await fetch(url, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrf || "",
            "Accept": "application/json",
          },
          body: JSON.stringify({ to, from }),
        });

        const data = await res.json().catch(() => ({}));
        if (window.toastr) {
          if (data.success) window.toastr.success(data.success);
          else if (data.error) window.toastr.error(data.error);
          else window.toastr.info("Updated.");
        }
        if (data.success) setTimeout(() => window.location.reload(), 600);
      } catch (e) {
        if (window.toastr) window.toastr.error("Failed to add rider.");
      } finally {
        addRiderBtn.disabled = false;
      }
    });
  }

  // ---------- Send Message ----------
  const sendBtn = qs("#fsSendMessageBtn");
  if (sendBtn) {
    sendBtn.addEventListener("click", async () => {
      const url = sendBtn.getAttribute("data-url");
      const to = sendBtn.getAttribute("data-to");
      const from = sendBtn.getAttribute("data-from");
      const csrf = sendBtn.getAttribute("data-csrf");
      const msg = (qs("#fsMessageText")?.value || "").trim();
      const errBox = qs("#fsMessageError");

      if (!msg) {
        if (errBox) {
          errBox.textContent = "Message is required.";
          errBox.style.display = "block";
        }
        return;
      }
      if (errBox) errBox.style.display = "none";

      sendBtn.disabled = true;
      try {
        const res = await fetch(url, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrf || "",
            "Accept": "application/json",
          },
          body: JSON.stringify({ to, from, message: msg }),
        });

        const data = await res.json().catch(() => ({}));
        if (window.toastr) {
          if (data.success) window.toastr.success(data.success);
          else if (data.required) window.toastr.error(data.required);
          else if (data.error) window.toastr.error(data.error);
          else window.toastr.info("Sent.");
        }
        if (data.success) {
          qs("#fsMessageText").value = "";
          // close modal if bootstrap/jQuery exists; otherwise user closes manually
          if (window.$) window.$("#sendMessageModal").modal("hide");
        }
      } catch (e) {
        if (window.toastr) window.toastr.error("Failed to send message.");
      } finally {
        sendBtn.disabled = false;
      }
    });
  }

  // ---------- LiveStream Viewer (WebRTC + WebSocket) ----------
  const liveWrap = qs(".fs-live[data-live='1']");
  if (liveWrap) {
    const wsUrl = liveWrap.getAttribute("data-ws-url");
    const streamId = liveWrap.getAttribute("data-stream-id");
    const viewcountUrl = liveWrap.getAttribute("data-viewcount-url");
    const commentUrl = liveWrap.getAttribute("data-comment-url");
    const csrf = liveWrap.getAttribute("data-csrf");

    const remoteVideo = qs("#fsRemoteVideo");
    const commentBox = qs("#fsLiveComment");
    const sendComment = qs("#fsLiveSend");

    let ws = null;
    let pc = null;
    let reconnectAttempt = 0;

    const iceServers = [
      { urls: ["stun:stun.l.google.com:19302", "stun:stun1.l.google.com:19302", "stun:stun2.l.google.com:19302"] },
      // For real scale you will want TURN servers here.
      // { urls: "turn:turn.yourdomain.com:3478", username: "...", credential: "..." }
    ];

    function backoffMs(attempt) {
      // capped exponential backoff
      const base = Math.min(15000, 500 * Math.pow(2, attempt));
      return base + Math.floor(Math.random() * 400);
    }

    function sendWS(payload) {
      if (!ws || ws.readyState !== WebSocket.OPEN) return;
      ws.send(JSON.stringify(payload));
    }

    async function initPeer() {
      pc = new RTCPeerConnection({ iceServers });

      pc.ontrack = (event) => {
        if (!remoteVideo) return;
        const [stream] = event.streams;
        if (stream) remoteVideo.srcObject = stream;
      };

      pc.onicecandidate = (event) => {
        if (event.candidate) {
          sendWS({ type: "send_candidate", username: streamId, candidate: event.candidate });
        }
      };
    }

    async function connectWS() {
      if (!wsUrl) return;

      ws = new WebSocket(wsUrl);

      ws.onopen = async () => {
        reconnectAttempt = 0;
        if (!pc) await initPeer();

        // join viewer room
        sendWS({ type: "join_call", username: streamId });

        // track view count (server-side should rate-limit & de-dupe)
        if (viewcountUrl) {
          fetch(viewcountUrl, {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": csrf || "",
              "Accept": "application/json",
            },
            body: JSON.stringify({ stream_id: streamId }),
          }).catch(() => {});
        }
      };

      ws.onmessage = async (event) => {
        let data = null;
        try { data = JSON.parse(event.data); } catch { return; }
        if (!data || !pc) return;

        if (data.type === "offer" && data.offer) {
          await pc.setRemoteDescription(data.offer);
          const answer = await pc.createAnswer();
          await pc.setLocalDescription(answer);
          sendWS({ type: "send_answer", username: streamId, answer });
        }

        if (data.type === "candidate" && data.candidate) {
          try { await pc.addIceCandidate(data.candidate); } catch {}
        }
      };

      ws.onclose = () => {
        // reconnect
        reconnectAttempt += 1;
        setTimeout(connectWS, backoffMs(reconnectAttempt));
      };

      ws.onerror = () => {
        try { ws.close(); } catch {}
      };
    }

    // comment sending
    if (sendComment && commentBox && commentUrl) {
      sendComment.addEventListener("click", async () => {
        const text = (commentBox.value || "").trim();
        if (!text) return;

        sendComment.disabled = true;
        try {
          await fetch(commentUrl, {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
              "X-CSRF-TOKEN": csrf || "",
              "Accept": "application/json",
            },
            body: JSON.stringify({ stream_id: streamId, stream_comment: text }),
          });
          commentBox.value = "";
        } catch {
          // optional toast
        } finally {
          sendComment.disabled = false;
        }
      });
    }

    // Start
    connectWS();
  }
})();

