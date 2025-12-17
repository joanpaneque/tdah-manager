<template>
    <div class="min-h-screen bg-gray-50">
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-900">AI</h1>
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-700">{{ user?.name }}</span>
                    <button
                        @click="logout"
                        class="text-sm text-gray-600 hover:text-gray-900"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </header>
        <main>
            <slot />
        </main>
    </div>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import axios from 'axios';

defineProps({
    user: {
        type: Object,
        default: null,
    },
});

const logout = () => {
    router.post('/logout');
};
</script>
