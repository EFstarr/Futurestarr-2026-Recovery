// resources/js/app-v2/modules/talent-grid.js
// 2026 hardened: Vite-safe, no jQuery dependency, no optional-chaining assignment targets.
// Handles: price slider, category/star filters, "show more" pagination, and safe DOM swaps.

function getCsrfToken() {
  return (
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
    document.querySelector('input[name="_token"]')?.value ||
    ''
  );
}

function getRoutesFromDom() {
  const root = document.querySelector('[data-talent-grid]');
  return {
    filterUrl: root?.getAttribute('data-filter-url') || null,
    moreUrl: root?.getAttribute('data-more-url') || null,
  };
}

function qs(sel, root = document) {
  return root.querySelector(sel);
}

function qsa(sel, root = document) {
  return Array.from(root.querySelectorAll(sel));
}

function setText(sel, text) {
  const el = qs(sel);
  if (el) el.textContent = String(text ?? '');
}

function safeReplaceOuterHTML(selector, html) {
  if (!html) return;
  const el = document.querySelector(selector);
  if (el) el.outerHTML = html; // ✅ no optional chaining on assignment target
}

function debounce(fn, ms = 250) {
  let t;
  return (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), ms);
  };
}

async function postJson(url, payload, abortSignal) {
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': getCsrfToken(),
      'X-Requested-With': 'XMLHttpRequest',
      Accept: 'application/json',
    },
    body: JSON.stringify(payload),
    signal: abortSignal,
    credentials: 'same-origin',
  });

  // If backend returns HTML fragments inside JSON
  const ct = res.headers.get('content-type') || '';
  if (ct.includes('application/json')) return await res.json();

  // Fallback: allow non-json responses
  const text = await res.text();
  try {
    return JSON.parse(text);
  } catch {
    return { raw: text };
  }
}

/**
 * Expected Blade hooks (recommended):
 *
 * <div data-module="talent-grid"
 *      data-talent-grid
 *      data-filter-url="{{ route('talent.show') }}"
 *      data-more-url="{{ route('show.more.talent') }}">
 *
 * Your existing markup IDs/classes can stay:
 *  - #customRange1
 *  - #demo (or #priceValue)
 *  - #talent_list
 *  - .pagination-row (wrapper that contains .pagination)
 *  - .show_more button with id="<lastTalentId>"
 *  - category checkboxes: .catagoryInputs or [id^="checkbox"]
 *  - star checkboxes: .chech or [id^="star-check"]
 */
