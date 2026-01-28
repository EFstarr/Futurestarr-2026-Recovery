// resources/js/app-v2/modules/chat.js
// 2026 hardened chat boot (Vite + Inertia-safe + legacy Blade compatible)
// Goals:
// - Bind global listeners once (no double-binding across Inertia navigations)
// - Work with BOTH legacy IDs/classes AND new data-* hooks
// - Do not run for admin role_id === "1"
// - Provide a stable event API: fs:chat:open + fs:chat:toggle
// - Avoid 500-risk changes: no backend assumptions, no route calls here

function getRoleId(hook) {
  return (
    document.querySelector('meta[name="fs-role-id"]')?.getAttribute('content') ||
    document.body?.dataset?.roleId ||
    hook?.dataset?.roleId ||
    ''
  );
}

function getPageKey() {
  return (
    document.querySelector('meta[name="inertia-page-key"]')?.getAttribute('content') ||
    document.querySelector('meta[name="fs-page-key"]')?.getAttribute('content') ||
    document.querySelector('[data-page]')?.getAttribute('data-page') ||
    `${location.pathname}${location.search}`
  );
}

function findChatToggleTargets(root = document) {
  // Supports your current markup:
  // - class="open-chat-window"
  // - id="open-chat-window"
  // - data-open-chat / data-open-chat-id / data-user-id
  return root.querySelectorAll(
    '.open-chat-window, #open-chat-window, [data-open-chat], [data-open-chat-id], [data-user-id]'
  );
}

function inferUserIdFromTarget(target) {
  if (!target) return null;

  // Highest priority explicit attributes
  const direct =
    target.getAttribute?.('data-user-id') ||
    target.getAttribute?.('data-open-chat-id') ||
    target.dataset?.userId ||
    target.dataset?.openChatId ||
    target.getAttribute?.('data-id') ||
    null;

  if (direct) return String(direct);

  // If click landed on an inner element, try closest parent
  const parent = target.closest?.('[data-user-id],[data-open-chat-id],[data-id]');
  if (!parent) return null;

  const fallback =
    parent.getAttribute('data-user-id') ||
    parent.getAttribute('data-open-chat-id') ||
    parent.getAttribute('data-id');

  return fallback ? String(fallback) : null;
}

function dispatchOpen(userId, sourceEl = null) {
  if (!userId) return;

  // Prefer legacy global, if present
  if (typeof window.openChatWindow === 'function') {
    try {
      window.openChatWindow(userId);
      return;
    } catch (e) {
      // eslint-disable-next-line no-console
      console.warn('[chat] legacy openChatWindow failed; falling back to event', e);
    }
  }

  try {
    window.dispatchEvent(new CustomEvent('fs:chat:open', { detail: { userId, source: sourceEl } }));
  } catch {
    // Last resort: simple CSS toggle
    document.body.classList.add('chat-open');
  }
}

function dispatchToggle(open = null) {
  try {
    window.dispatchEvent(new CustomEvent('fs:chat:toggle', { detail: { open } }));
  } catch {
    // fallback
    document.body.classList.toggle('chat-open');
  }
}

export function initChat(root = document) {
  const hook =
    root.querySelector?.('[data-module="chat"]') ||
    document.querySelector?.('[data-module="chat"]') ||
    null;

  // Also detect legacy chat DOM elements (so module can work even without data-module)
  const hasLegacyChatDom = !!(
    document.querySelector('.open-chat-window') ||
    document.querySelector('#open-chat-window') ||
    document.querySelector('[data-chat-root]') ||
    document.querySelector('.chat-module') ||
    document.querySelector('#chat-box')
  );

  if (!hook && !hasLegacyChatDom) return;

  // Role gating
  const roleId = getRoleId(hook);
  if (String(roleId) === '1') return;

  // Global state for dedupe
  window.__FS_CHAT = window.__FS_CHAT || {
    listenerBound: false,
    activePageKey: null,
  };

  // Update active page key every init (Inertia navigations)
  window.__FS_CHAT.activePageKey = getPageKey();

  // Bind listeners once
  if (window.__FS_CHAT.listenerBound) return;
  window.__FS_CHAT.listenerBound = true;

  // Delegated click handler
  document.addEventListener(
    'click',
    (e) => {
      const rawTarget = e.target;
      const target = rawTarget?.closest?.(
        '.open-chat-window, #open-chat-window, [data-open-chat], [data-open-chat-id], [data-user-id]'
      );

      if (!target) return;

      // If it is a link/button, prevent navigation
      e.preventDefault?.();

      // Two modes:
      // 1) If a userId exists => open chat with user
      // 2) Else => just toggle chat UI
      const userId = inferUserIdFromTarget(target);

      if (userId) {
        dispatchOpen(userId, target);
      } else {
        dispatchToggle(null);
      }
    },
    { passive: false }
  );

  // Public programmatic API
  window.fsChat = window.fsChat || {};

  window.fsChat.open = function (userId) {
    dispatchOpen(String(userId || ''), null);
  };

  window.fsChat.toggle = function (open = null) {
    dispatchToggle(open);
  };

  // Optional: allow other modules to request chat open by event
  // Example: window.dispatchEvent(new CustomEvent('fs:chat:open', {detail:{userId:'123'}}));
  // No-op here; listener is on the UI side (legacy chat-box) if you add one.
}

export default initChat;

