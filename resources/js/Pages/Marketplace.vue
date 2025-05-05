<template>
    <section class="bg-gradient-to-b from-gray-50 via-white to-gray-100 text-black py-20">
      <div class="container mx-auto px-4">
        <h2 class="text-center text-3xl md:text-4xl font-bold mb-4 animate__animated animate__fadeInDown">Explore</h2>
        <p class="text-center text-gray-600 mb-12 max-w-3xl mx-auto animate__animated animate__fadeInUp">
          Explore, acquire, and engage your clients or mentor's dreams and targeted audiences with our customized online campaigns. Grow your career with Future Starr’s marketplace.
        </p>
  
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
          <MarketplaceCard :url="route('search.index', { slug: 'comedy' })" :video="Comedy" title="Comedy" desc="Standup comedians can boost visibility and book more shows online." />
          <MarketplaceCard :url="route('search.index', { slug: 'food' })" :video="Food" title="Food" desc="Chefs and creators turn recipes into a revenue stream." />
          <MarketplaceCard :url="route('search.index', { slug: 'photography' })" :video="Photography" title="Photography" desc="Display portfolios and connect with brands or clients." />
          <MarketplaceCard :url="route('search.index', { slug: 'cosmetics' })" :video="Cosmetics" title="Cosmetics" desc="Monetize makeup tutorials and launch your beauty line." />
          <MarketplaceCard :url="route('search.index', { slug: 'mathematics' })" :video="Math" title="Mathematics" desc="Tutors can share premium content and get booked for sessions." />
          <MarketplaceCard :url="route('search.index', { slug: 'science' })" :video="Science" title="Science" desc="Creators explain, demo, and monetize educational content." />
          <MarketplaceCard :url="route('search.index', { slug: 'fashion-designer' })" :video="Fashion" title="Fashion Designer" desc="Present collections, style guides, and accept commissions." />
          <MarketplaceCard :url="route('search.index', { slug: 'music' })" :video="Music" title="Music" desc="Sell your beats, write hooks, or collaborate globally." />
        </div>
      </div>
    </section>
  </template>
  
  <script setup>
  import route from 'ziggy-js';
  import Comedy from '@/assets/videos/talentmallpage-categ-Comedy.mp4';
  import Food from '@/assets/videos/talentmallpage-categ-Food.mp4';
  import Photography from '@/assets/videos/talentmallpage-categ-Photography.mp4';
  import Cosmetics from '@/assets/videos/talentmallpage-categ-Cosmetics.mp4';
  import Math from '@/assets/videos/talentmallpage-categ-Math.mp4';
  import Science from '@/assets/videos/talentmallpage-categ-Science.mp4';
  import Fashion from '@/assets/videos/talentmallpage-categ-Fashion.mp4';
  import Music from '@/assets/videos/talentmallpage-categ-Music.mp4';
  import MarketplaceCard from '@/components/pages/home/MarketplaceCard.vue';
  </script>
  
  <style scoped>
  @import 'animate.css';
  </style>