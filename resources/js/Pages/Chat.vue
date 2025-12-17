<template>
    <AppLayout :user="user">
        <div class="max-w-4xl mx-auto h-[calc(100vh-80px)] flex flex-col">
            <ChatMessages :messages="messages" ref="messagesRef" />
            <ChatInput @send="sendMessage" :loading="loading" />
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted, nextTick } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import ChatMessages from '@/Components/ChatMessages.vue';
import ChatInput from '@/Components/ChatInput.vue';
import axios from 'axios';

const props = defineProps({
    auth: {
        type: Object,
        default: () => ({}),
    },
});

const user = computed(() => props.auth?.user);

const messages = ref([]);
const loading = ref(false);
const messagesRef = ref(null);

onMounted(async () => {
    // Load chat history
    await loadHistory();
});

const loadHistory = async () => {
    try {
        const response = await axios.get('/api/chat/history', {
            withCredentials: true,
        });
        messages.value = response.data.messages || [];
        await nextTick();
        scrollToBottom();
    } catch (error) {
        console.error('Error loading history:', error);
        if (error.response?.status === 401) {
            router.visit('/login');
        }
    }
};

const sendMessage = async (messageText) => {
    if (!messageText.trim() || loading.value) return;

    // Add user message immediately
    const userMessage = {
        id: Date.now(),
        role: 'user',
        content: messageText,
        created_at: new Date().toISOString(),
    };
    messages.value.push(userMessage);
    loading.value = true;
    
    await nextTick();
    scrollToBottom();

    try {
        const response = await axios.post('/api/chat', {
            message: messageText,
        }, {
            withCredentials: true,
        });

        // Add assistant response
        const assistantMessage = {
            id: Date.now() + 1,
            role: 'assistant',
            content: response.data.response,
            created_at: new Date().toISOString(),
        };
        messages.value.push(assistantMessage);
        
        await nextTick();
        scrollToBottom();
    } catch (error) {
        console.error('Error sending message:', error);
        // Remove user message on error
        messages.value.pop();
        
        const errorMessage = error.response?.data?.error || error.response?.data?.message || 'Error sending message. Please try again.';
        alert(errorMessage);
        
        if (error.response?.status === 401) {
            router.visit('/login');
        }
    } finally {
        loading.value = false;
    }
};

const scrollToBottom = () => {
    if (messagesRef.value) {
        messagesRef.value.scrollToBottom();
    }
};
</script>
