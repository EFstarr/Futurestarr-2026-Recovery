<template>
  <div class="min-h-screen flex flex-col bg-white">
    <SiteHeader />
    <main class="flex-grow">
      <slot />
    </main>
    <SiteFooter />
  </div>
</template>

<script setup>
import SiteHeader from '@/components/layouts/SiteHeader.vue';
import SiteFooter from '@/components/layouts/SiteFooter.vue';
</script>
