<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Plus, Trash2, Edit, Timer } from '@lucide/vue';
import { ref } from 'vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    assignments: { type: Array, default: () => [] },
    employees: { type: Array, default: () => [] },
    shifts: { type: Array, default: () => [] },
});

const page = usePage();
const { confirm } = useConfirmDelete();
const showForm = ref(false);
const editingAssignment = ref(null);

const form = useForm({
    employee_id: '',
    shift_id: '',
    effective_start_date: new Date().toISOString().split('T')[0],
    effective_end_date: '',
    is_primary: true,
});

const openCreate = () => {
    editingAssignment.value = null;
    form.reset();
    form.clearErrors();
    form.effective_start_date = new Date().toISOString().split('T')[0];
    showForm.value = true;
};

const openEdit = (assignment) => {
    editingAssignment.value = assignment;
    form.employee_id = assignment.employee_id;
    form.shift_id = assignment.shift_id;
    form.effective_start_date = assignment.effective_start_date;
    form.effective_end_date = assignment.effective_end_date || '';
    form.is_primary = assignment.is_primary;
    form.clearErrors();
    showForm.value = true;
};

const save = () => {
    if (editingAssignment.value) {
        form.patch(`/app/admin/shift-assignments/${editingAssignment.value.id}`, {
            preserveScroll: true,
            onSuccess: () => { showForm.value = false; },
        });
    } else {
        form.post('/app/admin/shift-assignments', {
            preserveScroll: true,
            onSuccess: () => { showForm.value = false; },
        });
    }
};

const deleteAssignment = async (assignment) => {
    const ok = await confirm({
        title: 'Hapus penugasan shift',
        message: `Penugasan untuk "${assignment.employee_name}" akan dihapus.`,
    });
    if (!ok) return;
    form.delete(`/app/admin/shift-assignments/${assignment.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Penugasan Shift" />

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
            <h1 class="cal-page-title">Penugasan Shift</h1>
            <p class="cal-page-copy">Tetapkan shift default ke karyawan berdasarkan tanggal efektif.</p>
        </div>
        <div class="cal-page-actions">
            <button type="button" class="cal-btn-primary" @click="openCreate">
                <Plus class="h-4 w-4" /> Baru
            </button>
        </div>
    </div>

    <div v-if="assignments.length" class="cal-item-list">
        <div v-for="assignment in assignments" :key="assignment.id" class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <span class="cal-item-card-title">{{ assignment.employee_name }}</span>
                        <span class="cal-badge-subtle">{{ assignment.employee_code }}</span>
                        <span v-if="assignment.is_primary" class="text-xs px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">Primer</span>
                    </div>
                    <p class="cal-item-card-schedule">{{ assignment.shift_name }}</p>
                    <div class="cal-item-card-meta">
                        <Timer class="h-3.5 w-3.5 shrink-0" />
                        <span>Mulai {{ assignment.effective_start_date }}</span>
                        <span v-if="assignment.effective_end_date">sampai {{ assignment.effective_end_date }}</span>
                    </div>
                </div>
                <CalItemMenu
                    @edit="openEdit(assignment)"
                    @delete="deleteAssignment(assignment)"
                />
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <Timer class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada penugasan shift</p>
            <p class="cal-empty-copy">Tetapkan shift ke karyawan agar absensi memiliki acuan jam kerja.</p>
        </div>
    </div>

    <!-- Form Modal -->
    <Teleport to="body">
        <div v-if="showForm" class="cal-modal-backdrop" @click="showForm = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">{{ editingAssignment ? 'Edit Penugasan' : 'Penugasan Baru' }}</h2>
                        <p class="cal-form-modal-copy">Pilih karyawan dan shift yang akan ditetapkan.</p>
                    </div>
                    <button type="button" class="cal-icon-btn" @click="showForm = false">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="save">
                    <label class="form-control">
                        <span class="cal-form-label">Karyawan <span class="text-red-500">*</span></span>
                        <select v-model="form.employee_id" class="cal-form-input" required :disabled="!!editingAssignment">
                            <option value="">Pilih karyawan...</option>
                            <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                                {{ emp.full_name }} ({{ emp.employee_code }})
                            </option>
                        </select>
                        <span v-if="form.errors.employee_id" class="cal-form-error">{{ form.errors.employee_id }}</span>
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Shift <span class="text-red-500">*</span></span>
                        <select v-model="form.shift_id" class="cal-form-input" required>
                            <option value="">Pilih shift...</option>
                            <option v-for="shift in shifts" :key="shift.id" :value="shift.id">
                                {{ shift.name }} ({{ shift.start_time }} - {{ shift.end_time }})
                            </option>
                        </select>
                        <span v-if="form.errors.shift_id" class="cal-form-error">{{ form.errors.shift_id }}</span>
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="form-control">
                            <span class="cal-form-label">Tanggal Mulai Efektif <span class="text-red-500">*</span></span>
                            <input v-model="form.effective_start_date" type="date" class="cal-form-input" required />
                            <span v-if="form.errors.effective_start_date" class="cal-form-error">{{ form.errors.effective_start_date }}</span>
                        </label>
                        <label class="form-control">
                            <span class="cal-form-label">Tanggal Berakhir</span>
                            <input v-model="form.effective_end_date" type="date" class="cal-form-input" />
                            <span v-if="form.errors.effective_end_date" class="cal-form-error">{{ form.errors.effective_end_date }}</span>
                        </label>
                    </div>
                    <label class="flex items-center gap-3">
                        <input v-model="form.is_primary" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-gray-950 focus:ring-gray-950" />
                        <span class="text-sm font-medium" style="color: var(--app-ink)">Shift primer</span>
                    </label>
                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="showForm = false">Batal</button>
                        <button type="submit" class="cal-btn-primary" :disabled="form.processing">
                            {{ editingAssignment ? 'Simpan' : 'Buat' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
