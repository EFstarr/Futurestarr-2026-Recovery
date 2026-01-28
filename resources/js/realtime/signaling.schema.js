// resources/js/realtime/signaling.schema.js
// Signal constants and small helper utilities for realtime signaling.
// Keep this file minimal and stable so pages like audio-receiver can import named helpers.

/**
 * Core signaling constants (immutable)
 */
export const SIGNAL = Object.freeze({
  HELLO: 'hello',
  JOIN: 'join',
  LEAVE: 'leave',
  OFFER: 'offer',
  ANSWER: 'answer',
  ICE: 'ice',
  PING: 'ping',
});

/**
 * withUsername
 * Convenience helper that returns a message payload enriched with a username.
 * Example:
 *   withUsername({ type: SIGNAL.OFFER, sdp }, 'alice')
 *
 * Accepts either (payload, username) or (username) — falls back defensively.
 */
export function withUsername(payload = {}, username = '') {
  // If called like withUsername("alice"), return a minimal object
  if (typeof payload === 'string' && username === '') {
    return { username: payload };
  }

  return {
    ...(payload || {}),
    username: username || (payload && payload.username) || '',
  };
}

/**
 * Backwards-compatible default export
 * Consumers that import the default object get both SIGNAL and withUsername.
 */
export default {
  SIGNAL,
  withUsername,
};
