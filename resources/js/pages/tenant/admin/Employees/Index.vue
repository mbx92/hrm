<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Archive, Eye, Plus, Search, UsersRound } from '@lucide/vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    employees: Array,
    departments: Array,
    filters: Object,
});

const page = usePage();
const { confirm } = useConfirmDelete();

const statusLabel = (status) => {
    const labels = { active: 'Aktif', inactive: 'Nonaktif', on_leave: 'Cuti', terminated: 'Berhenti' };
    return labels[status] || status;
};

const applyFilter = (key, value) => {
    const params = { ...props.filters, [key]: value };
    Object.keys(params).forEach((k) => {
        if (params[k] === '' || params[k] === 'all') delete params[k];
    });
    router.get('/app/admin/employees', params, { preserveState: true, preserveScroll: true, replace: true });
};

const handleArchive = async (employee) => {
    const ok = await confirm({
        title: 'Arsipkan karyawan',
        message: `Karyawan "${employee.full_name}" akan diarsipkan dan tidak muncul di direktori aktif.`,
        confirmLabel: 'Arsipkan',
    });
    if (!ok) return;
    router.post(`/app/admin/employees/${employee.id}/archive`, {}, { preserveScroll: true });
};

const handleUnarchive = async (employee) => {
    router.post(`/app/admin/employees/${employee.id}/unarchive`, {}, { preserveScroll: true });
};

const openEdit = (employee) => {
    router.visit(`/app/admin/employees/${employee.id}/edit`);
};
</script>

<template>
    <Head title="Karyawan" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Direktori Karyawan</h1>
            <p class="cal-page-copy">Kelola seluruh data karyawan perusahaan Anda.</p>
        </div>
        <div class="cal-page-actions">
            <Link href="/app/admin/employees/create" class="cal-btn-primary">
                <Plus class="h-4 w-4" /> Karyawan baru
            </Link>
        </div>
    </div>

    <div class="mb-6 flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-0 max-w-xs">
            <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 pointer-events-none" style="color: var(--app-muted)" />
            <input
                type="search"
                class="cal-search-input w-full !pl-9"
                placeholder="Cari nama atau kode..."
                :value="filters.search"
                @input="applyFilter('search', $event.target.value)"
            />
        </div>

        <select
            class="cal-form-input !h-9 !w-auto !py-0 text-sm"
            :value="filters.status"
            @change="applyFilter('status', $event.target.value)"
        >
            <option value="all">Semua status</option>
            <option value="active">Aktif</option>
            <option value="inactive">Nonaktif</option>
            <option value="on_leave">Cuti</option>
            <option value="terminated">Berhenti</option>
            <option value="archived">Arsip</option>
        </select>

        <select
            class="cal-form-input !h-9 !w-auto !py-0 text-sm"
            :value="filters.department"
            @change="applyFilter('department', $event.target.value)"
        >
            <option value="all">Semua departemen</option>
            <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
        </select>
    </div>

    <div v-if="employees.length" class="cal-item-list">
        <div v-for="employee in employees" :key="employee.id" class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <Link
                            :href="`/app/admin/employees/${employee.id}`"
                            class="cal-item-card-title hover:underline"
                        >
                            {{ employee.full_name }}
                        </Link>
                        <span class="cal-badge-subtle">{{ employee.employee_code }}</span>
                        <span
                            :class="['cal-badge', { 'cal-badge-warning': employee.employment_status !== 'active' || employee.is_archived }]"
                        >
                            {{ employee.is_archived ? 'Arsip' : statusLabel(employee.employment_status) }}
                        </span>
                    </div>
                    <div class="cal-item-card-meta">
                        <span v-if="employee.job_title">{{ employee.job_title }}</span>
                        <span v-if="employee.department_name">{{ employee.department_name }}</span>
                        <span v-if="employee.position_name">{{ employee.position_name }}</span>
                        <span v-if="employee.join_date">Masuk {{ employee.join_date }}</span>
                    </div>
                </div>
                <CalItemMenu
                    :show-edit="!employee.is_archived"
                    :show-delete="false"
                    @edit="openEdit(employee)"
                >
                    <template #extra="{ close }">
                        <Link
                            :href="`/app/admin/employees/${employee.id}`"
                            class="cal-item-menu-item"
                            @click="close"
                        >
                            <Eye class="h-4 w-4 shrink-0" />
                            <span>Detail</span>
                        </Link>
                        <button
                            v-if="!employee.is_archived"
                            type="button"
                            class="cal-item-menu-item"
                            @click="close(); handleArchive(employee)"
                        >
                            <Archive class="h-4 w-4 shrink-0" />
                            <span>Arsipkan</span>
                        </button>
                        <button
                            v-else
                            type="button"
                            class="cal-item-menu-item"
                            @click="close(); handleUnarchive(employee)"
                        >
                            <UsersRound class="h-4 w-4 shrink-0" />
                            <span>Aktifkan kembali</span>
                        </button>
                    </template>
                </CalItemMenu>
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <UsersRound class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada karyawan</p>
            <p class="cal-empty-copy">Tambahkan karyawan pertama untuk perusahaan Anda.</p>
        </div>
    </div>
</template>
