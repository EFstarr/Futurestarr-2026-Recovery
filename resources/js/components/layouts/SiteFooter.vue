<template>
  <footer class="bg-[#151829] text-white py-10 px-6 border-t border-gray-800">
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10">

      <div>
        <h4 class="text-lg font-bold mb-4 text-red-500 uppercase tracking-wider">Quick Links</h4>
        <ul class="space-y-2 text-sm text-gray-400">
          <li><Link :href="route('home')" class="hover:text-white transition-colors">Home</Link></li>
          <li><Link :href="route('about-us')" class="hover:text-white transition-colors">About Us</Link></li>
          <li><Link :href="route('search.index')" class="hover:text-white transition-colors">Starr Search</Link></li>
          <li><Link :href="route('talent.index')" class="hover:text-white transition-colors">Talent Mall</Link></li>
          <li><Link :href="route('blog.index')" class="hover:text-white transition-colors">Blog</Link></li>
          <li><Link :href="route('contact.index')" class="hover:text-white transition-colors">Contact Us</Link></li>
        </ul>
      </div>

      <div>
        <h4 class="text-lg font-bold mb-4 text-red-500 uppercase tracking-wider">Legal</h4>
        <ul class="space-y-2 text-sm text-gray-400">
          <li><Link :href="route('privacy-policy')" class="hover:text-white transition-colors">Privacy Policy</Link></li>
          <li><Link :href="route('term-conditions')" class="hover:text-white transition-colors">Terms and Conditions</Link></li>
          <li><Link :href="route('refund-policy')" class="hover:text-white transition-colors">Refund Policy</Link></li>
        </ul>
      </div>

      <div>
        <h4 class="text-lg font-bold mb-4 text-red-500 uppercase tracking-wider">Contact Us</h4>
        <div class="text-sm text-gray-400 leading-relaxed">
          <p v-if="siteConfig.contact_number" class="mb-2">
             <span class="block text-xs text-gray-500 uppercase">Phone</span>
             <a :href="`tel:${siteConfig.contact_number}`" class="hover:text-white transition-colors text-base">{{ siteConfig.contact_number }}</a>
          </p>
          <div v-if="siteConfig.address">
             <span class="block text-xs text-gray-500 uppercase">Address</span>
             <span v-html="siteConfig.address"></span>
          </div>
        </div>
      </div>

      <div>
        <h4 class="text-lg font-bold mb-4 text-red-500 uppercase tracking-wider">Connect</h4>
        <div class="flex space-x-3 mb-4">
          <a v-if="siteConfig.facebook" :href="siteConfig.facebook" target="_blank" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#3b5998] transition-colors text-white"><font-awesome-icon :icon="['fab', 'facebook-f']" /></a>
          <a v-if="siteConfig.twitter" :href="siteConfig.twitter" target="_blank" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#1da1f2] transition-colors text-white"><font-awesome-icon :icon="['fab', 'twitter']" /></a>
          <a v-if="siteConfig.linkedin" :href="siteConfig.linkedin" target="_blank" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#0077b5] transition-colors text-white"><font-awesome-icon :icon="['fab', 'linkedin-in']" /></a>
          <a href="https://feeds.feedburner.com/futurestarr/KCicQxJTEqv" target="_blank" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center hover:bg-[#ee802f] transition-colors text-white"><font-awesome-icon :icon="['fas', 'rss']" /></a>
        </div>
        
        <a href="https://play.google.com/store/apps/details?id=com.futurestarrmarketplace&pli=1" target="_blank" class="inline-block opacity-80 hover:opacity-100 transition-opacity">
            <img src="/assets/footer/google-play.png" alt="Get it on Google Play" class="w-32">
        </a>
      </div>
    </div>

    <div class="mt-12 pt-8 border-t border-gray-800 text-center text-xs text-gray-500">
      &copy; {{ new Date().getFullYear() }} Future Starr Media LLC. All rights reserved.
    </div>

    <div class="hidden md:block fixed bottom-0 left-0 w-full z-40 bg-white/90 backdrop-blur shadow-top py-2 text-center">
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

// Computed property to safely access siteConfig
const siteConfig = computed(() => page.props.site_config || {});
</script>