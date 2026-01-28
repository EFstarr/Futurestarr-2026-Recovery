// resources/js/app-v2/modules/lightslider.js
export function initLightSlider(root = document) {
  const el =
    root.querySelector?.('#lightSlider') ||
    document.querySelector?.('#lightSlider');

  if (!el) return;

  // Avoid double-init
  if (el.dataset.fsInit === '1') return;
  el.dataset.fsInit = '1';

  const boot = () => {
    const $ = window.jQuery || window.$;
    if (!$ || typeof $.fn?.lightSlider !== 'function') return;
    try {
      $(el).lightSlider();
    } catch (e) {
      // eslint-disable-next-line no-console
      console.warn('[lightslider] init failed', e);
    }
  };

  // wait for legacy plugin if needed
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
  } else {
    boot();
  }
}

export default initLightSlider;

