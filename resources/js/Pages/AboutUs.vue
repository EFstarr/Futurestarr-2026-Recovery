<template>
    <div class="bg-white text-gray-800 min-h-screen">
        <section
            class="relative h-[400px] bg-cover bg-center flex items-center justify-center"
            :style="{ backgroundImage: `url(${bannerImage})` }"
        >
            <div class="absolute inset-0 bg-black/50 z-0"></div>
            <div class="relative z-10 text-center px-4">
                <h1 class="text-5xl md:text-6xl font-black text-white tracking-tight mb-4">About FutureStarr</h1>
                <p class="text-xl text-gray-200 max-w-2xl mx-auto">Empowering talent, connecting creators, and building the future of entertainment.</p>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-16 items-center">
            
            <div class="rounded-2xl overflow-hidden shadow-2xl transform hover:scale-[1.02] transition-transform duration-500">
                <img :src="aboutImage" alt="Future Starr Artists" class="w-full h-full object-cover" />
            </div>

            <div class="space-y-8">
                <div>
                    <h2 class="text-4xl font-bold text-[#050223] mb-4">Do you want to be successful?</h2>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        It is not enough to want success; you must be passionate about it. You must be determined and ready to make
                        sacrifices to achieve what you want. Before we look at what successful celebrities have in common, let's take a
                        look at what is stopping you from achieving the type of success you want.
                    </p>
                </div>

                <p class="text-gray-600 leading-relaxed">
                    Most people just want to be famous; they don't care how they achieve it. They dabble in whatever they think could
                    bring them fame. If you want to be successful, concentrate on what you want to be known for.
                </p>

                <div class="space-y-6 pt-4">
                    <div class="border-l-4 border-red-500 pl-4">
                        <h3 class="text-[#ff503f] text-xl font-bold mb-2">Talent Driven Success</h3>
                        <p class="text-gray-600">
                            The Talent Alliance uses standardized tests to assess abilities and match people with appropriate employers.
                            It started as a job bank and evolved into a full talent assessment platform.
                        </p>
                    </div>

                    <div class="border-l-4 border-amber-400 pl-4">
                        <h3 class="text-[#ff503f] text-xl font-bold mb-2">Motivation & Compensation</h3>
                        <p class="text-gray-600">
                            Atlanta is competitive, but with talent and determination, you can succeed with Future Starr. Upload your best
                            work and monetize it directly. Our platform helps you earn by showcasing your photos, media, or services.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-4 pt-6">
                    <template v-if="isAuthenticated">
                        <a :href="route('buyer.dashboard')" class="px-8 py-3 bg-red-600 text-white font-bold rounded-full hover:bg-red-700 transition shadow-lg">
                            Buy Talent
                        </a>
                        <a :href="route('seller.dashboard')" class="px-8 py-3 bg-amber-400 text-black font-bold rounded-full hover:bg-amber-500 transition shadow-lg">
                            Sell Your Talent
                        </a>
                    </template>
                    <template v-else>
                        <a :href="route('register')" class="px-8 py-3 bg-red-600 text-white font-bold rounded-full hover:bg-red-700 transition shadow-lg">
                            Start Buying
                        </a>
                        <a :href="route('register')" class="px-8 py-3 bg-amber-400 text-black font-bold rounded-full hover:bg-amber-500 transition shadow-lg">
                            Start Selling
                        </a>
                    </template>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { usePage, Link } from '@inertiajs/vue3';
import route from 'ziggy-js';
import AppLayout from '@/Layouts/AppLayout.vue';

// Assets
import bannerImage from '@images/webp/welcome-banner.webp';
import aboutImage from '@images/webp/welcome.webp';

// Use the main layout (Header/Footer)
defineOptions({ layout: AppLayout });

// State
const page = usePage();
const isAuthenticated = computed(() => page.props.auth?.user);
</script>

<style scoped>
/* Optional: Add custom animations or overrides here */
</style>