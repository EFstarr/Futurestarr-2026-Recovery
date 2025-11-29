<template>
  <footer class="bg-[#111626] text-white py-16 px-6 border-t border-gray-800 font-sans">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-12">

      <!-- Quick Links -->
      <div>
        <h4 class="text-sm font-bold mb-6 text-[#FF4C4C] uppercase tracking-[0.2em] border-b border-gray-700 pb-2 inline-block">
            Quick Links
        </h4>
        <ul class="space-y-3 text-sm text-gray-400">
          <li><Link :href="route('home')" class="hover:text-white transition-colors duration-200">Home</Link></li>
          <li><Link :href="route('about-us')" class="hover:text-white transition-colors duration-200">About Us</Link></li>
          <li><Link :href="route('search.index')" class="hover:text-white transition-colors duration-200">Starr Search</Link></li>
          <li><Link :href="route('talent.index')" class="hover:text-white transition-colors duration-200">Talent Mall</Link></li>
          <li><Link :href="route('blog.index')" class="hover:text-white transition-colors duration-200">Blog</Link></li>
          <li><Link :href="route('contact.index')" class="hover:text-white transition-colors duration-200">Contact Us</Link></li>
        </ul>
      </div>

      <!-- Legal -->
      <div>
        <h4 class="text-sm font-bold mb-6 text-[#FF4C4C] uppercase tracking-[0.2em] border-b border-gray-700 pb-2 inline-block">
            Legal
        </h4>
        <ul class="space-y-3 text-sm text-gray-400">
          <li><Link :href="route('privacy-policy')" class="hover:text-white transition-colors duration-200">Privacy Policy</Link></li>
          <li><Link :href="route('term-conditions')" class="hover:text-white transition-colors duration-200">Terms and Conditions</Link></li>
          <li><Link :href="route('refund-policy')" class="hover:text-white transition-colors duration-200">Refund Policy</Link></li>
        </ul>
      </div>

      <!-- Contact Us -->
      <div>
        <h4 class="text-sm font-bold mb-6 text-[#FF4C4C] uppercase tracking-[0.2em] border-b border-gray-700 pb-2 inline-block">
            Contact Info
        </h4>
        <div class="text-sm text-gray-400 leading-relaxed space-y-4">
          <p v-if="siteConfig.contact_number">
             <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Phone</span>
             <a :href="`tel:${siteConfig.contact_number}`" class="hover:text-white transition-colors text-base font-medium">{{ siteConfig.contact_number }}</a>
          </p>
          <div v-if="siteConfig.address">
             <span class="block text-xs text-gray-500 uppercase tracking-wider mb-1">Address</span>
             <span v-html="siteConfig.address" class="block"></span>
          </div>
        </div>
      </div>

      <!-- Connect / Logo -->
      <div class="flex flex-col items-start">
        <h4 class="text-sm font-bold mb-6 text-[#FF4C4C] uppercase tracking-[0.2em] border-b border-gray-700 pb-2 inline-block">
            Connect
        </h4>
        
        <!-- LOGO ADDED HERE -->
        <img src="/assets/images/futurestarr-logo.png" alt="FutureStarr" class="h-10 w-auto mb-5 opacity-90 hover:opacity-100 transition-opacity" />

        <div class="flex space-x-3 mb-6">
          <a v-if="siteConfig.facebook" :href="siteConfig.facebook" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#3b5998] hover:text-white transition-all duration-300 text-gray-400"><font-awesome-icon :icon="['fab', 'facebook-f']" /></a>
          <a v-if="siteConfig.twitter" :href="siteConfig.twitter" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#1da1f2] hover:text-white transition-all duration-300 text-gray-400"><font-awesome-icon :icon="['fab', 'twitter']" /></a>
          <a v-if="siteConfig.linkedin" :href="siteConfig.linkedin" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#0077b5] hover:text-white transition-all duration-300 text-gray-400"><font-awesome-icon :icon="['fab', 'linkedin-in']" /></a>
          <a href="https://feeds.feedburner.com/futurestarr/KCicQxJTEqv" target="_blank" class="w-9 h-9 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#ee802f] hover:text-white transition-all duration-300 text-gray-400"><font-awesome-icon :icon="['fas', 'rss']" /></a>
        </div>
        
        <a href="https://play.google.com/store/apps/details?id=com.futurestarrmarketplace&pli=1" target="_blank" class="inline-block opacity-80 hover:opacity-100 transition-opacity">
            <img src="/assets/footer/google-play.png" alt="Get it on Google Play" class="w-32">
        </a>
      </div>
    </div>

    <div class="mt-16 pt-8 border-t border-gray-800 text-center text-xs text-gray-600">
      &copy; {{ new Date().getFullYear() }} Future Starr Media LLC. All rights reserved.
    </div>

    <!-- AdSense Banner (Hidden on Mobile) -->
    <div class="hidden md:block fixed bottom-0 left-0 w-full z-40 bg-white/95 backdrop-blur shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] py-2 text-center border-t border-gray-200">
       <AdSenseAd ad-client="ca-pub-5874817565023470" ad-slot="5937771705" style="display:inline-block; min-height:50px;" />
    </div>
    <BackToTop />
  </footer>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import BackToTop from '@/components/layouts/BackToTop.vue';
import AdSenseAd from '@/components/AdSenseAd.vue';

const page = usePage();
const siteConfig = computed(() => page.props.site_config || {});
</script>
