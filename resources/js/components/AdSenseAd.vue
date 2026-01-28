<template>
  <!--
    This wrapper div acts as a container for the ad.
    It has a minimum width to prevent layout collapse before the ad loads.
    The ref="adContainer" allows us to reference this element in the script.
  -->
  <div
    ref="adContainer"
    class="adsense-wrapper"
  ></div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, nextTick } from 'vue';

// --- Component Properties (Props) ---
const props = defineProps({
  /**
   * The unique ID for the AdSense ad slot.
   * e.g., '1234567890'
   */
  adSlot: {
    type: String,
    required: true
  },
  /**
   * The publisher ID for your AdSense account.
   * e.g., 'ca-pub-1234567890123456'
   */
  adClient: {
    type: String,
    required: true,
  },
  /**
   * If true, the ad will only load when it becomes visible in the viewport.
   * This is highly recommended for performance.
   */
  isLazy: {
    type: Boolean,
    default: true
  }
});

// --- Template Refs & State ---
const adContainer = ref(null);
let observer = null;

// --- Lifecycle Hooks ---

/**
 * When the component is mounted, decide whether to load the ad
 * immediately or set up the Intersection Observer for lazy loading.
 */
onMounted(() => {
  if (props.isLazy) {
    // Use nextTick to ensure the DOM element is available
    nextTick(setupIntersectionObserver);
  } else {
    loadAd();
  }
});

/**
 * Before the component is unmounted, disconnect the Intersection Observer
 * to prevent memory leaks.
 */
onBeforeUnmount(() => {
  if (observer && adContainer.value) {
    observer.unobserve(adContainer.value);
  }
});

// --- Methods ---

/**
 * Sets up an Intersection Observer to watch the ad container.
 * When the container enters the viewport, it triggers the ad load.
 */
function setupIntersectionObserver() {
  observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        loadAd();
        // Stop observing once the ad is loaded.
        if (adContainer.value) {
            observer.unobserve(adContainer.value);
        }
      }
    });
  }, { rootMargin: '50px' }); // Load when the ad is 50px away from the viewport

  if (adContainer.value) {
    observer.observe(adContainer.value);
  }
}

/**
 * Dynamically creates and injects the AdSense <ins> and <script> tags
 * into the DOM to load and display the ad.
 */
function loadAd() {
  if (!adContainer.value) {
    console.error("AdSense: Ad container not found.");
    return;
  }

  // Clear any previous content
  adContainer.value.innerHTML = '';

  // Create the <ins> element for the ad
  const ins = document.createElement('ins');
  ins.className = 'adsbygoogle';
  ins.style.display = 'block';
  ins.setAttribute('data-ad-client', props.adClient);
  ins.setAttribute('data-ad-slot', props.adSlot);
  ins.setAttribute('data-ad-format', 'auto');
  ins.setAttribute('data-full-width-responsive', 'true');

  adContainer.value.appendChild(ins);

  // Load the AdSense script if it's not already on the page
  if (!window.adsbygoogle) {
    const script = document.createElement('script');
    script.async = true;
    script.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js';
    script.onerror = () => console.error("AdSense: Failed to load the adsbygoogle.js script.");
    document.head.appendChild(script);
  }

  // Push the ad request to AdSense
  try {
    (window.adsbygoogle = window.adsbygoogle || []).push({});
  } catch (e) {
    console.error('AdSense: Could not push ad request.', e);
  }
}
</script>

<style scoped>
.adsense-wrapper {
  display: block;
  overflow: hidden;
  min-width: 300px;
  width: 100%;
  text-align: center;
}
</style>
