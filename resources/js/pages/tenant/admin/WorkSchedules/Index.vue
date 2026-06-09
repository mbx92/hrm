<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Clock, Edit, Globe, Plus, Trash2, ToggleLeft, ToggleRight } from '@lucide/vue';
import { ref } from 'vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    schedules: { type: Array, default: () => [] },
    shifts: { type: Array, default: () => [] },
});

const page = usePage();
const { confirm } = useConfirmDelete();
const activeTab = ref('schedules');

const scheduleForm = useForm({
    name: '',
    timezone: 'Asia/Jakarta',
    workdays: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
    default_start_time: '09:00',
    default_end_time: '17:00',
    late_tolerance_minutes: 0,
    is_default: false,
});

const shiftForm = useForm({
    name: '',
    code: '',
    start_time: '09:00',
    end_time: '17:00',
    check_in_start_time: '',
    check_in_end_time: '',
    break_minutes: 0,
    is_active: true,
});

const editingSchedule = ref(null);
const editingShift = ref(null);
const showScheduleForm = ref(false);
const showShiftForm = ref(false);

const openScheduleCreate = () => {
    editingSchedule.value = null;
    scheduleForm.reset();
    scheduleForm.clearErrors();
    showScheduleForm.value = true;
};

const openScheduleEdit = (schedule) => {
    editingSchedule.value = schedule;
    scheduleForm.name = schedule.name;
    scheduleForm.timezone = schedule.timezone || 'Asia/Jakarta';
    scheduleForm.default_start_time = schedule.default_start_time || '09:00';
    scheduleForm.default_end_time = schedule.default_end_time || '17:00';
    scheduleForm.late_tolerance_minutes = schedule.late_tolerance_minutes || 0;
    scheduleForm.is_default = schedule.is_default;
    scheduleForm.clearErrors();
    showScheduleForm.value = true;
};

const saveSchedule = () => {
    if (editingSchedule.value) {
        scheduleForm.patch(`/app/admin/work-schedules/${editingSchedule.value.id}`, {
            preserveScroll: true,
            onSuccess: () => { showScheduleForm.value = false; },
        });
    } else {
        scheduleForm.post('/app/admin/work-schedules', {
            preserveScroll: true,
            onSuccess: () => { showScheduleForm.value = false; },
        });
    }
};

const deleteSchedule = async (schedule) => {
    const ok = await confirm({
        title: 'Hapus jadwal',
        message: `"${schedule.name}" akan dihapus dan tidak dapat dikembalikan.`,
    });
    if (!ok) return;
    scheduleForm.delete(`/app/admin/work-schedules/${schedule.id}`, { preserveScroll: true });
};

const openShiftCreate = () => {
    editingShift.value = null;
    shiftForm.reset();
    shiftForm.clearErrors();
    showShiftForm.value = true;
};

const openShiftEdit = (shift) => {
    editingShift.value = shift;
    shiftForm.name = shift.name;
    shiftForm.code = shift.code || '';
    shiftForm.start_time = shift.start_time;
    shiftForm.end_time = shift.end_time;
    shiftForm.check_in_start_time = shift.check_in_start_time || '';
    shiftForm.check_in_end_time = shift.check_in_end_time || '';
    shiftForm.break_minutes = shift.break_minutes || 0;
    shiftForm.is_active = shift.is_active;
    shiftForm.clearErrors();
    showShiftForm.value = true;
};

const saveShift = () => {
    if (editingShift.value) {
        shiftForm.patch(`/app/admin/shifts/${editingShift.value.id}`, {
            preserveScroll: true,
            onSuccess: () => { showShiftForm.value = false; },
        });
    } else {
        shiftForm.post('/app/admin/shifts', {
            preserveScroll: true,
            onSuccess: () => { showShiftForm.value = false; },
        });
    }
};

const deleteShift = async (shift) => {
    const ok = await confirm({
        title: 'Hapus shift',
        message: `"${shift.name}" akan dihapus dan tidak dapat dikembalikan.`,
    });
    if (!ok) return;
    shiftForm.delete(`/app/admin/shifts/${shift.id}`, { preserveScroll: true });
};

