<script setup>
defineProps({
  query: String,
  category: String,
  results: Array,
})
</script>

<template>
  <div class="container mx-auto py-8">
    <h1 class="text-2xl font-semibold">Search</h1>

    <p v-if="query" class="mt-2 text-gray-600">
      Showing results for: <strong>{{ query }}</strong>
    </p>

    <p class="mt-6 text-gray-500">
      Search functionality is being finalized.
    </p>
  </div>
</template>

