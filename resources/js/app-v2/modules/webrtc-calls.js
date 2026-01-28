// resources/js/app-v2/modules/webrtc-calls.js
// 2026 hardened WebRTC calls module (Vite-safe, guest-safe, no inline Blade JS)

import route from 'ziggy-js';

function safeJsonFromMeta(name) {
  const el = document.querySelector(`meta[name="${name}"]`);
  if (!el?.content) return null;
  try {
    return JSON.parse(el.content);
  } catch {
    return null;
  }
}

function getWsUrl(callMeta) {
  return callMeta?.ws_url || 'wss://futurestarr.com:3002';
}

function getApiUpdateUrl(callMeta) {
  // Prefer explicit URL from meta (avoids route name mismatch in mixed environments)
  if (callMeta?.api_update_url) return callMeta.api_update_url;
  // Fallback to Ziggy route if present
  if (typeof window.route === 'function') return window.route('video.call.update');
  return null;
}

function notify(container, message, type = 'info') {
  if (!container) return;
  const el = document.createElement('div');
  el.className = `notification-bubble notification-${type}`;
  el.textContent = message;
  container.appendChild(el);
  setTimeout(() => el.remove(), 5000);
}

export function initWebRtcCalls() {
  const root = document.querySelector('[data-module="webrtc-calls"]');
  if (!root) return;

  const userMeta = safeJsonFromMeta('fs-user');
  const callMeta = safeJsonFromMeta('fs-call');

  // Guest: do nothing (prevents null crashes)
  if (!userMeta?.id) return;

  const ICE_SERVERS = {
    iceServers: [
      { urls: ['stun:stun.l.google.com:19302', 'stun:stun1.l.google.com:19302'] },
    ],
  };

  const state = {
    peerConnection: null,
    localStream: null,
    isMuted: false,
    isVideoEnabled: true,
    activeCall: false,
    callType: 'video',
    targetUserId: null,
    targetUserName: '',
    targetUserAvatar: '',
    currentUser: {
      id: String(userMeta.id),
      name: String(userMeta.name || 'User'),
      avatar: String(userMeta.avatar || callMeta?.default_avatar || ''),
    },
    ws: null,
    wsReady: false,
  };

  const els = {
    callContainer: document.getElementById('call-container'),
    callTitle: document.getElementById('call-modal-title'),
    videoUI: document.getElementById('video-ui'),
    audioUI: document.getElementById('audio-ui'),
    localVideo: document.getElementById('local-video'),
    remoteVideo: document.getElementById('remote-video'),
    audioAvatar: document.getElementById('audio-call-avatar'),
    audioUsername: document.getElementById('audio-call-username'),
    toggleMicBtn: document.getElementById('toggle-mic-btn'),
    toggleVideoBtn: document.getElementById('toggle-video-btn'),
    endCallBtn: document.getElementById('end-call-btn'),
    ringtone: document.getElementById('ringtone'),
    notificationContainer: document.getElementById('notification-container'),
    incomingCallContainer: document.getElementById('incoming-call-container'),
  };

  function showCallUI(statusText) {
    state.activeCall = true;
    els.callContainer?.classList.remove('call-modal-hidden');

    if (state.callType === 'video') {
      if (els.callTitle) els.callTitle.textContent = `Video Call - ${statusText}`;
      if (els.videoUI) els.videoUI.style.display = 'block';
      if (els.audioUI) els.audioUI.style.display = 'none';
      if (els.toggleVideoBtn) els.toggleVideoBtn.style.display = 'inline-block';
    } else {
      if (els.callTitle) els.callTitle.textContent = `Audio Call - ${statusText}`;
      if (els.videoUI) els.videoUI.style.display = 'none';
      if (els.audioUI) els.audioUI.style.display = 'block';
      if (els.toggleVideoBtn) els.toggleVideoBtn.style.display = 'none';
      if (els.audioAvatar) els.audioAvatar.src = state.targetUserAvatar || (callMeta?.default_avatar || '');
      if (els.audioUsername) els.audioUsername.textContent = state.targetUserName || 'Connecting...';
    }
  }

  function cleanupCall(message = null) {
    try {
      state.localStream?.getTracks()?.forEach((t) => t.stop());
    } catch {}
    try {
      state.peerConnection?.close();
    } catch {}

    state.peerConnection = null;
    state.localStream = null;
    state.activeCall = false;
    state.targetUserId = null;
    state.targetUserName = '';
    state.targetUserAvatar = '';

    els.callContainer?.classList.add('call-modal-hidden');
    if (els.remoteVideo) els.remoteVideo.srcObject = null;
    if (els.localVideo) els.localVideo.srcObject = null;

    try {
      els.ringtone?.pause();
      els.ringtone && (els.ringtone.currentTime = 0);
    } catch {}

    if (els.incomingCallContainer) els.incomingCallContainer.innerHTML = '';
    if (message) notify(els.notificationContainer, message, 'info');
  }

  async function setupMedia(type) {
    const constraints = { video: type === 'video', audio: true };
    state.localStream = await navigator.mediaDevices.getUserMedia(constraints);
    if (els.localVideo) els.localVideo.srcObject = state.localStream;
  }

  async function createPeerConnection() {
    state.peerConnection = new RTCPeerConnection(ICE_SERVERS);

    state.localStream?.getTracks()?.forEach((track) => {
      state.peerConnection.addTrack(track, state.localStream);
    });

    state.peerConnection.ontrack = (event) => {
      if (els.remoteVideo) els.remoteVideo.srcObject = event.streams[0];
    };

    state.peerConnection.onicecandidate = (event) => {
      if (event.candidate) sendSignal({ type: 'store_candidate', candidate: event.candidate });
    };
  }

  function showIncomingCallUI(data) {
    try {
      els.ringtone?.play().catch(() => {});
    } catch {}

    const callerName = data.callerName || 'Someone';
    const callType = data.callType || 'video';

    if (!els.incomingCallContainer) return;

    els.incomingCallContainer.innerHTML = `
      <div class="incoming-call-notice">
        <p>${callerName} is ${callType} calling...</p>
        <button id="accept-call-btn" class="call-action-btn" type="button">Accept</button>
        <button id="reject-call-btn" class="call-action-btn end-call-btn" type="button">Decline</button>
      </div>
    `;

    document.getElementById('accept-call-btn')?.addEventListener('click', acceptCall);
    document.getElementById('reject-call-btn')?.addEventListener('click', () => endCall('rejected'));
  }

  function toggleMute() {
    if (!state.localStream) return;
    const track = state.localStream.getAudioTracks()?.[0];
    if (!track) return;

    state.isMuted = !state.isMuted;
    track.enabled = !state.isMuted;

    const mic = els.toggleMicBtn?.querySelector('.fa-microphone');
    const micSlash = els.toggleMicBtn?.querySelector('.fa-microphone-slash');
    if (mic) mic.style.display = state.isMuted ? 'none' : 'inline';
    if (micSlash) micSlash.style.display = state.isMuted ? 'inline' : 'none';
  }

  function toggleVideo() {
    if (state.callType !== 'video' || !state.localStream) return;
    const track = state.localStream.getVideoTracks()?.[0];
    if (!track) return;
    state.isVideoEnabled = !state.isVideoEnabled;
    track.enabled = state.isVideoEnabled;
  }

  function sendSignal(payload) {
    if (!state.ws || !state.wsReady) return;
    const msg = {
      ...payload,
      username: state.currentUser.id,
      callerName: state.currentUser.name,
      callType: state.callType,
      target: state.targetUserId,
    };
    state.ws.send(JSON.stringify(msg));
  }

  function updateCallAPI(statusType, statusCode) {
    const url = getApiUpdateUrl(callMeta);
    if (!url || !state.targetUserId) return;

    const body = {
      sender_id: state.currentUser.id,
      receiver_id: state.targetUserId,
      status: statusCode,
      status_type: statusType,
      type: state.callType,
    };

    // Pull CSRF from meta, if present
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: JSON.stringify(body),
    })
      .then((r) => r.json().catch(() => ({})))
      .catch(() => {});
  }

  async function handleSignaling(data) {
    switch (data.type) {
      case 'offer': {
        // IMPORTANT: include these fields from server if possible:
        // data.callerId, data.callerName, data.callerAvatar, data.callType
        state.targetUserId = String(data.username || data.callerId || '');
        state.callType = data.callType || 'video';
        state.targetUserName = data.callerName || '';
        state.targetUserAvatar = data.callerAvatar || '';

        showIncomingCallUI(data);

        await setupMedia(state.callType);
        await createPeerConnection();
        await state.peerConnection.setRemoteDescription(new RTCSessionDescription(data.offer));
        break;
      }
      case 'answer':
        if (state.peerConnection) {
          await state.peerConnection.setRemoteDescription(new RTCSessionDescription(data.answer));
          showCallUI('Connected');
          updateCallAPI('answered', 2);
        }
        break;
      case 'candidate':
        if (state.peerConnection && data.candidate) {
          await state.peerConnection.addIceCandidate(new RTCIceCandidate(data.candidate));
        }
        break;
      case 'call_ended':
        cleanupCall('Call ended by user.');
        break;
      case 'call_rejected':
        cleanupCall('Call was declined.');
        break;
      default:
        break;
    }
  }

  async function acceptCall() {
    if (state.activeCall) {
      sendSignal({ type: 'reject_call' });
      return;
    }

    if (els.incomingCallContainer) els.incomingCallContainer.innerHTML = '';
    try {
      els.ringtone?.pause();
      els.ringtone && (els.ringtone.currentTime = 0);
    } catch {}

    const answer = await state.peerConnection.createAnswer();
    await state.peerConnection.setLocalDescription(answer);

    sendSignal({ type: 'send_answer', answer });
    updateCallAPI('answered', 2);
    showCallUI('Connected');
  }

  function endCall(reason = 'ended') {
    const signalType = reason === 'ended' ? 'end_call' : 'reject_call';
    const apiStatus = reason === 'ended' ? 4 : 3; // 4 ended, 3 rejected

    updateCallAPI(reason, apiStatus);

    if (state.targetUserId) sendSignal({ type: signalType });
    cleanupCall(`Call ${reason}.`);
  }

  // PUBLIC API for chat UI buttons:
  // window.FSCalls.start('video', id, name, avatar)
  // window.FSCalls.start('audio', id, name, avatar)
  async function start(type, targetId, targetName = '', targetAvatar = '') {
    if (state.activeCall) {
      notify(els.notificationContainer, 'You are already in a call.', 'error');
      return;
    }

    state.callType = type === 'audio' ? 'audio' : 'video';
    state.targetUserId = String(targetId);
    state.targetUserName = String(targetName || '');
    state.targetUserAvatar = String(targetAvatar || '');

    try {
      await setupMedia(state.callType);
      await createPeerConnection();

      const offer = await state.peerConnection.createOffer();
      await state.peerConnection.setLocalDescription(offer);

      sendSignal({ type: 'store_offer', offer });
      updateCallAPI('initiated', 1); // 1 calling
      showCallUI('Calling');
    } catch (e) {
      notify(els.notificationContainer, 'Could not access camera/microphone.', 'error');
      cleanupCall();
    }
  }

  // Wire UI
  els.toggleMicBtn?.addEventListener('click', toggleMute);
  els.toggleVideoBtn?.addEventListener('click', toggleVideo);
  els.endCallBtn?.addEventListener('click', () => endCall('ended'));

  // Socket connect
  const wsUrl = getWsUrl(callMeta);
  try {
    state.ws = new WebSocket(wsUrl);
    state.ws.onopen = () => {
      state.wsReady = true;
      sendSignal({ type: 'store_user' });
    };
    state.ws.onmessage = (evt) => {
      try {
        const data = JSON.parse(evt.data);
        handleSignaling(data);
      } catch {}
    };
    state.ws.onclose = () => {
      state.wsReady = false;
    };
    state.ws.onerror = () => {
      state.wsReady = false;
    };
  } catch {
    notify(els.notificationContainer, 'Call service unavailable.', 'error');
  }

  // Expose stable global (no collisions)
  window.FSCalls = window.FSCalls || {};
  window.FSCalls.start = start;
  window.FSCalls.end = endCall;
}

export default initWebRtcCalls;

