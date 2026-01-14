<script setup>
import { useForm } from '@inertiajs/vue3';
import { reactive } from 'vue';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const errors = reactive({});

const submit = () => {
    form.post('/admin/login', {
        onError: (errs) => {
            Object.assign(errors, errs);
        },
        onSuccess: () => {
            window.location.href = '/admin';
        },
    });
};
</script>

<template>
    <div class="min-h-screen flex items-center justify-center bg-gray-100" data-aos="fade-up">
        <div class="w-full max-w-md p-8 bg-white shadow-md rounded-lg">
            <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
            <form @submit.prevent="submit" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input v-model="form.email" type="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500" required autofocus>
                    <span v-if="errors.email" class="text-red-500 text-sm">{{ errors.email }}</span>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input v-model="form.password" type="password" id="password" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500" required>
                    <span v-if="errors.password" class="text-red-500 text-sm">{{ errors.password }}</span>
                </div>
                <div class="flex items-center">
                    <input v-model="form.remember" type="checkbox" id="remember" class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                    <label for="remember" class="ml-2 block text-sm text-gray-900">Remember me</label>
                </div>
                <button type="submit" class="w-full bg-primary-600 text-white py-2 rounded-md hover:bg-primary-700" :disabled="form.processing">
                    Login
                </button>
            </form>
        </div>
    </div>
</template>
