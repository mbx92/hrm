<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import AuthLayout from '@/layouts/AuthLayout.vue';

defineOptions({ layout: AuthLayout });

const form = useForm({
    email: '',
});

const submit = () => form.post('/forgot-password');
</script>

<template>
    <Head title="Lupa Password" />

    <div class="space-y-6">
        <div>
            <p class="app-kicker">Password reset</p>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-neutral-950">Reset password</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Kami akan kirim tautan reset ke email Anda.</p>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
            <label class="form-control w-full">
                <span class="mb-2 text-sm font-medium text-neutral-950">Email</span>
                <input v-model="form.email" type="email" class="app-input" required />
                <span v-if="form.errors.email" class="mt-2 text-xs text-red-500">{{ form.errors.email }}</span>
            </label>

            <button class="app-black-button w-full" :disabled="form.processing">
                Kirim link reset
                <ArrowRight class="h-4 w-4" />
            </button>
        </form>

        <div class="border-t border-slate-200 pt-4">
            <Link href="/login" class="text-sm text-slate-500 transition hover:text-neutral-950">Kembali ke login</Link>
        </div>
    </div>
</template>
