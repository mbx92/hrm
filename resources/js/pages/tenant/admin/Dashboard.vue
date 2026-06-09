<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { ExternalLink, Link2, Plus, UsersRound } from '@lucide/vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({
    stats: Object,
    employees: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();

const statusLabel = (status) => {
    const labels = {
        active: 'Aktif',
        inactive: 'Nonaktif',
        on_leave: 'Cuti',
        terminated: 'Berhenti',
    };

    return labels[status] || status;
};
</script>

<template>
    <Head title="Karyawan" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ page.props.flash.success }}
    </div>

    <div class="cal-stat-grid">
        <div class="cal-stat-card">
            <p class="cal-stat-label">Total karyawan</p>
            <p class="cal-stat-value">{{ stats.employees }}</p>
        </div>
        <div class="cal-stat-card">
            <p class="cal-stat-label">Status perusahaan</p>
            <p class="cal-stat-value capitalize">{{ stats.tenantStatus === 'active' ? 'Aktif' : 'Menunggu' }}</p>
        </div>
        <div class="cal-stat-card">
            <p class="cal-stat-label">Tagihan pending</p>
            <p class="cal-stat-value">{{ stats.pendingInvoices }}</p>
        </div>
    </div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Karyawan</h1>
            <p class="cal-page-copy">Kelola data karyawan perusahaan Anda dari satu tempat.</p>
        </div>
        <div class="cal-page-actions">
            <input type="search" class="cal-search-input" placeholder="Cari" />
            <button type="button" class="cal-btn-primary" disabled>
                <Plus class="h-4 w-4" />
                Baru
            </button>
        </div>
    </div>

    <div v-if="employees.length" class="cal-item-list">
        <div v-for="employee in employees" :key="employee.id" class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <span class="cal-item-card-title">{{ employee.full_name }}</span>
                        <span class="cal-badge-subtle">/{{ employee.employee_code }}</span>
                        <span
                            v-if="employee.employment_status !== 'active'"
                            class="cal-badge cal-badge-warning"
                        >
                            {{ statusLabel(employee.employment_status) }}
                        </span>
                    </div>
                    <div v-if="employee.job_title" class="cal-item-card-meta">
                        <UsersRound class="h-3.5 w-3.5 shrink-0" />
                        <span>{{ employee.job_title }}</span>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        class="cal-toggle"
                        :class="{ 'cal-toggle-active': employee.employment_status === 'active' }"
                        aria-label="Status karyawan"
                    >
                        <span class="cal-toggle-knob" />
                    </button>
                    <CalItemMenu :show-edit="false" :show-delete="false">
                        <template #extra>
                            <button type="button" class="cal-item-menu-item" aria-label="Buka">
                                <ExternalLink class="h-4 w-4 shrink-0" />
                                <span>Buka</span>
                            </button>
                            <button type="button" class="cal-item-menu-item" aria-label="Salin tautan">
                                <Link2 class="h-4 w-4 shrink-0" />
                                <span>Salin tautan</span>
                            </button>
                        </template>
                    </CalItemMenu>
                </div>
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <p class="cal-empty-title">Belum ada karyawan</p>
            <p class="cal-empty-copy">Tambahkan karyawan pertama untuk mulai mengelola tim Anda.</p>
            <button type="button" class="cal-btn-primary mt-4" disabled>
                <Plus class="h-4 w-4" />
                Tambah karyawan
            </button>
        </div>
    </div>
</template>
