<script setup>
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { CalendarRange, Plus, Pencil, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({
    leaveTypes: { type: Array, default: () => [] },
});

const page = usePage();
const showForm = ref(false);
const editing = ref(null);

const form = useForm({
    name: '',
    code: '',
    description: '',
    default_quota: 12,
    is_paid: true,
    allow_carry_forward: false,
    max_carry_forward: null,
    min_days_per_request: 1,
    max_days_per_request: null,
    requires_attachment: false,
    applicable_gender: 'all',
    is_active: true,
});

const openCreate = () => {
    editing.value = null;
    form.defaults({ default_quota: 12, is_paid: true, allow_carry_forward: false, min_days_per_request: 1, applicable_gender: 'all', is_active: true, code: '', description: '', max_carry_forward: null, max_days_per_request: null, requires_attachment: false });
    form.reset();
    showForm.value = true;
};

const openEdit = (lt) => {
    editing.value = lt;
    form.defaults(lt);
    form.defaults({ name: lt.name, code: lt.code || '', description: lt.description || '', default_quota: lt.default_quota, is_paid: lt.is_paid, allow_carry_forward: lt.allow_carry_forward, max_carry_forward: lt.max_carry_forward || null, min_days_per_request: lt.min_days_per_request || 1, max_days_per_request: lt.max_days_per_request || null, requires_attachment: lt.requires_attachment, applicable_gender: lt.applicable_gender || 'all', is_active: lt.is_active });
    form.reset();
    showForm.value = true;
};

const save = () => {
    if (editing.value) {
        form.patch(`/app/admin/leave-types/${editing.value.id}`, { preserveScroll: true, onSuccess: () => { showForm.value = false; } });
    } else {
        form.post('/app/admin/leave-types', { preserveScroll: true, onSuccess: () => { showForm.value = false; } });
    }
};

const destroy = (id) => {
    if (confirm('Hapus tipe cuti ini?')) {
        router.delete(`/app/admin/leave-types/${id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Tipe Cuti" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>
    <div v-if="page.props.flash.error" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ page.props.flash.error }}</div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Tipe Cuti</h1>
            <p class="cal-page-copy">Kelola jenis cuti yang tersedia untuk karyawan.</p>
        </div>
        <button type="button" class="cal-btn-primary" @click="openCreate"><Plus class="h-4 w-4" />Tambah Tipe</button>
    </div>

    <Teleport to="body">
        <div v-if="showForm" class="cal-modal-backdrop" @click="showForm = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">{{ editing ? 'Edit Tipe Cuti' : 'Tambah Tipe Cuti' }}</h2>
                        <p class="cal-form-modal-copy">Atur detail tipe cuti untuk tenant.</p>
                    </div>
                    <button type="button" class="cal-icon-btn" @click="showForm = false">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="save">
                    <label class="form-control">
                        <span class="cal-form-label">Nama <span class="text-red-500">*</span></span>
                        <input v-model="form.name" type="text" class="cal-form-input" required placeholder="Cuti Tahunan" />
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Kode</span>
                        <input v-model="form.code" type="text" class="cal-form-input" placeholder="AL" />
                    </label>
                    <label class="form-control">
                        <span class="cal-form-label">Deskripsi</span>
                        <textarea v-model="form.description" class="cal-form-input h-16 resize-none" placeholder="Deskripsi tipe cuti..."></textarea>
                    </label>
                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="form-control">
                            <span class="cal-form-label">Kuota Default <span class="text-red-500">*</span></span>
                            <input v-model.number="form.default_quota" type="number" class="cal-form-input" required min="1" />
                        </label>
                        <label class="form-control">
                            <span class="cal-form-label">Min Hari / Request</span>
                            <input v-model.number="form.min_days_per_request" type="number" class="cal-form-input" min="1" />
                        </label>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        <label class="form-control">
                            <span class="cal-form-label">Max Hari / Request</span>
                            <input v-model.number="form.max_days_per_request" type="number" class="cal-form-input" min="1" />
                        </label>
                        <label class="form-control">
                            <span class="cal-form-label">Max Carry Forward</span>
                            <input v-model.number="form.max_carry_forward" type="number" class="cal-form-input" min="0" :disabled="!form.allow_carry_forward" />
                        </label>
                    </div>
                    <label class="form-control">
                        <span class="cal-form-label">Berlaku Untuk</span>
                        <select v-model="form.applicable_gender" class="cal-form-input">
                            <option value="all">Semua</option>
                            <option value="male">Laki-laki</option>
                            <option value="female">Perempuan</option>
                        </select>
                    </label>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-2 cursor-pointer"><input v-model="form.is_paid" type="checkbox" class="rounded border-gray-300" /><span class="text-sm text-gray-700">Dibayar (Paid)</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input v-model="form.allow_carry_forward" type="checkbox" class="rounded border-gray-300" /><span class="text-sm text-gray-700">Carry Forward</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input v-model="form.requires_attachment" type="checkbox" class="rounded border-gray-300" /><span class="text-sm text-gray-700">Wajib Lampiran</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input v-model="form.is_active" type="checkbox" class="rounded border-gray-300" /><span class="text-sm text-gray-700">Aktif</span></label>
                    </div>
                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="showForm = false">Batal</button>
                        <button type="submit" class="cal-btn-primary" :disabled="form.processing">{{ editing ? 'Simpan' : 'Tambah' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>

    <div v-if="leaveTypes.length" class="overflow-x-auto rounded-lg border" style="border-color: var(--app-hairline)">
        <table class="min-w-full text-sm">
            <thead style="background: var(--app-soft)">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Nama</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Kode</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Kuota</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Dibayar</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Carry Forward</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="lt in leaveTypes" :key="lt.id" class="border-t hover:bg-gray-50 transition-colors" style="border-color: var(--app-hairline)">
                    <td class="px-4 py-3"><div class="font-medium text-gray-900">{{ lt.name }}</div><div v-if="lt.description" class="text-xs text-gray-500">{{ lt.description }}</div></td>
                    <td class="px-4 py-3 text-gray-600">{{ lt.code || '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ lt.default_quota }} hari</td>
                    <td class="px-4 py-3"><span :class="lt.is_paid ? 'text-emerald-600' : 'text-amber-600'" class="text-xs font-medium">{{ lt.is_paid ? 'Ya' : 'Tidak' }}</span></td>
                    <td class="px-4 py-3 text-gray-600">{{ lt.allow_carry_forward ? (lt.max_carry_forward ? 'Max '+lt.max_carry_forward : 'Ya') : '-' }}</td>
                    <td class="px-4 py-3"><span :class="lt.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700'" class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium">{{ lt.is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="px-4 py-3"><div class="flex items-center gap-2"><button type="button" class="text-xs font-medium text-blue-600 hover:text-blue-800" @click="openEdit(lt)"><Pencil class="h-3.5 w-3.5" /></button><button type="button" class="text-xs font-medium text-red-600 hover:text-red-800" @click="destroy(lt.id)"><Trash2 class="h-3.5 w-3.5" /></button></div></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div v-else class="cal-item-card"><div class="cal-empty"><CalendarRange class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" /><p class="cal-empty-title">Belum ada tipe cuti</p><p class="cal-empty-copy">Tambah tipe cuti pertama untuk tenant Anda.</p></div></div>
</template>
