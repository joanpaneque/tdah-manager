<script setup>
import { onMounted } from 'vue';
import { router } from '@inertiajs/vue3';

onMounted(() => {
    // Redirect to login if not authenticated
    router.visit('/login');
});
</script>

<template>
    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <p class="text-gray-600">Redirecting...</p>
        </div>
    </div>
</template>
