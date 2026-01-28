// resources/js/app-v2/utils/boot.js

/**
 * safeBoot(name, fn)
 * - Dedupe: ensures a module boots only once per page load.
 * - Fail-safe: never throws, never blocks rendering.
 */
export function safeBoot(name, fn) {
  try {
    const key = `__fs_booted_${name}`;
    if (window[key]) return;
    window[key] = true;

    if (typeof fn === 'function') fn();
  } catch (e) {
    // never throw
  }
}

export default safeBoot;

