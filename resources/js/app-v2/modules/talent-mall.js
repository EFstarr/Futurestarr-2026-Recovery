// resources/js/app-v2/modules/talent-mall.js
// Page-scoped Talent Mall behaviors (no jQuery). Inertia-safe, delegated, idempotent.
// - Supports both "Read more/less" and "More Info/Less Info" category toggles.
// - Avoids inline style hard-coding by using hidden/aria-expanded when possible.
// - Preserves backward compatibility with existing data attributes/classes.

let _booted = false;
let _handler = null;

function isExpanded(el) {
  // Prefer aria-expanded/data-expanded; fall back to computed display.
  const aria = el.getAttribute('aria-expanded');
  if (aria === 'true') return true;
  if (aria === 'false') return false;

  const data = el.getAttribute('data-expanded');
  if (data === '1' || data === 'true') return true;
  if (data === '0' || data === 'false') return false;

  // Fallback
  return getComputedStyle(el).display !== 'none';
}

function setExpanded(el, expanded) {
  if (!el) return;

  // Accessibility + state
  el.setAttribute('aria-expanded', expanded ? 'true' : 'false');
  el.setAttribute('data-expanded', expanded ? '1' : '0');

  // Prefer native `hidden` if available (cleaner than inline styles)
  // If your CSS depends on display rules, keep both.
  if ('hidden' in el) el.hidden = !expanded;

  // Fallback for legacy markup that doesn’t cooperate with hidden/css
  // (kept minimal; only applied when hidden prop seems ineffective)
  if (!('hidden' in el)) {
    el.style.display = expanded ? 'block' : 'none';
  }
}

function resolveTarget(btn) {
  const targetId = btn.getAttribute('data-target');
  if (!targetId) return null;

  // Accept both "id" and "#id"
  const cleanId = targetId.startsWith('#') ? targetId.slice(1) : targetId;

  // Try ID first
  const byId = document.getElementById(cleanId);
  if (byId) return byId;

  // If target was selector, allow querySelector
  try {
    const sel = targetId.startsWith('#') ? targetId : `#${cleanId}`;
    return document.querySelector(sel);
  } catch {
    return null;
  }
}

function setButtonLabel(btn, expanded) {
  // Preserve your existing “category vs read-more” semantics
  const isCategory =
    btn.classList.contains('authors-moreless-button') ||
    btn.getAttribute('data-kind') === 'category';

  // Allow per-button overrides if Blade sets them
  const expandedText =
    btn.getAttribute('data-label-expanded') ||
    (isCategory ? 'Less Info' : 'Read less');

  const collapsedText =
    btn.getAttribute('data-label-collapsed') ||
    (isCategory ? 'More Info' : 'Read more');

  btn.textContent = expanded ? expandedText : collapsedText;
  btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
}

function normalizeInitialState(btn, target) {
  // If Blade/CSS already controls state, respect it.
  // Otherwise establish a consistent baseline without forcing display.
  const expanded = isExpanded(target);

  btn.setAttribute('aria-controls', target.id || '');
  btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');

  // Ensure target has state attributes for CSS hooks
  target.setAttribute('aria-expanded', expanded ? 'true' : 'false');
  target.setAttribute('data-expanded', expanded ? '1' : '0');

  // If target is currently not visible, prefer hidden=true (non-destructive)
  // Do not force block display here.
  if (!expanded && 'hidden' in target) target.hidden = true;

  setButtonLabel(btn, expanded);
}

export function initTalentMall() {
  if (_booted) return;
  _booted = true;

  // Normalize any existing toggles on first boot (optional but stabilizing)
  document.querySelectorAll('[data-moreless][data-target]').forEach((btn) => {
    const target = resolveTarget(btn);
    if (!target) return;
    normalizeInitialState(btn, target);
  });

  _handler = (e) => {
    const btn = e.target?.closest?.('[data-moreless]');
    if (!btn) return;

    const target = resolveTarget(btn);
    if (!target) return;

    // Toggle
    const nextExpanded = !isExpanded(target);
    setExpanded(target, nextExpanded);
    setButtonLabel(btn, nextExpanded);

    e.preventDefault();
  };

  // Delegated click handler: survives DOM swaps and avoids per-node bindings
  document.addEventListener('click', _handler, { passive: false });
}

/**
 * Optional: if your page-scoped loader supports teardown hooks,
 * call this during navigation to remove listeners cleanly.
 */
export function destroyTalentMall() {
  if (!_booted) return;
  if (_handler) document.removeEventListener('click', _handler);
  _handler = null;
  _booted = false;
}

