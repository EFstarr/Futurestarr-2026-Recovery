// Minimal WebRTC helper stubs used by audio-receiver page.
// If you already have a full implementation, merge these or export the functions from your file.

/**
 * createPeerConnection(config = {})
 * - Creates an RTCPeerConnection if available, otherwise returns null.
 * - Accepts the same config object you'd pass to RTCPeerConnection (e.g. { iceServers: [...] }).
 */
export function createPeerConnection(config = {}) {
  try {
    // Provide a sensible default STUN server when none supplied
    const defaultConfig = {
      iceServers: [{ urls: ['stun:stun.l.google.com:19302'] }],
    };
    const finalConfig = Object.keys(config).length ? config : defaultConfig;
    return new RTCPeerConnection(finalConfig);
  } catch (e) {
    // In SSR/build environments RTCPeerConnection won't exist — warn and return null
    console.warn('[webrtc-peer] RTCPeerConnection not available in this environment', e);
    return null;
  }
}

/**
 * setTrackEnabled(target, kind, enabled)
 * - target: RTCPeerConnection | MediaStream | HTMLMediaElement
 * - kind: 'audio' | 'video' (optional) — if omitted toggles all tracks
 * - enabled: boolean (default true)
 *
 * Toggles the enabled flag for tracks on a PeerConnection (senders) or MediaStream.
 * Returns true if operation applied, false otherwise.
 */
export function setTrackEnabled(target, kind = undefined, enabled = true) {
  try {
    // If PeerConnection, iterate senders
    if (target && typeof target.getSenders === 'function') {
      target.getSenders().forEach((sender) => {
        const track = sender.track;
        if (!track) return;
        if (!kind || track.kind === kind) track.enabled = !!enabled;
      });
      return true;
    }

    // If MediaStream-like
    if (target && typeof target.getAudioTracks === 'function') {
      if (!kind || kind === 'audio') {
        target.getAudioTracks().forEach((t) => {
          try { t.enabled = !!enabled; } catch (_) {}
        });
      }
      if (!kind || kind === 'video') {
        target.getVideoTracks().forEach((t) => {
          try { t.enabled = !!enabled; } catch (_) {}
        });
      }
      return true;
    }

    // If HTMLMediaElement (audio/video element)
    if (target && target.tagName && (target.tagName.toLowerCase() === 'audio' || target.tagName.toLowerCase() === 'video')) {
      try {
        // Muting element is an alternative for disabling playback
        if (!kind || kind === 'audio') target.muted = !enabled;
        return true;
      } catch (_) {
        return false;
      }
    }

    return false;
  } catch (e) {
    console.warn('[webrtc-peer] setTrackEnabled failed', e);
    return false;
  }
}

/**
 * Default export for convenience
 */
export default {
  createPeerConnection,
  setTrackEnabled,
};
