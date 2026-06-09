<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { Building2, Plus, ReceiptText, Users2 } from '@lucide/vue';
import { useCalDashboard } from '@/composables/useCalDashboard.js';
import PlatformLayout from '@/layouts/PlatformLayout.vue';

defineOptions({ layout: PlatformLayout });

defineProps({
    stats: Object,
});

const { openCreateTenant } = useCalDashboard();

const statCards = [
    { key: 'tenants', label: 'Total perusahaan', icon: Building2 },
    { key: 'activeTenants', label: 'Perusahaan aktif', icon: Users2 },
    { key: 'pendingInvoices', label: 'Tagihan pending', icon: ReceiptText },
];
</script>

<template>
    <Head title="Ringkasan" />

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Ringkasan</h1>
            <p class="cal-page-copy">Pantau semua perusahaan, aktivasi, dan tagihan dari satu tempat.</p>
        </div>
        <div class="cal-page-actions">
            <input type="search" class="cal-search-input" placeholder="Cari" />
            <button type="button" class="cal-btn-primary" @click="openCreateTenant">
                <Plus class="h-4 w-4" />
                Baru
            </button>
        </div>
    </div>

    <div class="cal-stat-grid">
        <div v-for="card in statCards" :key="card.key" class="cal-stat-card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="cal-stat-label">{{ card.label }}</p>
                    <p class="cal-stat-value">{{ stats[card.key] }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-neutral-950">
                    <component :is="card.icon" class="h-4 w-4" />
                </span>
            </div>
        </div>
    </div>

    <div class="cal-item-list">
        <div class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <span class="cal-item-card-title">Perusahaan menunggu aktivasi</span>
                    </div>
                    <p class="cal-item-card-schedule">{{ stats.pendingTenants }} perusahaan perlu ditinjau</p>
                </div>
                <Link href="/platform/tenants" class="cal-btn-primary shrink-0 px-3">Lihat</Link>
            </div>
        </div>

        <div class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <span class="cal-item-card-title">Tagihan pending</span>
                    </div>
                    <p class="cal-item-card-schedule">{{ stats.pendingInvoices }} tagihan menunggu pembayaran</p>
                </div>
                <button
                    type="button"
                    class="cal-toggle cal-toggle-active shrink-0"
                    aria-label="Status"
                >
                    <span class="cal-toggle-knob" />
                </button>
            </div>
        </div>
    </div>
</template>
