// resources/js/app-v2/modules/flash-toastr.js
// Lightweight flash-toastr integration (keeps things simple & compatible)
// - Imports toastr and its CSS so the module works standalone when loaded
// - Reads flash payload from <meta name="fs-flash"> (preferred), falls back to body[data-flash] or window.__FS_FLASH.payload
// - Clears the payload after consume to avoid repeats
// - Exports both a named init and a default function for compatibility with different boot patterns

import toastr from 'toastr';
import 'toastr/build/toastr.min.css';

function parseJsonSafe(raw) {
  try {
    return raw ? JSON.parse(raw) : null;
  } catch {
    return null;
  }
}

function readPayload(root = document) {
  // 1) meta[name="fs-flash"]
  const meta = root.querySelector?.('meta[name="fs-flash"]') || document.querySelector?.('meta[name="fs-flash"]');
  if (meta?.getAttribute) {
    const raw = meta.getAttribute('content') || '';
    const payload = parseJsonSafe(raw);
    // remove the meta so subsequent boots won't re-show it
    try {
      meta.parentNode && meta.parentNode.removeChild(meta);
    } catch {}
    if (payload) return payload;
  }

  // 2) body dataset fallback
  const bodyRaw = document.body?.dataset?.flash;
  if (bodyRaw) {
    const payload = parseJsonSafe(bodyRaw);
    try {
      delete document.body.dataset.flash;
    } catch {}
    if (payload) return payload;
  }

  // 3) runtime payload (set by server-side scripts or other JS)
  const runtime = window.__FS_FLASH?.payload || null;
  if (runtime) {
    try {
      window.__FS_FLASH.payload = null;
    } catch {}
    return runtime;
  }

  return null;
}

export function initFlashToastr(root = document) {
  return flashToastr(root);
}

export default function flashToastr(root = document) {
  try {
    const payload = readPayload(root);
    if (!payload) return false;

    const type = (payload?.type || payload?.level || 'info').toLowerCase();
    const msg = payload?.message || payload?.msg || payload?.m;
    const title = payload?.title || payload?.tl || '';

    if (!msg) return false;

    // Ensure toastr exists and call the mapped method, fallback to info()
    if (toastr && typeof toastr[type] === 'function') {
      toastr[type](msg, title || '');
    } else if (toastr && typeof toastr.info === 'function') {
      toastr.info(msg, title || '');
    }

    return true;
  } catch (e) {
    // never throw from this module
    // eslint-disable-next-line no-console
    console.error('[flash-toastr] failed', e);
    return false;
  }
}
