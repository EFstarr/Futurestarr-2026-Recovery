// resources/js/app-v2/webrtc/ws-client.js
// Reconnecting WebSocket client with exponential backoff + jitter.
// Provides ws.send(obj) that JSON-stringifies safely.
// Provides ws.closeClean() to stop reconnect attempts and close the socket.

export function createReconnectingWS(url, opts = {}) {
  const {
    protocols,
    onOpen,
    onClose,
    onError,
    onMessage,

    // Reconnect policy
    reconnect = true,
    minDelayMs = 500,
    maxDelayMs = 15000,
    jitter = 0.25, // 25% jitter
    backoffFactor = 1.6,

    // Heartbeat (optional; server may ignore)
    heartbeat = true,
    heartbeatIntervalMs = 25000,
    heartbeatPayload = { type: 'ping' },
  } = opts

  let socket = null
  let closedByUser = false
  let attempt = 0
  let reconnectTimer = null
  let heartbeatTimer = null
  let lastUrl = url

  const state = {
    isOpen: false,
    lastError: null,
  }

  function clearTimers() {
    if (reconnectTimer) {
      clearTimeout(reconnectTimer)
      reconnectTimer = null
    }
    if (heartbeatTimer) {
      clearInterval(heartbeatTimer)
      heartbeatTimer = null
    }
  }

  function computeDelay() {
    const base = Math.min(maxDelayMs, Math.floor(minDelayMs * Math.pow(backoffFactor, attempt)))
    const rand = (Math.random() * 2 - 1) * jitter // [-jitter, +jitter]
    return Math.max(minDelayMs, Math.floor(base + base * rand))
  }

  function startHeartbeat() {
    if (!heartbeat) return
    if (heartbeatTimer) clearInterval(heartbeatTimer)

    heartbeatTimer = setInterval(() => {
      if (!socket || socket.readyState !== WebSocket.OPEN) return
      try {
        socket.send(JSON.stringify(heartbeatPayload))
      } catch (e) {
        // ignore; reconnect will handle if socket breaks
      }
    }, heartbeatIntervalMs)
  }

  function attachHandlers(ws) {
    ws.onopen = (e) => {
      state.isOpen = true
      state.lastError = null
      attempt = 0
      startHeartbeat()
      onOpen?.(e)
    }

    ws.onmessage = (e) => {
      onMessage?.(e)
    }

    ws.onerror = (e) => {
      state.lastError = e
      onError?.(e)
      // Let onclose handle reconnect
    }

    ws.onclose = (e) => {
      state.isOpen = false
      clearTimers()
      onClose?.(e)

      if (!reconnect || closedByUser) return

      attempt += 1
      const delay = computeDelay()
      reconnectTimer = setTimeout(() => {
        connect(lastUrl)
      }, delay)
    }
  }

  function connect(nextUrl) {
    lastUrl = nextUrl
    clearTimers()

    try {
      socket = protocols ? new WebSocket(nextUrl, protocols) : new WebSocket(nextUrl)
      attachHandlers(socket)
    } catch (e) {
      state.lastError = e
      state.isOpen = false
      if (!reconnect || closedByUser) return
      attempt += 1
      const delay = computeDelay()
      reconnectTimer = setTimeout(() => connect(lastUrl), delay)
    }
  }

  // Public API
  const api = {
    get raw() {
      return socket
    },
    get readyState() {
      return socket?.readyState ?? WebSocket.CLOSED
    },
    get isOpen() {
      return socket?.readyState === WebSocket.OPEN
    },
    get state() {
      return state
    },

    connect(nextUrl = lastUrl) {
      closedByUser = false
      connect(nextUrl)
      return api
    },

    send(payload) {
      // Accept string or object. Objects are JSON-stringified.
      if (!socket || socket.readyState !== WebSocket.OPEN) return false

      try {
        const out = typeof payload === 'string' ? payload : JSON.stringify(payload)
        socket.send(out)
        return true
      } catch (e) {
        state.lastError = e
        return false
      }
    },

    closeClean(code = 1000, reason = 'client_close') {
      closedByUser = true
      clearTimers()
      try {
        socket?.close(code, reason)
      } catch (e) {
        // ignore
      } finally {
        socket = null
        state.isOpen = false
      }
    },
  }

  // Auto-connect immediately
  connect(url)
  return api
}

