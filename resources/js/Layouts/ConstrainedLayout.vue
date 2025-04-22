<template>
    <div>
        <SiteHeader />

        <main class="pt-20 mt-10">
            <SiteAlert />

            <slot />
        </main>

        <SiteFooter />
    </div>
</template>

<script setup>
// You can import composables, stores, etc., here if needed
import SiteHeader from '@/components/layouts/SiteHeader.vue';
import SiteFooter from '@/components/layouts/SiteFooter.vue';
import SiteAlert from '@/components/layouts/SiteAlert.vue';
</script>