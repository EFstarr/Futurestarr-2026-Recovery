<template>
  <div v-if="showAd" class="ads-container">
    <ins class="adsbygoogle"
         :style="style"
         :data-ad-client="client"
         :data-ad-slot="slot"
         :data-ad-format="format"
         :data-full-width-responsive="responsive"></ins>
  </div>
</template>

<script>
export default {
  props: {
    client: { type: String, default: 'ca-pub-5874817565023470' },
    slot: { type: String, required: true },
    format: { type: String, default: 'auto' },
    responsive: { type: String, default: 'true' },
    style: { type: String, default: 'display:block; text-align:center;' }
  },
  data() {
    return { showAd: false };
  },
  mounted() {
    this.showAd = true;
    try {
      (window.adsbygoogle = window.adsbygoogle || []).push({});
    } catch (e) {
      console.error('AdSense error:', e);
    }
  }
};
</script>

<style scoped>
.ads-container {
  margin: 20px 0;
}
</style>