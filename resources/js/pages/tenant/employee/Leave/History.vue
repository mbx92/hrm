<script setup>
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { CalendarPlus, FileText, Clock, Ban, CheckCircle, XCircle, AlertCircle } from '@lucide/vue';
import { ref } from 'vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';

defineOptions({ layout: EmployeeLayout });

const props = defineProps({
    requests: { type: Array, default: () => [] },
    leaveTypes: { type: Array, default: () => [] },
});

const page = usePage();
const showForm = ref(false);

const form = useForm({
    leave_type_id: '',
    start_date: '',
    end_date: '',
    reason: '',
});

const submitRequest = () => {
    form.post('/app/employee/leave/request', {
        preserveScroll: true,
        onSuccess: () => { showForm.value = false; form.reset(); },
    });
};

const cancelRequest = (id) => {
    if (confirm('Batalkan permintaan cuti ini?')) {
        router.post(`/app/employee/leave/${id}/cancel`, {}, { preserveScroll: true });
    }
};

const statusLabels = {
    draft: 'Draft',
    submitted: 'Menunggu',
    approved: 'Disetujui',
    rejected: 'Ditolak',
    cancelled: 'Dibatalkan',
};

const statusColors = {
    draft: 'bg-gray-50 text-gray-600 border-gray-200',
    submitted: 'bg-blue-50 text-blue-700 border-blue-200',
    approved: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    rejected: 'bg-red-50 text-red-700 border-red-200',
    cancelled: 'bg-gray-50 text-gray-500 border-gray-200',
};
</script>

<template>
    <Head title="Pengajuan Cuti" />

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
            <h1 class="cal-page-title">Pengajuan Cuti</h1>
            <p class="cal-page-copy">Ajukan dan pantau permintaan cuti Anda.</p>
        </div>
        <button type="button" class="cal-btn-primary" @click="showForm = !showForm">
            <CalendarPlus class="h-4 w-4" />
            {{ showForm ? 'Tutup Form' : 'Ajukan Cuti' }}
        </button>
    </div>

    <!-- Submit Form -->
    <div v-if="showForm" class="mb-6 rounded-xl border bg-white p-6" style="border-color: var(--app-hairline)">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Form Pengajuan Cuti</h2>
        <form @submit.prevent="submitRequest" class="space-y-4">
            <label class="form-control">
                <span class="cal-form-label">Tipe Cuti</span>
                <select v-model="form.leave_type_id" class="cal-form-input" required>
                    <option value="">Pilih tipe cuti</option>
                    <option v-for="lt in leaveTypes" :key="lt.id" :value="lt.id">
                        {{ lt.name }} {{ lt.is_paid ? '(Dibayar)' : '(Tidak Dibayar)' }}
                    </option>
                </select>
            </label>
            <div class="grid gap-4 md:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Tanggal Mulai</span>
                    <input v-model="form.start_date" type="date" class="cal-form-input" required />
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Tanggal Selesai</span>
                    <input v-model="form.end_date" type="date" class="cal-form-input" required />
                </label>
            </div>
            <label class="form-control">
                <span class="cal-form-label">Alasan</span>
                <textarea v-model="form.reason" class="cal-form-input h-20 resize-none" placeholder="Alasan pengajuan cuti..."></textarea>
            </label>
            <div class="flex justify-end">
                <button type="submit" class="cal-btn-primary" :disabled="form.processing">
                    <FileText class="h-4 w-4" />
                    {{ form.processing ? 'Mengajukan...' : 'Ajukan Cuti' }}
                </button>
            </div>
        </form>
    </div>

    <!-- History -->
    <div v-if="requests.length" class="space-y-3">
        <div
            v-for="req in requests"
            :key="req.id"
            class="rounded-xl border bg-white p-5"
            style="border-color: var(--app-hairline)"
        >
            <div class="flex items-start justify-between">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <h3 class="font-semibold text-gray-900">{{ req.leave_type_name }}</h3>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5 text-xs font-medium" :class="statusColors[req.status] || 'bg-gray-50 text-gray-600 border-gray-200'">
                            <CheckCircle v-if="req.status === 'approved'" class="h-3 w-3" />
                            <XCircle v-if="req.status === 'rejected'" class="h-3 w-3" />
                            <Clock v-if="req.status === 'submitted'" class="h-3 w-3" />
                            <Ban v-if="req.status === 'cancelled'" class="h-3 w-3" />
                            {{ statusLabels[req.status] || req.status }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500">
                        {{ req.start_date }} - {{ req.end_date }} ({{ req.total_days }} hari)
                    </p>
                    <p v-if="req.reason" class="text-sm text-gray-600">{{ req.reason }}</p>
                    <p v-if="req.review_note" class="text-sm italic text-gray-500">Catatan: {{ req.review_note }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <span v-if="req.approver_name && req.status !== 'draft'" class="text-xs text-gray-400">
                        Reviewer: {{ req.approver_name }}
                    </span>
                    <button
                        v-if="req.can_cancel"
                        type="button"
                        class="text-xs font-medium text-red-600 hover:text-red-800"
                        @click="cancelRequest(req.id)"
                    >
                        Batalkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <CalendarPlus class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada pengajuan cuti</p>
            <p class="cal-empty-copy">Ajukan cuti pertama Anda dengan tombol di atas.</p>
        </div>
    </div>
</template>
