<template>
  <footer class="bg-[#111827] text-white pt-10 pb-6 px-6 border-t border-gray-800 font-sans">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8">
      <div>
        <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-[0.18em] border-b border-gray-700 pb-2 inline-block">
          Quick Links
        </h4>
        <ul class="space-y-3 text-sm text-gray-300">
          <li>
            <Link :href="route('home')" class="hover:text-white transition-colors duration-200">Home</Link>
          </li>
          <li>
            <Link :href="route('about-us')" class="hover:text-white transition-colors duration-200">About Us</Link>
          </li>
          <li>
            <Link :href="route('search.index')" class="hover:text-white transition-colors duration-200">Starr Search</Link>
          </li>
          <li>
            <Link :href="route('talent.index')" class="hover:text-white transition-colors duration-200">Talent Mall</Link>
          </li>
          <li>
            <Link :href="route('blog.index')" class="hover:text-white transition-colors duration-200">Blog</Link>
          </li>
          <li>
            <Link :href="route('contact.index')" class="hover:text-white transition-colors duration-200">Contact Us</Link>
          </li>
        </ul>
      </div>

      <div>
        <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-[0.18em] border-b border-gray-700 pb-2 inline-block">
          Legal
        </h4>
        <ul class="space-y-3 text-sm text-gray-300">
          <li>
            <Link :href="route('privacy-policy')" class="hover:text-white transition-colors duration-200">Privacy Policy</Link>
          </li>
          <li>
            <Link :href="route('term-conditions')" class="hover:text-white transition-colors duration-200">Terms and Conditions</Link>
          </li>
          <li>
            <Link :href="route('refund-policy')" class="hover:text-white transition-colors duration-200">Refund Policy</Link>
          </li>
        </ul>
      </div>

      <div>
        <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-[0.18em] border-b border-gray-700 pb-2 inline-block">
          Contact Info
        </h4>
        <div class="text-sm text-gray-300 leading-relaxed space-y-4">
          <div>
            <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Email</span>
            <a href="mailto:support@futurestarr.com" class="hover:text-white transition-colors font-medium">support@futurestarr.com</a>
          </div>

          <div v-if="siteConfig.contact_number">
            <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Phone</span>
            <a :href="`tel:${siteConfig.contact_number}`" class="hover:text-white transition-colors font-medium">
              {{ siteConfig.contact_number }}
            </a>
          </div>

          <div>
            <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Locations</span>
            <span v-if="siteConfig.address" v-html="siteConfig.address" class="block"></span>
            <span v-else class="block">Atlanta, GA &amp; Las Vegas, NV</span>
          </div>
        </div>
      </div>

      <div class="flex flex-col items-start">
        <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-[0.18em] border-b border-gray-700 pb-2 inline-block">
          Connect
        </h4>

        <img
          src="/assets/images/futurestarr-logo.png"
          alt="FutureStarr"
          class="h-14 w-auto mb-5 opacity-95 hover:opacity-100 transition-opacity block"
        />

        <div class="flex space-x-3 mb-6">
          <a v-if="siteConfig.facebook" :href="siteConfig.facebook" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#3b5998] hover:text-white transition-all duration-300 text-gray-400">
            <font-awesome-icon :icon="['fab', 'facebook-f']" />
          </a>
          <a v-if="siteConfig.twitter" :href="siteConfig.twitter" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#1da1f2] hover:text-white transition-all duration-300 text-gray-400">
            <font-awesome-icon :icon="['fab', 'twitter']" />
          </a>
          <a v-if="siteConfig.linkedin" :href="siteConfig.linkedin" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#0077b5] hover:text-white transition-all duration-300 text-gray-400">
            <font-awesome-icon :icon="['fab', 'linkedin-in']" />
          </a>
          <a href="https://feeds.feedburner.com/futurestarr/KCicQxJTEqv" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#ee802f] hover:text-white transition-all duration-300 text-gray-400">
            <font-awesome-icon :icon="['fas', 'rss']" />
          </a>
        </div>

        <div class="flex flex-wrap gap-3">
          <a href="https://play.google.com/store/apps/details?id=com.futurestarrmarketplace&pli=1" target="_blank" class="inline-block opacity-90 hover:opacity-100 transition-opacity">
            <img src="/assets/footer/google-play.png" alt="Get it on Google Play" class="w-36 h-auto" />
          </a>
          <a href="https://apps.apple.com/" target="_blank" class="inline-block opacity-90 hover:opacity-100 transition-opacity">
            <img src="/assets/footer/app-store.png" alt="Download on the App Store" class="w-36 h-auto" />
          </a>
        </div>
      </div>
    </div>

    <div class="mt-10 pt-6 border-t border-gray-800 text-center text-xs text-gray-500">
      © {{ new Date().getFullYear() }} Future Starr Media LLC. All rights reserved.
    </div>

    <BackToTop />
  </footer>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import BackToTop from '@/components/layouts/BackToTop.vue';

const page = usePage();
const siteConfig = computed(() => page.props.site_config || {});
</script>
