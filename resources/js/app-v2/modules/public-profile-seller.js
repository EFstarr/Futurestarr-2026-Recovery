import { safeBoot } from '../utils/boot';

function notify(type, msg) {
  try {
    if (window.toastr && typeof window.toastr[type] === 'function') return window.toastr[type](msg);
  } catch {}
  try { console[type === 'error' ? 'error' : 'log'](msg); } catch {}
}

async function postForm(url, data) {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const body = new URLSearchParams();
  Object.entries(data).forEach(([k, v]) => body.append(k, v ?? ''));
  const res = await fetch(url, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf },
    body,
  });
  // many legacy routes return json; tolerate non-json
  let json = null;
  try { json = await res.json(); } catch {}
  if (!res.ok) throw json || new Error('Request failed');
  return json;
}

export function bootPublicProfileSeller() {
  safeBoot('public-profile-seller', () => {
    const root = document.querySelector('[data-page="public-profile-seller"]');
    if (!root) return;

    // --- Profile visitor: drop ipapi; let server infer IP
    const pvUrl = root.dataset.profileVisitorUrl;
    if (pvUrl) postForm(pvUrl, { pathname: window.location.pathname }).catch(() => {});

    // --- Send Message modal
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('#send-message-btn');
      if (!btn) return;

      const url = btn.dataset.url || root.dataset.messageSendUrl;
      const to = btn.dataset.to || '';
      const from = btn.dataset.from || '';
      const message = document.getElementById('message_send')?.value || '';

      if (!message.trim()) return notify('warning', 'Message is required.');

      btn.disabled = true;
      const old = btn.textContent;
      btn.textContent = 'Sending';

      try {
        const resp = await postForm(url, { to, from, message });
        if (resp?.success) notify('success', resp.success);
        if (resp?.error) notify('error', resp.error);
        if (resp?.info) notify('info', resp.info);
        if (resp?.required) notify('error', resp.required);

        const msgEl = document.getElementById('message_send');
        if (msgEl) msgEl.value = '';

        // close modal (bootstrap/jQuery legacy safe)
        try { window.jQuery && window.jQuery('#sendMessage').modal('hide'); } catch {}
      } catch {
        notify('error', 'Request failed.');
      } finally {
        btn.disabled = false;
        btn.textContent = old || 'Send';
      }
    });

    // --- Add Rider
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('#add-rider');
      if (!btn) return;

      const url = btn.dataset.url || root.dataset.riderAddUrl;
      const to = btn.dataset.to || '';
      const from = btn.dataset.from || '';

      btn.disabled = true;
      const old = btn.textContent;
      btn.textContent = 'SAVING';

      try {
        const resp = await postForm(url, { to, from });
        if (resp?.success) {
          notify('success', resp.success);
          const div = document.getElementById('div-rider');
          if (div) div.innerHTML = "<span class=emoji>&#x1F44D;</span><h4>You are a rider.</h4>";
          setTimeout(() => window.location.reload(), 500);
          return;
        }
        if (resp?.error) notify('error', resp.error);
        if (resp?.info) notify('info', resp.info);
        if (resp?.required) notify('error', resp.required);
      } catch {
        notify('error', 'Request failed.');
      } finally {
        btn.disabled = false;
        btn.textContent = old || 'SAVE';
      }
    });

    // --- Live viewer comment send (works for both legacy textarea classes)
    document.addEventListener('click', async (e) => {
      const btn = e.target.closest('.streamCommentSend');
      if (!btn) return;

      const url = root.dataset.liveviewerCommentUrl;
      const streamId = document.getElementById('live_page_userid')?.value || '';
      const comment = document.querySelector('.stream_viewer_comment')?.value || document.querySelector('.stream-comment')?.value || '';

      if (!url || !streamId) return notify('error', 'Missing stream data.');
      if (!comment.trim()) return notify('warning', 'Comment is required.');

      try {
        await postForm(url, { stream_id: streamId, stream_comment: comment });
        notify('success', 'Comment sent.');
        const el = document.querySelector('.stream_viewer_comment') || document.querySelector('.stream-comment');
        if (el) el.value = '';
      } catch {
        notify('error', 'Error sending comment.');
      }
    });

    // --- WebRTC Viewer (guarded; only runs if element exists)
    const remoteVideo = document.getElementById('remote-video-stream-view');
    const liveUserId = document.getElementById('live_page_userid')?.value;
    if (remoteVideo && liveUserId) {
      bootWebRTCViewer({ root, remoteVideo, liveUserId });
    }

    // --- Share popup handler (replaces jQuery plugin)
    document.addEventListener('click', (e) => {
      const a = e.target.closest('a.customer.share');
      if (!a) return;
      e.preventDefault();
      const w = 500, h = 400;
      const left = Math.max(0, (window.screen.width - w) / 2);
      const top = Math.max(0, (window.screen.height - h) / 2);
      window.open(a.href, a.title || 'Social Share', `width=${w},height=${h},left=${left},top=${top},resizable=yes`);
    });

    // --- Emoji picker (optional): only load when vendor exists + selectors present
    const hasEmojiInputs = document.querySelector('[data-emojiable="true"]');
    if (hasEmojiInputs) {
      // Keep legacy vendor global if you still ship it; otherwise remove this feature.
      try {
        if (window.EmojiPicker) {
          window.emojiPicker = new window.EmojiPicker({
            emojiable_selector: '[data-emojiable=true]',
            assetsPath: '/assets/vendor/emoji-picker/lib/img/',
            popupButtonClasses: 'icon-smile',
          });
          window.emojiPicker.discover();
        }
      } catch {}
    }
  });
}

// --- WebRTC viewer extracted & guarded
function bootWebRTCViewer({ root, remoteVideo, liveUserId }) {
  const wsUrl = 'wss://futurestarr.com:3002';
  let username = String(liveUserId);
  let peer = null;

  const ws = new WebSocket(wsUrl);
  ws.onmessage = (event) => {
    let data = null;
    try { data = JSON.parse(event.data); } catch { return; }
    if (!peer) return;

    if (data.type === 'offer') {
      peer.setRemoteDescription(data.offer);
      peer.createAnswer((answer) => {
        peer.setLocalDescription(answer);
        ws.send(JSON.stringify({ type: 'send_answer', answer, username }));
      });
    }
    if (data.type === 'candidate' && data.candidate) {
      try { peer.addIceCandidate(data.candidate); } catch {}
    }
  };

  function join() {
    try { document.querySelector('.user_live')?.style && (document.querySelector('.user_live').style.display = 'block'); } catch {}

    peer = new RTCPeerConnection({
      iceServers: [{ urls: ['stun:stun.l.google.com:19302','stun:stun1.l.google.com:19302','stun:stun2.l.google.com:19302'] }],
    });

    peer.onaddstream = (e) => { remoteVideo.srcObject = e.stream; };
    peer.onicecandidate = (e) => {
      if (!e.candidate) return;
      ws.send(JSON.stringify({ type: 'send_candidate', candidate: e.candidate, username }));
    };

    ws.send(JSON.stringify({ type: 'join_call', username }));

    // stream visitor count
    const vUrl = root.dataset.streamVisitorUrl;
    if (vUrl) postForm(vUrl, { stream_id: username }).catch(() => {});
  }

  setTimeout(join, 1500);
}

export default bootPublicProfileSeller;

