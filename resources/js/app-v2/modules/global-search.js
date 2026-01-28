// resources/js/app-v2/modules/global-search.js
// Debounced search using fetch; no jQuery dependency

function getCsrf() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function debounce(fn, ms = 250) {
  let t;
  return (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), ms);
  };
}

export function initGlobalSearch() {
  const input = document.querySelector('#search');
  const results = document.querySelector('.search-results');
  const url = input?.getAttribute('data-url');
  if (!input || !results || !url) return;

  const run = debounce(async () => {
    const q = input.value?.trim();
    if (!q) {
      results.style.display = 'none';
      results.innerHTML = '';
      return;
    }

    results.style.display = 'block';
    results.style.opacity = '1';

    try {
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': getCsrf(),
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ search: q }),
      });

      const data = await res.json();
      if (!data) {
        results.style.display = 'none';
        results.innerHTML = '';
        return;
      }

      results.innerHTML =
        `<li class="search-results-heading">Talents <span class="search-result-counts"> (${data.talentCount || 0})</span></li>` +
        (data.talents || '') +
        `<li class="search-results-heading Categories">Categories <span class="search-result-counts"> (${data.categoriescount || 0})</span></li>` +
        (data.categories || '');
    } catch {
      results.style.display = 'none';
      results.innerHTML = '';
    }
  }, 220);

  input.addEventListener('keyup', run);
  input.addEventListener('change', run);

  window.addEventListener('load', () => {
    results.style.display = 'none';
  });
}

export default initGlobalSearch;

