<template>
    <div class="relative w-full">
        <!-- Live Stream Video -->
        <video
                v-if="isLiveStream"
                id="remote-video-stream-view"
                autoplay
                muted
                class="w-full rounded-lg object-cover"
                style="min-height: 180px;"
        ></video>

        <!-- Live Indicator -->
        <div
                v-if="isLiveStream"
                class="absolute top-3 left-3 bg-pink-600 text-white font-semibold text-xs rounded px-2 py-0.5"
        >
            Live
        </div>

        <!-- Image -->
        <img
                v-else-if="isImage"
                :src="src"
                alt="Talent media"
                class="w-full rounded-lg object-cover"
        />

        <!-- Audio Poster or MKV Poster Video -->
        <video
                v-else-if="isAudio || isMkv"
                :poster="poster"
                :src="src"
                controls
                muted
                autoplay
                loop
                class="w-full rounded-lg object-cover"
        ></video>

        <!-- Normal Video -->
        <video
                v-else-if="isVideo"
                :src="src"
                controls
                muted
                autoplay
                loop
                class="w-full rounded-lg object-cover"
        ></video>

        <!-- Unknown fallback -->
        <div v-else class="w-full h-40 bg-gray-100 flex items-center justify-center text-gray-400">
            Unsupported Media
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
	media: {
		type: Object,
		required: true
	},
	userId: {
		type: [String, Number],
		default: null
	},
	livestreamData: {
		type: Object,
		default: null
	}
})

const src = computed(() => {
	return `/${props.media?.image_path?.replace(/^\/+/, '')}`
})

const ext = computed(() => {
	return props.media?.image_path?.split('.').pop()?.toLowerCase()
})

const isImage = computed(() =>
	['jpg', 'jpeg', 'png', 'gif', 'bmp', 'svg'].includes(ext.value)
)

const isAudio = computed(() =>
	['mp3', 'mpeg'].includes(ext.value)
)

const isVideo = computed(() =>
	['mp4', 'ogv', 'webm'].includes(ext.value)
)

const isMkv = computed(() =>
	ext.value === 'mkv'
)

const isLiveStream = computed(() =>
	props.livestreamData?.status === 1 && !!props.userId
)

const poster = computed(() => {
	if (isAudio.value) {
		return '/assets/images/talent-mall/audio-bg.png'
	}
	if (isMkv.value) {
		return '/assets/images/audio-banner.jpg'
	}
	return undefined
})
</script>