export function initTalentGrid() {
  const root = document.querySelector('[data-talent-grid]');
  if (!root) return;

  const { filterUrl, moreUrl } = getRoutesFromDom();

  // Back-compat: if attributes not provided, fall back to global Ziggy route() if present
  const getFilterUrl = () =>
    filterUrl ||
    (typeof window.route === 'function' ? window.route('talent.show') : null);

  const getMoreUrl = () =>
    moreUrl ||
    (typeof window.route === 'function' ? window.route('show.more.talent') : null);

  const slider = qs('#customRange1');
  const talentList = qs('#talent_list');

  if (!talentList) return;

  // Keep display in sync with slider (if present)
  if (slider) {
    const output = qs('#demo') || qs('#priceValue');
    if (output) output.textContent = slider.value ?? '0';
    slider.addEventListener(
      'input',
      () => {
        if (output) output.textContent = slider.value ?? '0';
      },
      { passive: true }
    );
  }

  function readFilters() {
    const price = slider ? Number(slider.value || 0) : 0;

    const category = [];
    qsa('[id^="checkbox"]:checked, .catagoryInputs:checked').forEach((el) => {
      const id = el.getAttribute('data-cat-id') || el.value;
      if (id != null && id !== '') category.push(Number(id));
    });

    const stars = [];
    qsa('[id^="star-check"]:checked, .chech:checked').forEach((el) => {
      const s = el.getAttribute('data-star') || el.value;
      if (s != null && s !== '') stars.push(Number(s));
    });

    return { price, categories: category, stars };
  }

  function applyCategoryActiveStyles() {
    // toggles legacy list highlight class for checked categories
    qsa('[id^="checkbox"], .catagoryInputs').forEach((cb) => {
      const id = cb.getAttribute('data-cat-id') || cb.value;
      const li = id ? document.querySelector(`#list-checkbox${id}`) : null;
      if (!li) return;
      if (cb.checked) li.classList.add('custom-active-talent-li');
      else li.classList.remove('custom-active-talent-li');
    });
  }

  let filterAbort = null;

  const runFilter = debounce(async () => {
    const url = getFilterUrl();
    if (!url) return;

    // Abort previous request
    if (filterAbort) filterAbort.abort();
    filterAbort = new AbortController();

    applyCategoryActiveStyles();

    // Remove legacy blank-state class if present
    talentList.classList.remove('talent_list');

    const payload = readFilters();

    try {
      const response = await postJson(url, payload, filterAbort.signal);

      // Expected server response keys (from your legacy):
      // response.talnets (HTML), response.load_more (HTML), response.customClass (bool)
      if (response?.talnets != null) {
        talentList.innerHTML = response.talnets;
      }

      // handle blank state class
      if (response?.customClass === true) {
        talentList.classList.add('talent_list');
      }

      // ✅ FIXED: no optional chaining on LHS assignment
      if (response?.load_more) {
        safeReplaceOuterHTML('.pagination-row', response.load_more);
      }
    } catch (e) {
      if (e?.name !== 'AbortError') {
        console.error('[talent-grid] filter failed', e);
      }
    }
  }, 250);

  // Event wiring for filters
  root.addEventListener('change', (e) => {
    const t = e.target;
    if (!t) return;

    const isSlider = t.id === 'customRange1';
    const isCategory = t.matches('[id^="checkbox"], .catagoryInputs');
    const isStar = t.matches('[id^="star-check"], .chech');

    if (isSlider || isCategory || isStar) runFilter();
  });

  // "Read more" support (used on some talent grid cards)
  root.addEventListener('click', (e) => {
    const btn = e.target?.closest?.('.moreless-button');
    if (!btn) return;

    e.preventDefault();
    const id = btn.getAttribute('data-id');
    if (!id) return;

    const more = document.querySelector(`.moretext${id}`);
    if (!more) return;

    const isHidden =
      getComputedStyle(more).display === 'none' || more.hasAttribute('hidden');

    if (isHidden) {
      more.style.display = 'block';
      btn.textContent = 'Read less';
    } else {
      more.style.display = 'none';
      btn.textContent = 'Read more';
    }
  });

  // Show more (pagination) — uses event delegation because HTML is swapped
  document.addEventListener('click', async (e) => {
    const btn = e.target?.closest?.('.show_more');
    if (!btn) return;

    e.preventDefault();

    const url = getMoreUrl();
    if (!url) return;

    const talentId = btn.getAttribute('id'); // last item id
    if (!talentId) return;

    const payload = { ...readFilters(), talent_id: talentId };

    // UI: hide button, show loading span if present
    btn.style.display = 'none';
    const loading = document.querySelector('.loding');
    if (loading) loading.style.display = '';

    try {
      const response = await postJson(url, payload);

      // remove loading/button remnants safely
      document.querySelectorAll('.loding').forEach((n) => n.remove());
      document.querySelectorAll('.show_more').forEach((n) => n.remove());

      if (response?.talnets != null) {
        talentList.insertAdjacentHTML('beforeend', response.talnets);
      }

      // ✅ FIXED: no optional chaining on assignment targets
      if (response?.load_more) {
        safeReplaceOuterHTML('.pagination-row', response.load_more);
      }
    } catch (e2) {
      console.error('[talent-grid] show more failed', e2);
      // restore button on error
      btn.style.display = '';
      if (loading) loading.style.display = 'none';
    }
  });

  // Initial styles sync
  applyCategoryActiveStyles();
}

export default initTalentGrid;

