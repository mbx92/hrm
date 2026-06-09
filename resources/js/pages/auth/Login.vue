<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import AuthLayout from '@/layouts/AuthLayout.vue';

defineOptions({ layout: AuthLayout });

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => form.post('/login');

const isDev = import.meta.env.DEV;

const fillAdmin = () => {
    form.email = 'admin@hr.localhost';
    form.password = 'password';
};

const fillTenant = () => {
    form.email = 'owner@contoh.localhost';
    form.password = 'password';
};
</script>

<template>
    <Head title="Masuk" />

    <div class="space-y-5">
        <div>
            <p class="app-kicker">Masuk</p>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-neutral-950">Selamat datang kembali</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">Masuk dengan akun yang sudah terdaftar untuk melanjutkan.</p>
        </div>

        <div v-if="isDev" class="flex gap-2">
            <button type="button" class="app-ghost-button flex-1 text-xs" @click="fillAdmin">
                Isi admin
            </button>
            <button type="button" class="app-ghost-button flex-1 text-xs" @click="fillTenant">
                Isi tenant
            </button>
        </div>

        <form class="space-y-4" @submit.prevent="submit">
            <label class="form-control w-full">
                <span class="mb-2 text-sm font-medium text-neutral-950">Email</span>
                <input v-model="form.email" type="email" class="app-input" required />
                <span v-if="form.errors.email" class="mt-2 text-xs text-red-500">{{ form.errors.email }}</span>
            </label>

            <label class="form-control w-full">
                <span class="mb-2 text-sm font-medium text-neutral-950">Kata sandi</span>
                <input v-model="form.password" type="password" class="app-input" required />
                <span v-if="form.errors.password" class="mt-2 text-xs text-red-500">{{ form.errors.password }}</span>
            </label>

            <div class="flex items-center justify-between pt-1 pb-2">
                <label class="flex cursor-pointer items-center gap-2.5">
                    <input v-model="form.remember" type="checkbox" class="checkbox-custom" />
                    <span class="text-sm text-slate-600">Ingat saya</span>
                </label>
                <Link href="/forgot-password" class="text-sm text-slate-500 transition hover:text-neutral-950">Lupa kata sandi?</Link>
            </div>

            <button class="app-black-button w-full" :disabled="form.processing">
                Masuk
                <ArrowRight class="h-4 w-4" />
            </button>
        </form>

        <div class="border-t border-slate-200 pt-4">
            <p class="text-center text-sm text-slate-500">
                Belum punya akun?
                <Link href="/signup" class="font-medium text-neutral-950 transition hover:underline">Daftar di sini</Link>
            </p>
        </div>
    </div>
</template>
