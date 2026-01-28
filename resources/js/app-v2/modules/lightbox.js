// resources/js/app-v2/modules/lightbox.js
export function initLightbox() {
  const lb = window.lightbox;
  if (!lb || typeof lb.option !== 'function') return;

  // Dedup
  window.__FS_LIGHTBOX = window.__FS_LIGHTBOX || {};
  if (window.__FS_LIGHTBOX.booted) return;
  window.__FS_LIGHTBOX.booted = true;

  try {
    lb.option({
      resizeDuration: 200,
      wrapAround: true,
      fitImagesInViewport: true,
      minHeight: 700,
      minWidth: 700,
    });
  } catch (e) {
    // eslint-disable-next-line no-console
    console.warn('[lightbox] option failed', e);
  }
}

export default initLightbox;

