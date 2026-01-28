// resources/js/app-v2/legacy/loader.js

const loaded = new Set();
const inited = new Set();

function once(key, fn) {
  if (inited.has(key)) return;
  inited.add(key);
  try { fn(); } catch (e) { console.error(`[legacy:init] ${key}`, e); }
}

function loadScript(src) {
  return new Promise((resolve, reject) => {
    if (!src) return resolve();
    if (loaded.has(src)) return resolve();

    const s = document.createElement("script");
    s.src = src;
    s.async = false; // preserve order when needed
    s.onload = () => { loaded.add(src); resolve(); };
    s.onerror = (e) => reject(e);
    document.head.appendChild(s);
  });
}

function loadInline(code, key) {
  return new Promise((resolve) => {
    const k = key || `inline:${code?.slice(0, 48)}`;
    if (loaded.has(k)) return resolve();
    const s = document.createElement("script");
    s.text = code;
    document.head.appendChild(s);
    loaded.add(k);
    resolve();
  });
}

/**
 * Boot legacy globals that are safe to exist on every page.
 * This should be SMALL and carefully guarded.
 */
export async function bootLegacyGlobal() {
  // Example: if you still rely on jQuery plugins in legacy areas, load once here.
  // await loadScript("https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js");

  // Example init guard (runs once per full browser session)
  once("legacy:global", () => {
    // window.LegacyBooted = true; // optional
  });
}

/**
 * Page-scoped legacy loading.
 * Call this from Inertia navigation hooks with a stable page key.
 */
export async function bootLegacyForPage({ pageName, scripts = [], inline = [] }) {
  const key = `page:${pageName || "unknown"}`;

  // Load scripts in order, but only once per session
  for (const src of scripts) await loadScript(src);

  // Inline snippets should be minimized; still supported if needed
  for (const item of inline) await loadInline(item.code, item.key);

  // Per-page init can run every time OR once; choose intentionally.
  // Default: run every navigation but guard inside init function itself.
  // If you want "once per session", wrap in once(key, ...)
  once(`${key}:initOnce`, () => {
    if (typeof window.fsLegacyPageInit === "function") {
      window.fsLegacyPageInit(pageName);
    }
  });
}

