<script setup>
import { Head, router, usePage } from '@inertiajs/vue3';
import { CalendarCheck, CalendarDays, Clock } from '@lucide/vue';
import { ref } from 'vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    records: { type: Array, default: () => [] },
    departments: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({ date: '', status: 'all', department: 'all' }) },
});

const page = usePage();

const filterDate = ref(props.filters.date);
const filterStatus = ref(props.filters.status);
const filterDepartment = ref(props.filters.department);
const showAdjustModal = ref(false);
const adjustingRecord = ref(null);

const adjustForm = {
    clock_in_at: '',
    clock_out_at: '',
    status: '',
    notes: '',
};

const applyFilters = () => {
    router.get('/app/admin/attendance', {
        date: filterDate.value,
        status: filterStatus.value,
        department: filterDepartment.value,
    }, { preserveScroll: true, preserveState: true });
};

const openAdjust = (record) => {
    adjustingRecord.value = record;
    adjustForm.clock_in_at = record.clock_in_at || '';
    adjustForm.clock_out_at = record.clock_out_at || '';
    adjustForm.status = record.status || '';
    adjustForm.notes = '';
    showAdjustModal.value = true;
};

const saveAdjust = () => {
    if (!adjustingRecord.value) return;
    router.post(`/app/admin/attendance/${adjustingRecord.value.id}/adjust`, adjustForm, {
        preserveScroll: true,
        onSuccess: () => { showAdjustModal.value = false; },
    });
};

const statusLabels = {
    present: 'Hadir',
    late: 'Terlambat',
    absent: 'Tidak Hadir',
    half_day: 'Setengah Hari',
};

const statusColors = {
    present: 'bg-emerald-50 text-emerald-700',
    late: 'bg-amber-50 text-amber-700',
    absent: 'bg-red-50 text-red-700',
    half_day: 'bg-blue-50 text-blue-700',
};
</script>

<template>
    <Head title="Monitoring Absensi" />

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
            <h1 class="cal-page-title">Monitoring Absensi</h1>
            <p class="cal-page-copy">Pantau kehadiran karyawan harian.</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="mb-6 flex flex-wrap items-end gap-3">
        <label class="form-control w-40">
            <span class="text-xs font-medium text-gray-500">Tanggal</span>
            <input v-model="filterDate" type="date" class="cal-form-input text-sm" @change="applyFilters" />
        </label>
        <label class="form-control w-36">
            <span class="text-xs font-medium text-gray-500">Status</span>
            <select v-model="filterStatus" class="cal-form-input text-sm" @change="applyFilters">
                <option value="all">Semua</option>
                <option value="present">Hadir</option>
                <option value="late">Terlambat</option>
                <option value="absent">Tidak Hadir</option>
                <option value="half_day">Setengah Hari</option>
            </select>
        </label>
        <label class="form-control w-48">
            <span class="text-xs font-medium text-gray-500">Departemen</span>
            <select v-model="filterDepartment" class="cal-form-input text-sm" @change="applyFilters">
                <option value="all">Semua</option>
                <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
            </select>
        </label>
    </div>

    <!-- Attendance Table -->
    <div v-if="records.length" class="overflow-x-auto rounded-lg border" style="border-color: var(--app-hairline)">
        <table class="min-w-full text-sm">
            <thead style="background: var(--app-soft)">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Karyawan</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Departemen</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Shift</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Check-in</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Check-out</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Terlambat</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="record in records" :key="record.id" class="border-t hover:bg-gray-50 transition-colors" style="border-color: var(--app-hairline)">
                    <td class="px-4 py-3">
                        <div class="font-medium text-gray-900">{{ record.employee_name }}</div>
                        <div class="text-xs text-gray-500">{{ record.employee_code }}</div>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ record.department_name || '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ record.shift_name || '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ record.clock_in_at || '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ record.clock_out_at || '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs px-2 py-0.5 rounded-full" :class="statusColors[record.status] || 'bg-gray-50 text-gray-600'">
                            {{ statusLabels[record.status] || record.status }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ record.late_minutes ? record.late_minutes + ' mnt' : '-' }}</td>
                    <td class="px-4 py-3">
                        <button
                            type="button"
                            class="text-xs font-medium text-blue-600 hover:text-blue-800"
                            @click="openAdjust(record)"
                        >
                            Sesuaikan
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <CalendarCheck class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada data absensi</p>
            <p class="cal-empty-copy">Data absensi akan muncul setelah karyawan melakukan check-in.</p>
        </div>
    </div>

    <!-- Adjust Modal -->
    <Teleport to="body">
        <div v-if="showAdjustModal" class="cal-modal-backdrop" @click="showAdjustModal = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">Sesuaikan Absensi</h2>
                        <p class="cal-form-modal-copy">
                            {{ adjustingRecord?.employee_name }} ({{ adjustingRecord?.employee_code }}) -
                            {{ adjustingRecord?.attendance_date }}
                        </p>
                    </div>
                    <button type="button" class="cal-icon-btn" @click="showAdjustModal = false">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="saveAdjust">
                    <label class="form-control">
                        <span class="cal-form-label">Check-in</span>
                        <input v-model="adjustForm.clock_in_at" type="datetime-local" class="cal-form-input" />
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Check-out</span>
                        <input v-model="adjustForm.clock_out_at" type="datetime-local" class="cal-form-input" />
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Status</span>
                        <select v-model="adjustForm.status" class="cal-form-input">
                            <option value="">Tidak diubah</option>
                            <option value="present">Hadir</option>
                            <option value="late">Terlambat</option>
                            <option value="absent">Tidak Hadir</option>
                            <option value="half_day">Setengah Hari</option>
                        </select>
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Catatan</span>
                        <textarea v-model="adjustForm.notes" class="cal-form-input h-20 resize-none" placeholder="Alasan penyesuaian..."></textarea>
                    </label>
                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="showAdjustModal = false">Batal</button>
                        <button type="submit" class="cal-btn-primary">Simpan Penyesuaian</button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
