<script setup>
import { Head, router } from '@inertiajs/vue3';
import { MailCheck } from '@lucide/vue';
import AuthLayout from '@/layouts/AuthLayout.vue';

defineOptions({ layout: AuthLayout });

const resend = () => router.post('/email/verification-notification');
</script>

<template>
    <Head title="Verifikasi Email" />

    <div class="space-y-6">
        <div>
            <p class="app-kicker">Email verification</p>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight text-neutral-950">Verifikasi email</h1>
            <p class="mt-2 text-sm leading-6 text-slate-500">
                Sebelum lanjut, cek inbox Anda dan klik link verifikasi yang kami kirim.
            </p>
        </div>

        <button class="app-black-button w-full" @click="resend">
            <MailCheck class="h-4 w-4" />
            Kirim ulang email verifikasi
        </button>
    </div>
</template>
