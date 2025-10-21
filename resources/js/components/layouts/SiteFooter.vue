<template>
  <footer class="bg-[#151829] text-white py-10 px-6">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10">

      <!-- Quick Links -->
      <div>
        <h4 class="text-lg font-semibold mb-4 text-red-400">Quick Links</h4>
        <ul class="space-y-2 text-sm text-gray-300">
          <li><Link :href="route('home')" class="hover:text-amber-400">Home</Link></li>
          <li><Link :href="route('about-us')" class="hover:text-amber-400">About Us</Link></li>
          <li><Link :href="route('search.index')" class="hover:text-amber-400">Starr Search</Link></li>
          <li><Link :href="route('talent.index')" class="hover:text-amber-400">Talent Mall</Link></li>
          <li><Link :href="route('blog.index')" class="hover:text-amber-400">Blog</Link></li>
          <li><Link :href="route('contact-us.index')" class="hover:text-amber-400">Contact Us</Link></li>
        </ul>
      </div>

      <!-- Terms & Privacy -->
      <div>
        <h4 class="text-lg font-semibold mb-4 text-red-400">Terms & Privacy</h4>
        <ul class="space-y-2 text-sm text-gray-300">
          <li><Link :href="route('privacy-policy')" class="hover:text-amber-400">Privacy Policy</Link></li>
          <li><Link :href="route('term-conditions')" class="hover:text-amber-400">Terms and Conditions</Link></li>
          <li><Link :href="route('refund-policy')" class="hover:text-amber-400">Refund Policy</Link></li>
        </ul>
      </div>

      <!-- Contact Info -->
      <div>
        <h4 class="text-lg font-semibold mb-4 text-red-400">Contact Us</h4>
        <p class="text-sm text-gray-300 leading-relaxed">
          <!-- Dynamically display contact info from site configuration -->
          <span v-if="siteConfig.contact_number" class="block">
            Phone: <a :href="`tel:${siteConfig.contact_number}`" class="hover:text-amber-400">{{ siteConfig.contact_number }}</a>
          </span>
          <span v-if="siteConfig.address" v-html="siteConfig.address"></span>
        </p>
      </div>

      <!-- Social & App -->
      <div>
        <h4 class="text-lg font-semibold mb-4 text-red-400">Connect with Us</h4>
        <div class="flex space-x-4 mb-4 text-xl">
          <a v-if="siteConfig.facebook" :href="siteConfig.facebook" target="_blank" class="bg-white hover:bg-red-600 rounded-full px-3 py-1 transition-all">
            <font-awesome-icon :icon="['fab', 'facebook-f']" class="text-black" />
          </a>
          <a v-if="siteConfig.twitter" :href="siteConfig.twitter" target="_blank" class="bg-white hover:bg-red-600 rounded-full px-2 py-1 transition-all">
            <font-awesome-icon :icon="['fab', 'twitter']" class="text-black" />
          </a>
          <a v-if="siteConfig.linkedin" :href="siteConfig.linkedin" target="_blank" class="bg-white hover:bg-red-600 rounded-full px-2.5 py-1 transition-all">
            <font-awesome-icon :icon="['fab', 'linkedin']" class="text-black" />
          </a>
          <a href="https://feeds.feedburner.com/futurestarr/KCicQxJTEqv" target="_blank" class="bg-white hover:bg-red-600 rounded-full px-2.5 py-1 transition-all">
            <font-awesome-icon :icon="['fas', 'rss']" class="text-black" />
          </a>
        </div>
        <a href="https://play.google.com/store/apps/details?id=com.futurestarrmarketplace&pli=1" target="_blank">
          <img :src="googlePlayImage" alt="Get it on Google Play" class="w-36">
        </a>
      </div>

    </div>

    <!-- Footer Bottom -->
    <div class="mt-10 border-t border-gray-700 pt-6 text-center text-xs text-gray-400">
      &copy; {{ new Date().getFullYear() }} Future Starr Media LLC. All rights reserved.
    </div>

    <!-- AdSense Ad Slots -->
    <!-- Sticky Footer Ad -->
    <div class="sticky-footer-ad">
      <AdSenseAd ad-client="ca-pub-5874817565023470" ad-slot="5937771705" />
    </div>

    <!-- Bottom Multiplex Ad -->
    <div class="bottom-multiplex-ad mt-4">
      <AdSenseAd ad-client="ca-pub-5874817565023470" ad-slot="1581681537" />
    </div>

    <!-- Back to Top Button -->
    <BackToTop />
  </footer>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

// Local Assets
import googlePlayImage from '@images/webp/google-play.webp';

// Components
import BackToTop from '@/components/layouts/BackToTop.vue';
import AdSenseAd from '@/components/AdSenseAd.vue';

// --- Composables ---
const page = usePage();

// --- Computed Properties ---
// Safely access siteConfig from shared Inertia props
const siteConfig = computed(() => page.props.siteConfig || {});
</script>

<style scoped>
.sticky-footer-ad {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  background: #f1f1f1; /* A light background to avoid transparent flicker */
  z-index: 1000;
  display: flex;
  justify-content: center;
  align-items: center;
}
</style>