const toggleShift = (shift) => {
    shiftForm.patch(`/app/admin/shifts/${shift.id}/toggle-active`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Jadwal Kerja" />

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
            <h1 class="cal-page-title">Jadwal Kerja</h1>
            <p class="cal-page-copy">Atur jadwal kerja dan shift untuk absensi.</p>
        </div>
    </div>

    <!-- Tabs -->
    <div class="mb-6 flex border-b" style="border-color: var(--app-hairline)">
        <button
            class="px-4 py-2 text-sm font-medium border-b-2 transition-colors"
            :class="activeTab === 'schedules' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'"
            @click="activeTab = 'schedules'"
        >
            Jadwal Kerja
        </button>
        <button
            class="px-4 py-2 text-sm font-medium border-b-2 transition-colors"
            :class="activeTab === 'shifts' ? 'border-gray-900 text-gray-900' : 'border-transparent text-gray-500 hover:text-gray-700'"
            @click="activeTab = 'shifts'"
        >
            Shift
        </button>
    </div>

    <!-- Schedules Tab -->
    <div v-if="activeTab === 'schedules'">
        <div class="mb-4">
            <button type="button" class="cal-btn-primary" @click="openScheduleCreate">
                <Plus class="h-4 w-4" /> Jadwal Baru
            </button>
        </div>

        <div v-if="schedules.length" class="cal-item-list">
            <div v-for="schedule in schedules" :key="schedule.id" class="cal-item-card">
                <div class="cal-item-card-body">
                    <div class="cal-item-card-content">
                        <div class="cal-item-card-heading">
                            <span class="cal-item-card-title">{{ schedule.name }}</span>
                            <span v-if="schedule.is_default" class="cal-badge-subtle">Default</span>
                        </div>
                        <p class="cal-item-card-schedule">{{ schedule.schedule_label }}</p>
                        <div class="cal-item-card-meta">
                            <Globe class="h-3.5 w-3.5 shrink-0" />
                            <span>{{ schedule.timezone }}</span>
                        </div>
                        <p v-if="schedule.late_tolerance_minutes" class="text-xs text-amber-600 mt-1">
                            Toleransi keterlambatan: {{ schedule.late_tolerance_minutes }} menit
                        </p>
                    </div>
                    <CalItemMenu
                        @edit="openScheduleEdit(schedule)"
                        @delete="deleteSchedule(schedule)"
                    />
                </div>
            </div>
        </div>

        <div v-else class="cal-item-card">
            <div class="cal-empty">
                <Clock class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
                <p class="cal-empty-title">Belum ada jadwal kerja</p>
                <p class="cal-empty-copy">Tambahkan jadwal pertama untuk mengatur jam kerja perusahaan.</p>
            </div>
        </div>
    </div>

    <!-- Shifts Tab -->
    <div v-if="activeTab === 'shifts'">
        <div class="mb-4">
            <button type="button" class="cal-btn-primary" @click="openShiftCreate">
                <Plus class="h-4 w-4" /> Shift Baru
            </button>
        </div>

        <div v-if="shifts.length" class="cal-item-list">
            <div v-for="shift in shifts" :key="shift.id" class="cal-item-card">
                <div class="cal-item-card-body">
                    <div class="cal-item-card-content">
                        <div class="cal-item-card-heading">
                            <span class="cal-item-card-title">{{ shift.name }}</span>
                            <span v-if="shift.code" class="cal-badge-subtle">{{ shift.code }}</span>
                            <span
                                class="text-xs px-2 py-0.5 rounded-full"
                                :class="shift.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500'"
                            >
                                {{ shift.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="cal-item-card-schedule">{{ shift.start_time }} - {{ shift.end_time }}</p>
                        <div v-if="shift.check_in_start_time" class="cal-item-card-meta">
                            <Clock class="h-3.5 w-3.5 shrink-0" />
                            <span>Check-in: {{ shift.check_in_start_time }} - {{ shift.check_in_end_time || shift.start_time }}</span>
                        </div>
                        <p v-if="shift.break_minutes" class="text-xs text-gray-500 mt-1">
                            Istirahat: {{ shift.break_minutes }} menit
                        </p>
                    </div>
                    <div class="flex items-center gap-1">
                        <button
                            type="button"
                            class="cal-icon-btn"
                            :title="shift.is_active ? 'Nonaktifkan' : 'Aktifkan'"
                            @click="toggleShift(shift)"
                        >
                            <component :is="shift.is_active ? ToggleRight : ToggleLeft" class="h-4 w-4" :class="shift.is_active ? 'text-emerald-600' : 'text-gray-400'" />
                        </button>
                        <CalItemMenu
                            @edit="openShiftEdit(shift)"
                            @delete="deleteShift(shift)"
                        />
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="cal-item-card">
            <div class="cal-empty">
                <Clock class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
                <p class="cal-empty-title">Belum ada shift</p>
                <p class="cal-empty-copy">Tambahkan shift untuk mengatur jam kerja karyawan.</p>
            </div>
        </div>
    </div>

    <!-- Schedule Form Modal -->
    <Teleport to="body">
        <div v-if="showScheduleForm" class="cal-modal-backdrop" @click="showScheduleForm = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">{{ editingSchedule ? 'Edit Jadwal' : 'Jadwal Baru' }}</h2>
                        <p class="cal-form-modal-copy">Atur jadwal kerja dan toleransi keterlambatan.</p>
                    </div>
                    <button type="button" class="cal-icon-btn" @click="showScheduleForm = false">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="saveSchedule">
                    <label class="form-control">
                        <span class="cal-form-label">Nama <span class="text-red-500">*</span></span>
                        <input v-model="scheduleForm.name" class="cal-form-input" required placeholder="Contoh: Jam Kerja Reguler" />
                        <span v-if="scheduleForm.errors.name" class="cal-form-error">{{ scheduleForm.errors.name }}</span>
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Timezone</span>
                        <input v-model="scheduleForm.timezone" class="cal-form-input" placeholder="Asia/Jakarta" />
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="form-control">
                            <span class="cal-form-label">Jam Mulai</span>
                            <input v-model="scheduleForm.default_start_time" type="time" class="cal-form-input" />
                        </label>
                        <label class="form-control">
                            <span class="cal-form-label">Jam Selesai</span>
                            <input v-model="scheduleForm.default_end_time" type="time" class="cal-form-input" />
                        </label>
                    </div>
                    <label class="form-control">
                        <span class="cal-form-label">Toleransi Keterlambatan (menit)</span>
                        <input v-model="scheduleForm.late_tolerance_minutes" type="number" min="0" class="cal-form-input" />
                    </label>
                    <label class="flex items-center gap-3">
                        <input v-model="scheduleForm.is_default" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-gray-950 focus:ring-gray-950" />
                        <span class="text-sm font-medium" style="color: var(--app-ink)">Jadikan default</span>
                    </label>
                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="showScheduleForm = false">Batal</button>
                        <button type="submit" class="cal-btn-primary" :disabled="scheduleForm.processing">
                            {{ editingSchedule ? 'Simpan' : 'Buat' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>

    <!-- Shift Form Modal -->
    <Teleport to="body">
        <div v-if="showShiftForm" class="cal-modal-backdrop" @click="showShiftForm = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">{{ editingShift ? 'Edit Shift' : 'Shift Baru' }}</h2>
                        <p class="cal-form-modal-copy">Atur jam shift dan window check-in.</p>
                    </div>
                    <button type="button" class="cal-icon-btn" @click="showShiftForm = false">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="saveShift">
                    <label class="form-control">
                        <span class="cal-form-label">Nama Shift <span class="text-red-500">*</span></span>
                        <input v-model="shiftForm.name" class="cal-form-input" required placeholder="Contoh: Shift Pagi" />
                        <span v-if="shiftForm.errors.name" class="cal-form-error">{{ shiftForm.errors.name }}</span>
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Kode</span>
                        <input v-model="shiftForm.code" class="cal-form-input" placeholder="Opsional" />
                        <span v-if="shiftForm.errors.code" class="cal-form-error">{{ shiftForm.errors.code }}</span>
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="form-control">
                            <span class="cal-form-label">Jam Mulai <span class="text-red-500">*</span></span>
                            <input v-model="shiftForm.start_time" type="time" class="cal-form-input" required />
                            <span v-if="shiftForm.errors.start_time" class="cal-form-error">{{ shiftForm.errors.start_time }}</span>
                        </label>
                        <label class="form-control">
                            <span class="cal-form-label">Jam Selesai <span class="text-red-500">*</span></span>
                            <input v-model="shiftForm.end_time" type="time" class="cal-form-input" required />
                            <span v-if="shiftForm.errors.end_time" class="cal-form-error">{{ shiftForm.errors.end_time }}</span>
                        </label>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="form-control">
                            <span class="cal-form-label">Check-in Mulai</span>
                            <input v-model="shiftForm.check_in_start_time" type="time" class="cal-form-input" />
                        </label>
                        <label class="form-control">
                            <span class="cal-form-label">Check-in Selesai</span>
                            <input v-model="shiftForm.check_in_end_time" type="time" class="cal-form-input" />
                        </label>
                    </div>
                    <label class="form-control">
                        <span class="cal-form-label">Istirahat (menit)</span>
                        <input v-model="shiftForm.break_minutes" type="number" min="0" class="cal-form-input" />
                    </label>
                    <label class="flex items-center gap-3">
                        <input v-model="shiftForm.is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-gray-950 focus:ring-gray-950" />
                        <span class="text-sm font-medium" style="color: var(--app-ink)">Status aktif</span>
                    </label>
                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="showShiftForm = false">Batal</button>
                        <button type="submit" class="cal-btn-primary" :disabled="shiftForm.processing">
                            {{ editingShift ? 'Simpan' : 'Buat' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
