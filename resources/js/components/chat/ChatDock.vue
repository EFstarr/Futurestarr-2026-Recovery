<template>
    <div class="fixed bottom-4 right-4 z-50 w-80 bg-white rounded-lg shadow-lg">
        <header class="p-2 font-semibold border-b">Conversation</header>
        <div class="p-2 overflow-y-auto max-h-64">
            <div v-for="msg in messages" :key="msg.id" class="mb-1 text-sm">
                <span class="font-bold">{{ msg.sender }}:</span> {{ msg.text }}
            </div>
        </div>
        <footer class="p-2 border-t">
            <input v-model="draft" @keydown.enter="send" class="w-full px-2 py-1 border rounded" />
        </footer>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { usePeerSession } from '@/composables/usePeerSession'

const { sendMessage } = usePeerSession()

const draft = ref('')
const messages = ref([])

function send() {
	if (!draft.value) return
	sendMessage(/* peerId */, draft.value)
	messages.value.push({ sender: 'Me', text: draft.value })
	draft.value = ''
}
</script>