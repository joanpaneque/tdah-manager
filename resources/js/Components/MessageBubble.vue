<template>
    <div
        :class="[
            'flex',
            message.role === 'user' ? 'justify-end' : 'justify-start',
        ]"
    >
        <div
            :class="[
                'max-w-xs lg:max-w-md px-4 py-2 rounded-lg',
                message.role === 'user'
                    ? 'bg-indigo-600 text-white'
                    : 'bg-white text-gray-900 border border-gray-200',
            ]"
        >
            <p class="text-sm whitespace-pre-wrap">{{ message.content }}</p>
            <p
                :class="[
                    'text-xs mt-1',
                    message.role === 'user' ? 'text-indigo-200' : 'text-gray-500',
                ]"
            >
                {{ formatTime(message.created_at) }}
            </p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    message: {
        type: Object,
        required: true,
    },
});

const formatTime = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
