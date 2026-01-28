<template>
  <section class="px-4 py-10">
    <div class="max-w-7xl mx-auto">
      <h1 class="text-2xl md:text-3xl font-bold text-white">Starr Search</h1>
      <p class="mt-3 text-white/70">
        This page is live. Next step is wiring it into the existing /search legacy directory
        and/or building the Inertia version.
      </p>

      <div class="mt-6 flex flex-wrap gap-3">
        <Link :href="route('search.index')" class="px-4 py-2 rounded-lg bg-amber-400 text-black font-semibold">
          Go to /search
        </Link>

        <Link :href="route('home')" class="px-4 py-2 rounded-lg bg-white/10 text-white border border-white/10">
          Back Home
        </Link>
      </div>

      <div class="mt-8 p-4 rounded-xl bg-white/5 border border-white/10 text-white/80">
        <div class="font-semibold mb-2">Stabilization note</div>
        <ul class="list-disc pl-5 space-y-1">
          <li>This is a placeholder Inertia page to stop 500s.</li>
          <li>It does not replace the legacy Blade search yet.</li>
          <li>Header/footer will render via SiteLayout if you apply it here later.</li>
        </ul>
      </div>
    </div>
  </section>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
</script>

