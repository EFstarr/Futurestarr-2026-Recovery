<template>
    <div class="adsense-ad" v-if="showAd">
      <ins class="adsbygoogle"
           style="display:block"
           data-ad-client="ca-pub-5874817565023470"
           data-ad-slot="1805327372"
           data-ad-format="auto"></ins>
    </div>
  </template>
  
  <script setup>
  import { onMounted } from 'vue';
  
  const showAd = true; 
  
  onMounted(() => {
    if (window.adsbygoogle) {
      window.adsbygoogle.push({});
    }
  });
  </script>