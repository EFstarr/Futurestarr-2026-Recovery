// resources/js/pages/audio-receiver.js
import { WsClient } from "../realtime/ws-client";
import { withUsername } from "../realtime/signaling.schema";
import { createPeerConnection, setTrackEnabled } from "../realtime/webrtc-peer";

async function getAudioOnlyStream() {
  return navigator.mediaDevices.getUserMedia({ audio: true, video: false });
}

/**
 * Expected signaling server messages (legacy):
 *  - { type: "offer", offer }
 *  - { type: "candidate", candidate }
 *
 * Receiver sends:
 *  - { type: "join_call", username }
 *  - { type: "send_answer", answer, username }
 *  - { type: "send_candidate", candidate, username }
 */
export async function initAudioReceiver(rootEl) {
  const username = rootEl.dataset.username || "";
  const wssUrl = rootEl.dataset.wssUrl || "wss://futurestarr.com:3002";

  const precallEl = rootEl.querySelector("#fs-precall");
  const callShellEl = rootEl.querySelector("#fs-call-shell");

  const statusEl = rootEl.querySelector("#fs-status");
  const liveStatusEl = rootEl.querySelector("#fs-live-status");

  const localEl = rootEl.querySelector("#fs-local-media");
  const remoteEl = rootEl.querySelector("#fs-remote-media");

  const setStatus = (t) => statusEl && (statusEl.textContent = t);
  const setLive = (t) => liveStatusEl && (liveStatusEl.textContent = t);

  let ws = null;
  let pc = null;
  let localStream = null;
  let remoteStream = new MediaStream();
  let muted = false;

  const showCallUI = () => {
    if (precallEl) precallEl.style.display = "none";
    if (callShellEl) callShellEl.style.display = "block";
  };

  const showPrecallUI = () => {
    if (precallEl) precallEl.style.display = "block";
    if (callShellEl) callShellEl.style.display = "none";
  };

  const cleanup = () => {
    ws?.close();
    pc?.close();

    localStream?.getTracks()?.forEach((t) => t.stop());
    remoteStream?.getTracks()?.forEach((t) => t.stop());

    ws = null;
    pc = null;
    localStream = null;
    remoteStream = new MediaStream();
  };

  // Attach remote tracks
  const onTrack = (e) => {
    const incoming = e.streams?.[0];
    if (incoming) {
      remoteEl.srcObject = incoming;
    } else {
      remoteStream.addTrack(e.track);
      remoteEl.srcObject = remoteStream;
    }
    setLive("Receiving audio…");
  };

  async function acceptCall() {
    try {
      setStatus("Connecting…");
      showCallUI();

      // Must be user gesture for audio policies (Accept button)
      localStream = await getAudioOnlyStream();
      localEl.srcObject = localStream;

      ws = new WsClient(wssUrl, {
        onOpen: () => setLive("Connected (joining…)"),
        onClose: () => setLive("Disconnected (reconnecting…)"),
      }).connect();

      pc = createPeerConnection({
        onIceCandidate: (candidate) => {
          ws.sendJson(withUsername({ type: "send_candidate", candidate }, username));
        },
        onConnectionState: (state) => setLive(`Peer: ${state}`),
      });

      pc.ontrack = onTrack;

      // Add local audio track
      for (const track of localStream.getTracks()) {
        pc.addTrack(track, localStream);
      }

      // Handle signaling
      ws.onMessage = async (data) => {
        if (!pc) return;

        if (data?.type === "offer" && data.offer) {
          setLive("Offer received (answering…)");

          await pc.setRemoteDescription(data.offer);
          const answer = await pc.createAnswer();
          await pc.setLocalDescription(answer);

          ws.sendJson(withUsername({ type: "send_answer", answer }, username));
          setLive("Answer sent");
        }

        if (data?.type === "candidate" && data.candidate) {
          try {
            await pc.addIceCandidate(data.candidate);
          } catch (_) {}
        }
      };

      // Join
      ws.sendJson(withUsername({ type: "join_call" }, username));
      setLive("Joined (waiting for offer)");

    } catch (err) {
      cleanup();
      showPrecallUI();
      setStatus("Failed to start audio. Check mic permissions.");
    }
  }

  function hangup() {
    setLive("Call ended");
    cleanup();
    showPrecallUI();
    setStatus("Ended");
  }

  function decline() {
    // Optional: send a decline signal if your server supports it
    // ws?.sendJson(withUsername({ type: "decline_call" }, username));
    hangup();
  }

  function toggleMute() {
    muted = !muted;
    if (localStream) setTrackEnabled(localStream, "audio", !muted);
  }

  // Wire UI
  rootEl.querySelector('[data-action="accept"]')?.addEventListener("click", acceptCall);
  rootEl.querySelector('[data-action="decline"]')?.addEventListener("click", decline);
  rootEl.querySelector('[data-action="hangup"]')?.addEventListener("click", hangup);
  rootEl.querySelector('[data-action="toggle-mute"]')?.addEventListener("click", toggleMute);

  // initial
  showPrecallUI();
  setStatus("Waiting…");

  window.addEventListener("beforeunload", cleanup, { once: true });
}

