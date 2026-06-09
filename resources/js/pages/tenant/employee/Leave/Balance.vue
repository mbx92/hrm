<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { Wallet, TrendingUp, TrendingDown, AlertCircle } from '@lucide/vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';

defineOptions({ layout: EmployeeLayout });

defineProps({
    balances: { type: Array, default: () => [] },
    currentYear: { type: Number, default: () => new Date().getFullYear() },
});

const page = usePage();
</script>

<template>
    <Head title="Saldo Cuti Saya" />

    <div
        v-if="page.props.flash.success"
        class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
    >
        {{ page.props.flash.success }}
    </div>
    <div
        v-if="page.props.flash.error"
        class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
    >
        {{ page.props.flash.error }}
    </div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Saldo Cuti {{ currentYear }}</h1>
            <p class="cal-page-copy">Informasi saldo cuti Anda tahun ini.</p>
        </div>
    </div>

    <div v-if="balances.length" class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <div
            v-for="balance in balances"
            :key="balance.id"
            class="rounded-xl border bg-white p-5"
            style="border-color: var(--app-hairline)"
        >
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-base font-semibold text-gray-900">{{ balance.leave_type_name }}</h3>
                <span
                    class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium"
                    :class="balance.is_paid ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'"
                >
                    {{ balance.is_paid ? 'Dibayar' : 'Tidak Dibayar' }}
                </span>
            </div>

            <div class="mb-4">
                <div class="text-3xl font-bold text-gray-900">{{ balance.current_balance }}</div>
                <p class="text-sm text-gray-500">dari {{ balance.default_quota }} hari</p>
            </div>

            <div class="w-full bg-gray-100 rounded-full h-2 mb-4">
                <div
                    class="h-2 rounded-full"
                    :class="balance.current_balance > 2 ? 'bg-emerald-500' : balance.current_balance > 0 ? 'bg-amber-500' : 'bg-red-500'"
                    :style="{ width: Math.min(100, (balance.current_balance / balance.default_quota) * 100) + '%' }"
                />
            </div>

            <div class="space-y-1.5 text-sm text-gray-500">
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <TrendingUp class="h-3.5 w-3.5 text-gray-400" />
                        Saldo Awal
                    </span>
                    <span class="font-medium text-gray-700">{{ balance.opening_balance }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <TrendingDown class="h-3.5 w-3.5 text-red-400" />
                        Terpakai
                    </span>
                    <span class="font-medium text-gray-700">{{ balance.used_balance }}</span>
                </div>
                <div v-if="balance.adjustment !== 0" class="flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <AlertCircle class="h-3.5 w-3.5 text-blue-400" />
                        Penyesuaian
                    </span>
                    <span :class="balance.adjustment > 0 ? 'text-emerald-600' : 'text-red-600'">
                        {{ balance.adjustment > 0 ? '+' : '' }}{{ balance.adjustment }}
                    </span>
                </div>
                <div v-if="balance.carried_forward > 0" class="flex items-center justify-between">
                    <span class="flex items-center gap-1.5">
                        <Wallet class="h-3.5 w-3.5 text-blue-400" />
                        Carry Forward
                    </span>
                    <span class="font-medium text-blue-600">+{{ balance.carried_forward }}</span>
                </div>
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <Wallet class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada saldo cuti</p>
            <p class="cal-empty-copy">Saldo cuti akan muncul setelah admin menetapkan tipe cuti.</p>
        </div>
    </div>
</template>
