// resources/js/app-v2/modules/admin-panel.js
// 2026 hardened admin boot wrapper (Vite + Inertia-safe + stable for mixed Blade pages)
//
// Goals:
// - Only load heavy AdminLTE bundle on admin-like pages
// - Dedupe safely across Inertia navigations WITHOUT blocking true page transitions
// - Role-gate (optional) if meta/body role id present
// - Avoid 500-risk: never throw; never assume globals exist
// - Prefer explicit hook: <div data-module="admin-panel"></div> (recommended)

function getRoleId(el) {
  return (
    document.querySelector('meta[name="fs-role-id"]')?.getAttribute('content') ||
    document.body?.dataset?.roleId ||
    el?.dataset?.roleId ||
    ''
  );
}

function getPageKey() {
  return (
    document.querySelector('meta[name="inertia-page-key"]')?.getAttribute('content') ||
    document.querySelector('[data-page]')?.getAttribute('data-page') ||
    `${location.pathname}${location.search}`
  );
}

function isAdminPage(el) {
  // Strong signals (low false positives)
  if (el) return true;

  const body = document.body;
  const bodyCls = body?.classList;

  // AdminLTE templates commonly use these
  if (bodyCls?.contains('sidebar-mini')) return true;
  if (bodyCls?.contains('layout-fixed')) return true;
  if (bodyCls?.contains('hold-transition')) return true;

  // Structural elements
  if (document.querySelector('.main-sidebar')) return true;
  if (document.querySelector('.content-wrapper')) return true;
  if (document.querySelector('[data-admin-root], #admin-app')) return true;

  // URL heuristic (last resort; can be removed if you prefer)
  const path = location.pathname || '';
  if (path.startsWith('/admin') || path.includes('/dashboard')) return true;

  return false;
}

function markBootedForPageKey(pageKey) {
  window.__FS_ADMIN_PANEL = window.__FS_ADMIN_PANEL || { bootedKeys: new Set(), loading: false };
  if (window.__FS_ADMIN_PANEL.bootedKeys.has(pageKey)) return false;
  window.__FS_ADMIN_PANEL.bootedKeys.add(pageKey);
  return true;
}

async function loadAndInitFull() {
  // Prevent concurrent loads
  window.__FS_ADMIN_PANEL = window.__FS_ADMIN_PANEL || { bootedKeys: new Set(), loading: false };
  if (window.__FS_ADMIN_PANEL.loading) return;
  window.__FS_ADMIN_PANEL.loading = true;

  try {
    const mod = await import('./admin-panel-full');

    // Prefer named init then default, both optionally accept root
    if (typeof mod?.initAdminPanel === 'function') {
      try {
        mod.initAdminPanel(document);
      } catch {
        mod.initAdminPanel();
      }
      return;
    }

    if (typeof mod?.default === 'function') {
      try {
        mod.default(document);
      } catch {
        mod.default();
      }
    }
  } catch (err) {
    // Safe fail
    // eslint-disable-next-line no-console
    console.error('[admin-panel] failed to load admin-panel-full', err);
  } finally {
    window.__FS_ADMIN_PANEL.loading = false;
  }
}

export async function initAdminPanel(root = document) {
  const el =
    root.querySelector?.('[data-module="admin-panel"]') ||
    document.querySelector?.('[data-module="admin-panel"]') ||
    null;

  if (!isAdminPage(el)) return;

  // Optional role gate: if role exists and is NOT admin, skip.
  // If role is missing, do NOT block (keeps legacy admin pages working).
  const roleId = getRoleId(el);
  if (roleId && String(roleId) !== '1') return;

  const pageKey = getPageKey();
  const okToBoot = markBootedForPageKey(pageKey);
  if (!okToBoot) return;

  await loadAndInitFull();
}

export default initAdminPanel;

