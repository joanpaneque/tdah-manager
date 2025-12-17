<template>
    <div
        ref="messagesContainer"
        class="flex-1 overflow-y-auto p-4 space-y-4"
    >
        <MessageBubble
            v-for="message in messages"
            :key="message.id"
            :message="message"
        />
        <div v-if="messages.length === 0" class="text-center text-gray-500 mt-8">
            Start a conversation with your AI
        </div>
    </div>
</template>

<script setup>
import { ref, watch, nextTick } from 'vue';
import MessageBubble from './MessageBubble.vue';

const props = defineProps({
    messages: {
        type: Array,
        required: true,
    },
});

const messagesContainer = ref(null);

const scrollToBottom = () => {
    if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
    }
};

watch(() => props.messages.length, async () => {
    await nextTick();
    scrollToBottom();
});

defineExpose({
    scrollToBottom,
});
</script>
