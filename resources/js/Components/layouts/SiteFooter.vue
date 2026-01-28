<template>
  <footer class="bg-[#111827] text-white pt-16 pb-8 px-6 border-t border-gray-800 font-sans">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-8">
      
      <!-- Connect Column (Logo + App Badges) -->
      <div class="flex flex-col items-start col-span-1 md:col-span-1">
        <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-widest border-b border-gray-700 pb-2">
          Connect
        </h4>
        
        <!-- Main Logo -->
        <img 
          src="/assets/images/futurestarr-logo.png" 
          alt="FutureStarr" 
          class="h-12 w-auto mb-6 opacity-90" 
        />
        
        <!-- BADGES ROW -->
        <div class="flex flex-row flex-wrap gap-3 mt-4">
          <!-- Google Play -->
          <a 
            href="https://play.google.com/store/apps/details?id=com.futurestarrmarketplace" 
            target="_blank" 
            rel="noopener noreferrer" 
            class="hover:opacity-80 transition-opacity"
          >
            <img 
              src="/assets/footer/google-play.png" 
              alt="Get it on Google Play" 
              class="h-10 w-auto block" 
            />
          </a>

          <!-- Apple App Store -->
          <a 
            href="https://apps.apple.com/us/app/futurestarr-talent-marketplace/id6449934264" 
            target="_blank" 
            rel="noopener noreferrer" 
            class="hover:opacity-80 transition-opacity"
          >
            <img 
              src="/assets/footer/app-store.png" 
              alt="Download on the App Store" 
              class="h-10 w-auto block" 
            />
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
         <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-widest border-b border-gray-700 pb-2">Quick Links</h4>
         <ul class="space-y-3 text-sm text-amber-300">
           <li><Link :href="route('home')" class="hover:text-white transition-colors">Home</Link></li>
           <li><Link :href="route('about-us')" class="hover:text-white transition-colors">About Us</Link></li>
           <li><Link :href="route('blog.index')" class="hover:text-white transition-colors">Blog</Link></li>
           <li><Link :href="route('contact.index')" class="hover:text-white transition-colors">Contact Us</Link></li>
         </ul>
      </div>

      <!-- Legal -->
      <div>
         <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-widest border-b border-gray-700 pb-2">Legal</h4>
         <ul class="space-y-3 text-sm text-amber-300">
           <li><Link :href="route('privacy-policy')" class="hover:text-white transition-colors">Privacy Policy</Link></li>
           <li><Link :href="route('term-conditions')" class="hover:text-white transition-colors">Terms and Conditions</Link></li>
           <li><Link :href="route('refund-policy')" class="hover:text-white transition-colors">Refund Policy</Link></li>
         </ul>
      </div>

      <!-- Contact Info (UPDATED WITH ADDRESS) -->
      <div>
         <h4 class="text-sm font-bold mb-6 text-amber-400 uppercase tracking-widest border-b border-gray-700 pb-2">Contact Info</h4>
         <div class="space-y-4">
            <div>
              <p class="text-xs text-amber-300 uppercase font-semibold mb-1">Email</p>
              <a href="mailto:support@futurestarr.com" class="text-sm text-amber-300 hover:text-white transition-colors">support@futurestarr.com</a>
            </div>
            
            <div>
              <p class="text-xs text-amber-300 uppercase font-semibold mb-1">Mailing Address</p>
              <p class="text-sm text-amber-300 leading-relaxed">
                FutureStarr Media LLC<br>
                PMB 5191<br>
                285 West Wieuca Road NE<br>
                Atlanta, GA 30342<br>
                United States
              </p>
            </div>
         </div>
      </div>

    </div>
    
    <!-- Copyright -->
    <div class="mt-12 pt-8 border-t border-gray-800 text-center text-xs text-amber-300">
      © {{ new Date().getFullYear() }} Future Starr Media LLC. All rights reserved.
    </div>
  </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>
