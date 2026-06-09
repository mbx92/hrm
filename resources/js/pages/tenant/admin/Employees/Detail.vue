<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Archive, ArrowLeft, Building2, CalendarDays, ChevronRight, Clock3, Mail, MapPin, Phone, UsersRound } from '@lucide/vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({ employee: Object });

const page = usePage();
const { confirm } = useConfirmDelete();

const statusLabel = (s) => ({ active: 'Aktif', inactive: 'Nonaktif', on_leave: 'Cuti', terminated: 'Berhenti' }[s] || s);
const typeLabel = (t) => ({ permanent: 'Tetap', contract: 'Kontrak', intern: 'Magang', freelance: 'Freelance' }[t] || t);

const handleArchive = async () => {
    const ok = await confirm({
        title: 'Arsipkan karyawan',
        message: `Karyawan "${props.employee.full_name}" akan diarsipkan dan tidak muncul di direktori aktif.`,
        confirmLabel: 'Arsipkan',
    });
    if (!ok) return;
    router.post(`/app/admin/employees/${props.employee.id}/archive`, {}, { preserveScroll: true });
};

const handleUnarchive = () => {
    router.post(`/app/admin/employees/${props.employee.id}/unarchive`, {}, { preserveScroll: true });
};
</script>

<template>
    <Head :title="employee.full_name" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>

    <div class="flex items-center gap-3 mb-6">
        <Link href="/app/admin/employees" class="cal-icon-btn" aria-label="Kembali">
            <ArrowLeft class="h-4 w-4" />
        </Link>
        <div>
            <h1 class="cal-page-title">{{ employee.full_name }}</h1>
            <p class="cal-page-copy">{{ employee.employee_code }}</p>
        </div>
        <span v-if="employee.is_archived" class="ml-auto cal-badge cal-badge-warning">Arsip</span>
        <span v-else :class="['ml-auto cal-badge', { 'cal-badge-warning': employee.employment_status !== 'active' }]">
            {{ statusLabel(employee.employment_status) }}
        </span>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="cal-item-card">
                <div class="border-b px-5 py-4" style="border-color: var(--app-hairline)">
                    <h2 class="text-sm font-semibold" style="color: var(--app-ink)">Informasi pekerjaan</h2>
                </div>
                <div class="px-5 py-4 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Jabatan</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">{{ employee.job_title || '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Tipe kerja</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">{{ typeLabel(employee.employment_type) }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Tanggal masuk</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">
                                <CalendarDays class="inline h-3.5 w-3.5 mr-1" />
                                {{ employee.join_date || '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Kontrak berakhir</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">
                                <Clock3 class="inline h-3.5 w-3.5 mr-1" />
                                {{ employee.contract_end_date || '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Departemen</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">
                                <Building2 class="inline h-3.5 w-3.5 mr-1" />
                                {{ employee.department_name || '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Jabatan</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">{{ employee.position_name || '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Cabang</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">
                                <MapPin class="inline h-3.5 w-3.5 mr-1" />
                                {{ employee.branch_name || '-' }}
                            </p>
                        </div>
                        <div>
                            <span class="text-xs font-medium" style="color: var(--app-muted)">Manajer</span>
                            <p class="text-sm mt-0.5" style="color: var(--app-ink)">
                                {{ employee.manager_name || '-' }}
                                <Link v-if="employee.manager_id" :href="`/app/admin/employees/${employee.manager_id}`" class="ml-1 text-xs underline" style="color: var(--app-muted)">
                                    lihat
                                </Link>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="employee.subordinates.length" class="space-y-3">
                <h2 class="text-sm font-semibold" style="color: var(--app-ink)">Bawahan ({{ employee.subordinates.length }})</h2>
                <div class="cal-item-list">
                    <Link
                        v-for="sub in employee.subordinates"
                        :key="sub.id"
                        :href="`/app/admin/employees/${sub.id}`"
                        class="cal-item-card cal-item-card-clickable block"
                    >
                        <div class="cal-item-card-body">
                            <div class="cal-item-card-content">
                                <div class="cal-item-card-heading">
                                    <span class="cal-item-card-title">{{ sub.full_name }}</span>
                                    <span class="cal-badge-subtle">{{ sub.employee_code }}</span>
                                </div>
                                <p v-if="sub.job_title" class="cal-item-card-schedule">{{ sub.job_title }}</p>
                            </div>
                            <ChevronRight class="h-4 w-4 shrink-0" style="color: var(--app-muted)" />
                        </div>
                    </Link>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="cal-item-card">
                <div class="border-b px-5 py-4" style="border-color: var(--app-hairline)">
                    <h2 class="text-sm font-semibold" style="color: var(--app-ink)">Kontak</h2>
                </div>
                <div class="px-5 py-4 space-y-3">
                    <div>
                        <span class="text-xs font-medium" style="color: var(--app-muted)">Email</span>
                        <p class="text-sm mt-0.5 flex items-center gap-1.5" style="color: var(--app-ink)">
                            <Mail class="h-3.5 w-3.5" />
                            {{ employee.email || '-' }}
                        </p>
                    </div>
                    <div>
                        <span class="text-xs font-medium" style="color: var(--app-muted)">Telepon</span>
                        <p class="text-sm mt-0.5 flex items-center gap-1.5" style="color: var(--app-ink)">
                            <Phone class="h-3.5 w-3.5" />
                            {{ employee.phone || '-' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="cal-item-card">
                <div class="px-5 py-4 space-y-2">
                    <Link :href="`/app/admin/employees/${employee.id}/edit`" class="cal-btn-primary w-full">
                        Edit karyawan
                    </Link>
                    <button
                        v-if="!employee.is_archived"
                        type="button"
                        class="cal-btn-secondary w-full"
                        @click="handleArchive"
                    >
                        Arsipkan karyawan
                    </button>
                    <button
                        v-else
                        type="button"
                        class="cal-btn-secondary w-full"
                        @click="handleUnarchive"
                    >
                        Aktifkan kembali
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
