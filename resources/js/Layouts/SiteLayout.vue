<template>
  <div class="site-shell">
    <a class="skip-link" href="#main-content">Skip to content</a>

    <SiteHeader />

    <main id="main-content" class="site-main" tabindex="-1" role="main">
      <slot />
    </main>

    <SiteFooter />
    <BackToTop />
  </div>
</template>

<script setup>
import SiteHeader from '@/components/layouts/SiteHeader.vue'
import SiteFooter from '@/components/layouts/SiteFooter.vue'
import BackToTop from '@/components/layouts/BackToTop.vue'
</script>

<style scoped>
.site-shell {
  --site-header-height: 80px;
  --site-footer-height: 0px;
}

.site-main {
  padding-top: var(--site-header-height);
  min-height: calc(100vh - var(--site-header-height) - var(--site-footer-height));
}

.skip-link {
  position: absolute;
  left: -9999px;
  top: 8px;
  background: #111827;
  color: #fff;
  padding: 10px 12px;
  border-radius: 10px;
  z-index: 9999;
}
.skip-link:focus {
  left: 12px;
}
</style>
