// resources/js/app-v2/modules/nav.js (optional hardening)
// Only if you want extra safety for Bootstrap dropdowns on legacy pages.
export function initNav() {
  // No-op unless jQuery exists; avoids runtime errors under Vite.
  const $ = window.jQuery;
  if (!$) return;

  // Ensure dropdowns work even if some pages load scripts late.
  try {
    $('.dropdown-toggle,[data-toggle="dropdown"]').dropdown?.();
  } catch {}
}
export default initNav;

