<template>
    <div class="min-h-screen flex flex-col bg-white">
        
        <SiteHeader />

        <main class="flex-grow">
            <div class="relative min-h-[90vh] bg-cover bg-center flex items-center justify-center" :style="{ backgroundImage: `url('${backgroundImage}')` }">
                <div class="absolute inset-0 bg-black/40 z-10"></div>
                
                <div class="relative z-20 flex flex-col items-center justify-center text-center text-white px-4 w-full">
                   <div class="bg-black/90 backdrop-blur-sm max-w-[95%] md:max-w-[600px] -skew-y-3 py-12 px-6 relative shadow-2xl border border-gray-800">
                        
                        <LoginDialog>
                            <template #activator="{ loginDialog }">
                                <button
                                    class="absolute -top-8 left-1/2 -translate-x-1/2 bg-amber-400 hover:bg-amber-500 text-black font-black px-8 py-3 text-xl w-48 shadow-lg md:hidden skew-y-3 transition-transform active:scale-95"
                                    @click="loginDialog.open()"
                                >
                                    SIGN IN
                                </button>
                            </template>
                        </LoginDialog>

                        <div class="skew-y-3">
                            <h1 class="text-5xl md:text-6xl font-black tracking-tighter">
                                FUTURE<span class="text-amber-400">STARR</span>
                            </h1>
                            <p class="mt-4 text-xl md:text-2xl font-medium tracking-wide text-gray-200">
                                THE ULTIMATE TALENT MARKETPLACE
                            </p>
                            <p class="mt-2 text-sm md:text-base text-amber-400 font-bold uppercase tracking-widest">
                                Sell Your Talent Free ★ Make Sales ★ Be Your Own Boss
                            </p>
                        </div>

                        <div class="absolute -bottom-8 left-0 w-full flex justify-center gap-6 skew-y-3 px-4">
                            <Link :href="route('register')" class="bg-blue-600 hover:bg-blue-700 text-white font-black px-8 py-4 text-2xl w-full md:w-64 shadow-xl transition-all hover:-translate-y-1">
                                EARN NOW
                            </Link>
                            
                            <LoginDialog>
                                <template #activator="{ loginDialog }">
                                    <button
                                        class="hidden md:block bg-amber-400 hover:bg-amber-500 text-black font-black px-8 py-4 text-2xl w-64 shadow-xl transition-all hover:-translate-y-1"
                                        @click="loginDialog.open()"
                                    >
                                        SIGN IN
                                    </button>
                                </template>
                            </LoginDialog>
                        </div>
                   </div>
                </div>
            </div>

            <FeaturedArtists />
            <LetsGetStarted />
            <DiscoverFutureStarr />
            <ExploreMarketplace />
            <BlogListings :blogs="blogs"/>
        </main>

        <SiteFooter />

    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';

// --- NEW IMPORTS (Header & Footer) ---
import SiteHeader from '@/components/layouts/SiteHeader.vue';
import SiteFooter from '@/components/layouts/SiteFooter.vue';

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

// --- State & Logic ---
const page = usePage();
const backgroundImage = ref('');

// Access props passed from HomeController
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

<style>
@import 'animate.css';

body {
    font-family: 'Inter', sans-serif;
}
</style>
