// resources/js/app-v2/webrtc/webrtc-helpers.js
// Shared WebRTC helpers for sender/receiver/livestream/Android pages.
// Keeps RTC wiring consistent and easier to harden (TURN, auth, throttles).

export const DEFAULT_ICE = Object.freeze({
  iceServers: [
    {
      urls: [
        'stun:stun.l.google.com:19302',
        'stun:stun1.l.google.com:19302',
        'stun:stun2.l.google.com:19302',
      ],
    },
  ],
})

export function getUserMediaSafe(constraints) {
  // Modern API preferred; older getUserMedia is legacy.
  if (navigator.mediaDevices?.getUserMedia) {
    return navigator.mediaDevices.getUserMedia(constraints)
  }

  // Legacy fallback (avoid if possible)
  const legacy =
    navigator.getUserMedia ||
    navigator.webkitGetUserMedia ||
    navigator.mozGetUserMedia

  if (!legacy) {
    return Promise.reject(new Error('getUserMedia not supported'))
  }

  return new Promise((resolve, reject) => {
    legacy.call(navigator, constraints, resolve, reject)
  })
}

export function createPeerConnection({
  ice = DEFAULT_ICE,
  onTrack,
  onIceCandidate,
  onConnectionStateChange,
} = {}) {
  const pc = new RTCPeerConnection(ice)

  // Modern event
  pc.ontrack = (e) => {
    onTrack?.(e)
  }

  pc.onicecandidate = (e) => {
    if (!e.candidate) return
    onIceCandidate?.(e.candidate)
  }

  pc.onconnectionstatechange = () => {
    onConnectionStateChange?.(pc.connectionState)
  }

  return pc
}

export function attachLocalTracks(pc, stream) {
  if (!pc || !stream) return
  // Prefer addTrack, not addStream (deprecated)
  stream.getTracks().forEach((track) => {
    pc.addTrack(track, stream)
  })
}

export function stopStream(stream) {
  if (!stream) return
  stream.getTracks().forEach((t) => {
    try { t.stop() } catch (_) {}
  })
}

export function setVideoElStream(videoEl, stream) {
  if (!videoEl) return
  try {
    videoEl.srcObject = stream
  } catch (_) {
    // very old fallback
    videoEl.src = URL.createObjectURL(stream)
  }
}

export function safeClosePC(pc) {
  if (!pc) return
  try {
    pc.getSenders?.().forEach((s) => {
      try { pc.removeTrack(s) } catch (_) {}
    })
  } catch (_) {}

  try { pc.close() } catch (_) {}
}

