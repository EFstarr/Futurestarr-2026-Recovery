// resources/js/app-v2/webrtc/signalling.schema.js
// Dev + runtime shared constants to prevent message-type drift.
// Keep values aligned with the signalling server.

export const SIGNAL = Object.freeze({
  // Client -> Server
  STORE_USER: 'store_user',
  JOIN_CALL: 'join_call',
  STORE_OFFER: 'store_offer',
  SEND_ANSWER: 'send_answer',
  STORE_CANDIDATE: 'store_candidate',
  SEND_CANDIDATE: 'send_candidate',
  PING: 'ping',
  PONG: 'pong',
  HANGUP: 'hangup',

  // Server -> Client
  OFFER: 'offer',
  ANSWER: 'answer',
  CANDIDATE: 'candidate',
})

