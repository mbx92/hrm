<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import AuthLayout from '@/layouts/AuthLayout.vue';

defineOptions({ layout: AuthLayout });

const props = defineProps({
    email: String,
    token: String,
});

const form = useForm({
    token: props.token,
    email: props.email || '',
    password: '',
    password_confirmation: '',
});

const submit = () => form.post('/reset-password');
</script>

<template>
    <Head title="Atur Ulang Password" />

    <div class="space-y-6">
        <div>
            <p class="app-kicker">New password</p>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-neutral-950">Atur ulang password</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Masukkan password baru untuk akun Anda.</p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
            <label class="form-control w-full">
                <span class="mb-2 text-sm font-medium text-neutral-950">Email</span>
                <input v-model="form.email" type="email" class="app-input" required />
            </label>

            <label class="form-control w-full">
                <span class="mb-2 text-sm font-medium text-neutral-950">Password Baru</span>
                <input v-model="form.password" type="password" class="app-input" required />
                <span v-if="form.errors.password" class="mt-2 text-xs text-red-500">{{ form.errors.password }}</span>
            </label>

            <label class="form-control w-full">
                <span class="mb-2 text-sm font-medium text-neutral-950">Konfirmasi Password</span>
                <input v-model="form.password_confirmation" type="password" class="app-input" required />
            </label>

            <button class="app-black-button w-full" :disabled="form.processing">
                Simpan password
                <ArrowRight class="h-4 w-4" />
            </button>
        </form>
    </div>
</template>
