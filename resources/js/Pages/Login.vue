<template>
    <AuthLayout title="Sign in to your account">
        <form @submit.prevent="submit" class="mt-8 space-y-6">
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input
                        id="email"
                        v-model="form.email"
                        type="email"
                        autocomplete="email"
                        required
                        class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                        placeholder="Email address"
                    />
                    <div v-if="errors.email" class="mt-1 text-sm text-red-600">
                        {{ errors.email }}
                    </div>
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input
                        id="password"
                        v-model="form.password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                        placeholder="Password"
                    />
                    <div v-if="errors.password" class="mt-1 text-sm text-red-600">
                        {{ errors.password }}
                    </div>
                </div>
            </div>

            <div v-if="errors.message" class="text-sm text-red-600">
                {{ errors.message }}
            </div>

            <div>
                <button
                    type="submit"
                    :disabled="processing"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                    <span v-if="processing">Signing in...</span>
                    <span v-else>Sign in</span>
                </button>
            </div>

            <div class="text-center">
                <Link href="/register" class="text-sm text-indigo-600 hover:text-indigo-500">
                    Don't have an account? Sign up
                </Link>
            </div>
        </form>
    </AuthLayout>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import AuthLayout from '@/Layouts/AuthLayout.vue';

const props = defineProps({
    errors: {
        type: Object,
        default: () => ({}),
    },
});

const form = reactive({
    email: '',
    password: '',
});

const processing = ref(false);

const submit = () => {
    processing.value = true;
    
    router.post('/login', form, {
        preserveScroll: true,
        onSuccess: () => {
            processing.value = false;
        },
        onError: (errors) => {
            processing.value = false;
            console.error('Login errors:', errors);
        },
        onFinish: () => {
            processing.value = false;
        },
    });
};
</script>
