<template>
  <!-- Wrapper div forces minimum width -->
  <div
    ref="adContainer"
    class="adsense-wrapper"
    style="min-width: 300px; width: 100%; display: block; overflow: hidden;">
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, nextTick } from 'vue'

const props = defineProps({
  slot: {
    type: String,
    required: true
  },
  lazy: {
    type: Boolean,
    default: true // Lazy load by default
  }
})

const adContainer = ref(null)
let observer = null

onMounted(() => {
  if (props.lazy) {
    nextTick(() => {
      observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            loadAd()
            observer.unobserve(adContainer.value)
          }
        })
      }, { rootMargin: '50px' })

      if (adContainer.value) {
        observer.observe(adContainer.value)
      }
    })
  } else {
    loadAd()
  }
})

onBeforeUnmount(() => {
  if (observer && adContainer.value) {
    observer.unobserve(adContainer.value)
  }
})

function loadAd() {
  if (!adContainer.value) return

  // Remove any previous ads
  adContainer.value.innerHTML = ''

  const ins = document.createElement('ins')
  ins.className = 'adsbygoogle'
  ins.style.display = 'block'
  ins.setAttribute('data-ad-client', 'ca-pub-5874817565023470')
  ins.setAttribute('data-ad-slot', props.slot)
  ins.setAttribute('data-ad-format', 'auto')
  ins.setAttribute('data-full-width-responsive', 'true')

  adContainer.value.appendChild(ins)

  // Only add script once per page
  if (!window.adsbygoogle) {
    const script = document.createElement('script')
    script.async = true
    script.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js'
    document.head.appendChild(script)
  }

  try {
    (window.adsbygoogle = window.adsbygoogle || []).push({})
  } catch (e) {
    console.error('AdSense load error:', e)
  }
}
</script>




=======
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
