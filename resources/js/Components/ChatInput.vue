<template>
    <div class="border-t bg-white p-4">
        <form @submit.prevent="handleSubmit" class="flex gap-2">
            <input
                v-model="message"
                type="text"
                :disabled="loading"
                placeholder="Type your message..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:opacity-50"
            />
            <button
                type="submit"
                :disabled="loading || !message.trim()"
                class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                <span v-if="loading">Sending...</span>
                <span v-else>Send</span>
            </button>
        </form>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    loading: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['send']);

const message = ref('');

const handleSubmit = () => {
    if (message.value.trim() && !props.loading) {
        emit('send', message.value.trim());
        message.value = '';
    }
};
</script>
