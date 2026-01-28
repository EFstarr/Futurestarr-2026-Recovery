// resources/js/app-v2/utils/assets.js
// 2026 Vite-safe asset resolver
// Use this instead of hard-coded `/assets/...` paths in JS/CSS.
//
// Why:
// - Vite fingerprints assets for cache-busting
// - Absolute `/assets/...` URLs bypass Vite and trigger build warnings
// - This helper guarantees import.meta.url resolution

/**
 * Resolve an image (or any static file) that lives under `resources/`
 * Example:
 *   img('@/images/hero-creators-group.png')
 *   img('../images/logo.png')
 */
export function asset(path) {
  if (!path) return '';
  return new URL(path, import.meta.url).href;
}

/**
 * Common aliases for convenience (optional)
 * Keep these paths in sync with your actual resources structure.
 */
export const images = {
  heroCreators: asset('@/images/hero-creators-group.png'),
  logo: asset('@/images/logo.png'),
  star: asset('@/images/star.png'),
};

/**
 * Backward-compatible helper for legacy code
 * Accepts `/assets/...` and maps it to `resources/...` when possible.
 * Use only while migrating old modules.
 */
export function legacyAsset(publicPath) {
  if (!publicPath) return '';
  // If someone passed an absolute URL or already-resolved URL, return as-is
  if (/^(https?:)?\/\//i.test(publicPath)) return publicPath;

  // Map `/assets/images/x.png` -> `@/images/x.png`
  const mapped = publicPath.replace(/^\/assets\/images\//, '@/images/');
  return asset(mapped);
}

