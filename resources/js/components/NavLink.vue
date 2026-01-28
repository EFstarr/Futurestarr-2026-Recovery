<template>
  <Link :href="href" :class="classes">
    <slot />
  </Link>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

/**
 * A reusable navigation link component that automatically styles
 * itself based on whether the 'active' prop is true.
 */

const props = defineProps({
  href: {
    type: String,
    required: true,
  },
  active: {
    type: Boolean,
    default: false,
  },
});

/**
 * Computed property that returns the correct CSS classes
 * based on the link's active state.
 */
const classes = computed(() =>
  props.active
    ? 'text-sm font-bold text-amber-400 transition-all duration-200 cursor-pointer'
    : 'text-sm text-white hover:text-yellow-400 transition-all duration-200 cursor-pointer'
);
</script>