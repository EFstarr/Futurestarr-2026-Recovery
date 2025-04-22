<template>
    <div class="fixed bottom-20 right-4 z-50 w-64 aspect-video bg-black rounded-lg overflow-hidden cursor-pointer" @click="goToBroadcast">
        <video ref="videoEl" autoplay playsinline class="w-full h-full object-cover" />
    </div>
</template>

<script setup>
import { usePeerSession } from '@/composables/usePeerSession'
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router' // Or useInertia.navigate()

const videoEl = ref(null)
const { remoteStream } = usePeerSession()

const router = useRouter()

function goToBroadcast() {
	router.push('/broadcast')
}

onMounted(() => {
	if (remoteStream.value && videoEl.value) {
		videoEl.value.srcObject = remoteStream.value
	}
})
</script>