// resources/js/app-v2/modules/seller-promoted-products.js
export function initSellerPromotedProducts() {
  const select = document.getElementById('promoted-filter-days');
  if (!select) return;

  select.addEventListener('change', () => {
    const base = select.dataset.routeBase; // e.g. /seller/promote-product
    const days = select.value;

    // Match your current route pattern: .../days/{n}
    // If your route uses a different pattern, adjust here.
    const url = days ? `${base}/days/${encodeURIComponent(days)}` : base;
    window.location.href = url;
  });
}

export default initSellerPromotedProducts;

