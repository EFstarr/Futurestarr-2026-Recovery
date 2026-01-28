/**
 * Lightweight WebSocket client helper (Vite-friendly)
 *
 * Exports:
 * - createWsClient(url, { onMessage, onOpen, onClose, onError }) -> returns native WebSocket
 * - WsClient (alias of createWsClient for named-import compatibility)
 * - default export -> createWsClient
 * - WsClientWrapper class -> higher-level wrapper with optional auto-reconnect and helpers
 *
 * Notes:
 * - The file exports both the low-level factory (for existing consumers) and a wrapper
 *   for new/robust usages (e.g. reconnect, sendJson, heartbeat).
 * - The wrapper is defensive: it checks for a WebSocket implementation and no-ops gracefully
 *   in non-browser environments (server-side builds).
 */

/* eslint-env browser */

function hasWebSocket() {
  return typeof WebSocket !== 'undefined' && WebSocket !== null;
}

/**
 * createWsClient - simple factory returning a native WebSocket
 *
 * @param {string} url
 * @param {Object} handlers
 * @param {Function} handlers.onMessage
 * @param {Function} handlers.onOpen
 * @param {Function} handlers.onClose
 * @param {Function} handlers.onError
 * @returns {WebSocket|null}
 */
export function createWsClient(url, { onMessage, onOpen, onClose, onError } = {}) {
  if (!hasWebSocket()) {
    // During SSR/build-time there is no WebSocket; return null to avoid runtime errors.
    // Consumers should guard for null if they run in non-browser environments.
    console.warn('[ws-client] WebSocket not available in this environment for url:', url);
    return null;
  }

  const ws = new WebSocket(url);

  ws.addEventListener('open', (e) => {
    try { onOpen && onOpen(e); } catch (err) { console.error('[ws-client] onOpen handler error', err); }
  });

  ws.addEventListener('close', (e) => {
    try { onClose && onClose(e); } catch (err) { console.error('[ws-client] onClose handler error', err); }
  });

  ws.addEventListener('error', (e) => {
    try { onError && onError(e); } catch (err) { console.error('[ws-client] onError handler error', err); }
  });

  ws.addEventListener('message', (e) => {
    let data = e.data;
    try {
      data = JSON.parse(e.data);
    } catch (err) {
      // non-JSON payloads are OK; keep raw data
    }
    try { onMessage && onMessage(data, e); } catch (err) { console.error('[ws-client] onMessage handler error', err); }
  });

  return ws;
}

// Named alias expected by some modules
export const WsClient = createWsClient;

// Default export for convenience
export default createWsClient;

/**
 * WsClientWrapper
 *
 * Usage:
 *   const client = new WsClientWrapper(url, { reconnect: true, onMessage: fn });
 *   client.connect();
 *   client.sendJson({ type: 'hello' });
 *   client.close();
 */
export class WsClientWrapper {
  /**
   * @param {string} url
   * @param {Object} [opts]
   * @param {boolean} [opts.reconnect=false]
   * @param {number} [opts.reconnectInterval=1000] initial ms
   * @param {number} [opts.maxReconnectAttempts=10]
   * @param {number} [opts.heartbeatInterval=0] ms >0 sends ping (string "ping") periodically
   * @param {Function} [opts.onMessage]
   * @param {Function} [opts.onOpen]
   * @param {Function} [opts.onClose]
   * @param {Function} [opts.onError]
   */
  constructor(url, opts = {}) {
    this.url = url;
    this.opts = Object.assign(
      {
        reconnect: false,
        reconnectInterval: 1000,
        maxReconnectAttempts: 10,
        heartbeatInterval: 0,
        onMessage: null,
        onOpen: null,
        onClose: null,
        onError: null,
      },
      opts
    );

    this.ws = null;
    this._reconnectAttempts = 0;
    this._heartbeatTimer = null;
    this._closedByUser = false;
  }

  get isConnected() {
    return this.ws && this.ws.readyState === WebSocket.OPEN;
  }

  connect() {
    if (!hasWebSocket()) {
      console.warn('[ws-client-wrapper] WebSocket not available; connect() ignored.');
      return;
    }

    this._closedByUser = false;
    this._open();
  }

  _open() {
    // create underlying ws
    this.ws = createWsClient(this.url, {
      onOpen: (e) => this._handleOpen(e),
      onClose: (e) => this._handleClose(e),
      onError: (e) => this._handleError(e),
      onMessage: (data, e) => this._handleMessage(data, e),
    });

    if (!this.ws) {
      // environment without WebSocket
      return;
    }
  }

  _handleOpen(e) {
    this._reconnectAttempts = 0;
    if (this.opts.heartbeatInterval > 0) this._startHeartbeat();
    try { this.opts.onOpen && this.opts.onOpen(e); } catch (err) { console.error(err); }
  }

  _handleClose(e) {
    this._stopHeartbeat();
    try { this.opts.onClose && this.opts.onClose(e); } catch (err) { console.error(err); }

    if (!this._closedByUser && this.opts.reconnect) {
      this._scheduleReconnect();
    }
  }

  _handleError(e) {
    try { this.opts.onError && this.opts.onError(e); } catch (err) { console.error(err); }
  }

  _handleMessage(data, e) {
    try { this.opts.onMessage && this.opts.onMessage(data, e); } catch (err) { console.error(err); }
  }

  send(data) {
    if (!this.isConnected) {
      console.warn('[ws-client-wrapper] send(): socket not open');
      return false;
    }
    try {
      this.ws.send(data);
      return true;
    } catch (err) {
      console.error('[ws-client-wrapper] send failed', err);
      return false;
    }
  }

  sendJson(obj) {
    try {
      return this.send(JSON.stringify(obj));
    } catch (err) {
      console.error('[ws-client-wrapper] sendJson failed', err);
      return false;
    }
  }

  close(code = 1000, reason = 'client close') {
    this._closedByUser = true;
    this._stopHeartbeat();
    if (this.ws && typeof this.ws.close === 'function') {
      this.ws.close(code, reason);
    }
  }

  _startHeartbeat() {
    this._stopHeartbeat();
    if (this.opts.heartbeatInterval > 0) {
      this._heartbeatTimer = setInterval(() => {
        if (this.isConnected) {
          try { this.ws.send(JSON.stringify({ type: 'ping' })); } catch (_) {}
        }
      }, this.opts.heartbeatInterval);
    }
  }

  _stopHeartbeat() {
    if (this._heartbeatTimer) {
      clearInterval(this._heartbeatTimer);
      this._heartbeatTimer = null;
    }
  }

  _scheduleReconnect() {
    if (this._reconnectAttempts >= this.opts.maxReconnectAttempts) {
      console.warn('[ws-client-wrapper] max reconnect attempts reached');
      return;
    }
    this._reconnectAttempts += 1;
    const delay = Math.min(
      this.opts.reconnectInterval * Math.pow(1.8, this._reconnectAttempts - 1),
      30000
    );
    setTimeout(() => {
      if (!this._closedByUser) this._open();
    }, delay);
  }
}
