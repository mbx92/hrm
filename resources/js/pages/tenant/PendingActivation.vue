<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, BadgeAlert, CircleDollarSign, ShieldCheck } from '@lucide/vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });
</script>

<template>
    <Head title="Menunggu Aktivasi" />

    <div class="space-y-6">
        <div class="app-panel p-6 sm:p-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div class="max-w-2xl">
                    <p class="app-kicker">
                        <BadgeAlert class="h-3.5 w-3.5" />
                        Pending activation
                    </p>
                    <h1 class="mt-5 text-3xl font-semibold tracking-tight text-neutral-950 sm:text-4xl">
                        Tenant Anda sedang menunggu aktivasi.
                    </h1>
                    <p class="mt-4 text-sm leading-7 text-slate-500 sm:text-base">
                        Platform admin akan mengaktifkan tenant setelah verifikasi invoice manual selesai.
                        Anda tetap bisa memantau billing dan data tenant dasar selama proses berjalan.
                    </p>
                </div>

                <Link href="/app/admin/billing" class="app-black-button">
                    Lihat billing
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <div class="app-panel p-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-950">
                    <CircleDollarSign class="h-5 w-5" />
                </span>
                <h2 class="mt-4 text-lg font-semibold tracking-tight text-neutral-950">Checklist billing</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Pastikan referensi pembayaran dan bukti bayar sudah dikirim agar aktivasi tidak tertunda.
                </p>
            </div>

            <div class="app-panel p-5">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-950">
                    <ShieldCheck class="h-5 w-5" />
                </span>
                <h2 class="mt-4 text-lg font-semibold tracking-tight text-neutral-950">Akses tetap aman</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Area tenant tetap terbatas pada workspace Anda sambil menunggu status berubah menjadi aktif.
                </p>
            </div>
        </div>
    </div>
</template>
