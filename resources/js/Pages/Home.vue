<template>
    <!-- Added bg-gray-900 fallback to prevent white flash -->
    <div class="relative min-h-[85vh] bg-gray-900 bg-cover bg-center flex items-center justify-center transition-all duration-700" :style="{ backgroundImage: `url('${backgroundImage}')` }">
        <div class="absolute inset-0 bg-black/50 z-10"></div>
        
        <div class="relative z-20 flex flex-col items-center justify-center text-center text-white px-4 w-full">
           <div class="bg-black/80 backdrop-blur-md max-w-[95%] md:max-w-[650px] -skew-y-3 py-14 px-8 relative shadow-2xl border border-gray-700/50">
                
                <LoginDialog>
                    <template #activator="{ loginDialog }">
                        <button
                            class="absolute -top-6 left-1/2 -translate-x-1/2 bg-amber-400 hover:bg-amber-500 text-black font-black px-8 py-2 text-lg w-40 shadow-[0_10px_20px_rgba(0,0,0,0.5)] md:hidden skew-y-3 transition-transform active:scale-95 uppercase tracking-wider"
                            @click="loginDialog.open()"
                        >
                            Sign In
                        </button>
                    </template>
                </LoginDialog>

                <div class="skew-y-3 space-y-2">
                    <h1 class="text-5xl md:text-7xl font-black tracking-tighter leading-none">
                        FUTURE<span class="text-amber-400">STARR</span>
                    </h1>
                    <p class="text-xl md:text-3xl font-bold tracking-wide text-gray-100 font-oswald uppercase">
                        The Ultimate Talent Marketplace
                    </p>
                    <div class="w-24 h-1 bg-amber-400 mx-auto my-4 rounded-full"></div>
                    <p class="text-sm md:text-base text-amber-300 font-bold uppercase tracking-[0.2em]">
                        Sell Your Talent Free ★ Make Sales ★ Be Your Own Boss
                    </p>
                </div>

                <div class="absolute -bottom-8 left-0 w-full flex justify-center gap-6 skew-y-3 px-4">
                    <Link :href="route('register')" class="bg-blue-600 hover:bg-blue-700 text-white font-black px-10 py-4 text-xl md:text-2xl w-full md:w-64 shadow-xl transition-all hover:-translate-y-1 rounded-sm uppercase tracking-wide">
                        Earn Now
                    </Link>
                    
                    <LoginDialog>
                        <template #activator="{ loginDialog }">
                            <button
                                class="hidden md:block bg-amber-400 hover:bg-amber-500 text-black font-black px-10 py-4 text-xl md:text-2xl w-64 shadow-xl transition-all hover:-translate-y-1 rounded-sm uppercase tracking-wide"
                                @click="loginDialog.open()"
                            >
                                Sign In
                            </button>
                        </template>
                    </LoginDialog>
                </div>
           </div>
        </div>
    </div>

    <!-- Components -->
    <FeaturedArtists />
    <LetsGetStarted />
    <DiscoverFutureStarr />
    <ExploreMarketplace />
    
    <!-- Added check to prevent errors if blogs is null -->
    <BlogListings :blogs="blogs"/>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

// Assets
import heroDesktop from '@images/webp/hero-bg-new.webp';
import heroMobile from '@images/webp/hero-bg-new-mobile.webp';

// Components
import FeaturedArtists from '@/components/pages/home/FeaturedArtists.vue';
import DiscoverFutureStarr from '@/components/pages/home/DiscoverFutureStarr.vue';
import LetsGetStarted from '@/components/pages/home/LetsGetStarted.vue';
import ExploreMarketplace from '@/components/pages/home/ExploreMarketplace.vue';
import BlogListings from '@/components/BlogListings.vue';
import LoginDialog from '@/components/dialogs/LoginDialog.vue';

defineOptions({ layout: AppLayout });

const page = usePage();
const backgroundImage = ref('');
// Fallback to empty array if undefined
const blogs = computed(() => page.props.blogs || []);

const updateBackground = () => {
    backgroundImage.value = window.innerWidth < 768 ? heroMobile : heroDesktop;
};

onMounted(() => {
    updateBackground();
    window.addEventListener('resize', updateBackground);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', updateBackground);
});
</script>
