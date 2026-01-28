// resources/js/app-v2/modules/media-ui.js
// LightSlider + Lightbox init (safe guards so build won't break if libs absent)

export function initMediaUi() {
  document.addEventListener('DOMContentLoaded', () => {
    // LightSlider (jQuery plugin)
    if (window.jQuery && typeof window.jQuery.fn?.lightSlider === 'function') {
      const $ = window.jQuery;
      const el = $('#lightSlider');
      if (el.length) el.lightSlider();
    }

    // Lightbox2
    if (window.lightbox && typeof window.lightbox.option === 'function') {
      window.lightbox.option({
        resizeDuration: 200,
        wrapAround: true,
        fitImagesInViewport: true,
        minHeight: 700,
        minWidth: 700,
      });
    }
  });
}

export default initMediaUi;

