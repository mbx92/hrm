<script setup>
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { CalendarDays, Plus, Pencil, Trash2, ChevronLeft, ChevronRight } from '@lucide/vue';
import { ref } from 'vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({
    holidays: { type: Array, default: () => [] },
    currentYear: { type: Number, default: () => new Date().getFullYear() },
});

const page = usePage();
const showForm = ref(false);
const editingId = ref(null);

const form = useForm({
    name: '',
    holiday_date: '',
    description: '',
    is_recurring_yearly: false,
    is_active: true,
});

const openCreate = () => {
    editingId.value = null;
    form.defaults({ name: '', holiday_date: '', description: '', is_recurring_yearly: false, is_active: true });
    form.reset();
    showForm.value = true;
};

const openEdit = (h) => {
    editingId.value = h.id;
    form.defaults({ name: h.name, holiday_date: h.holiday_date, description: h.description || '', is_recurring_yearly: h.is_recurring_yearly, is_active: h.is_active });
    form.reset();
    showForm.value = true;
};

const save = () => {
    if (editingId.value) {
        form.patch(`/app/admin/holidays/${editingId.value}`, { preserveScroll: true, onSuccess: () => { showForm.value = false; } });
    } else {
        form.post('/app/admin/holidays', { preserveScroll: true, onSuccess: () => { showForm.value = false; } });
    }
};

const destroy = (id) => {
    if (confirm('Hapus hari libur ini?')) { router.delete(`/app/admin/holidays/${id}`, { preserveScroll: true }); }
};

const goToYear = (year) => { router.get('/app/admin/holidays', { year }, { preserveScroll: true }); };
</script>

<template>
    <Head title="Kalender Libur" />
    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>
    <div v-if="page.props.flash.error" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ page.props.flash.error }}</div>
    <div class="cal-page-header">
        <div><h1 class="cal-page-title">Kalender Hari Libur</h1><p class="cal-page-copy">Kelola hari libur nasional dan perusahaan.</p></div>
        <button type="button" class="cal-btn-primary" @click="openCreate"><Plus class="h-4 w-4" />Tambah Libur</button>
    </div>

    <div class="flex items-center gap-3 mb-6">
        <button type="button" class="cal-btn-secondary text-sm" @click="goToYear(currentYear - 1)"><ChevronLeft class="h-4 w-4" /></button>
        <span class="text-lg font-semibold text-gray-900">{{ currentYear }}</span>
        <button type="button" class="cal-btn-secondary text-sm" @click="goToYear(currentYear + 1)"><ChevronRight class="h-4 w-4" /></button>
    </div>

    <Teleport to="body">
        <div v-if="showForm" class="cal-modal-backdrop" @click="showForm = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div><h2 class="cal-form-modal-title">{{ editingId ? 'Edit Hari Libur' : 'Tambah Hari Libur' }}</h2></div>
                    <button type="button" class="cal-icon-btn" @click="showForm = false"><span class="sr-only">Tutup</span><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="save">
                    <label class="form-control"><span class="cal-form-label">Nama <span class="text-red-500">*</span></span><input v-model="form.name" type="text" class="cal-form-input" required placeholder="Tahun Baru 2026" /></label>
                    <label class="form-control"><span class="cal-form-label">Tanggal <span class="text-red-500">*</span></span><input v-model="form.holiday_date" type="date" class="cal-form-input" required /></label>
                    <label class="form-control"><span class="cal-form-label">Deskripsi</span><textarea v-model="form.description" class="cal-form-input h-16 resize-none" placeholder="Deskripsi..."></textarea></label>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center gap-2 cursor-pointer"><input v-model="form.is_recurring_yearly" type="checkbox" class="rounded border-gray-300" /><span class="text-sm text-gray-700">Berulang Setiap Tahun</span></label>
                        <label class="flex items-center gap-2 cursor-pointer"><input v-model="form.is_active" type="checkbox" class="rounded border-gray-300" /><span class="text-sm text-gray-700">Aktif</span></label>
                    </div>
                    <div class="cal-form-modal-footer"><button type="button" class="cal-btn-secondary" @click="showForm = false">Batal</button><button type="submit" class="cal-btn-primary" :disabled="form.processing">{{ editingId ? 'Simpan' : 'Tambah' }}</button></div>
                </form>
            </div>
        </div>
    </Teleport>

    <div v-if="holidays.length" class="space-y-2">
        <div v-for="h in holidays" :key="h.id" class="flex items-center justify-between rounded-lg border bg-white px-4 py-3" style="border-color: var(--app-hairline)">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600 text-sm font-bold">{{ new Date(h.holiday_date).getDate() }}</div>
                <div>
                    <p class="font-medium text-gray-900">{{ h.name }}</p>
                    <p class="text-xs text-gray-500">{{ new Date(h.holiday_date).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}<span v-if="h.is_recurring_yearly" class="ml-1 text-blue-500">(Berulang)</span></p>
                    <p v-if="h.description" class="text-xs text-gray-500 mt-0.5">{{ h.description }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" class="text-xs font-medium text-blue-600 hover:text-blue-800" @click="openEdit(h)"><Pencil class="h-3.5 w-3.5" /></button>
                <button type="button" class="text-xs font-medium text-red-600 hover:text-red-800" @click="destroy(h.id)"><Trash2 class="h-3.5 w-3.5" /></button>
            </div>
        </div>
    </div>
    <div v-else class="cal-item-card"><div class="cal-empty"><CalendarDays class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" /><p class="cal-empty-title">Belum ada hari libur untuk {{ currentYear }}</p><p class="cal-empty-copy">Tambah hari libur nasional dan perusahaan.</p></div></div>
</template>
