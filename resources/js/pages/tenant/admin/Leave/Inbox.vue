<script setup>
import { Head, useForm, usePage, router } from '@inertiajs/vue3';
import { Inbox, CheckCircle, XCircle, Clock, Ban, FileText, UserRound } from '@lucide/vue';
import { ref } from 'vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({
    requests: { type: Array, default: () => [] },
    isHrAdmin: { type: Boolean, default: false },
});

const page = usePage();
const showRejectModal = ref(false);
const rejectingRequest = ref(null);

const rejectForm = useForm({
    review_note: '',
});

const approve = (id) => {
    router.post(`/app/admin/leave-inbox/${id}/approve`, {}, { preserveScroll: true });
};

const openReject = (req) => {
    rejectingRequest.value = req;
    rejectForm.defaults({ review_note: '' });
    rejectForm.reset();
    showRejectModal.value = true;
};

const reject = () => {
    rejectForm.post(`/app/admin/leave-inbox/${rejectingRequest.value.id}/reject`, {
        preserveScroll: true,
        onSuccess: () => { showRejectModal.value = false; },
    });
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
    <Head title="Inbox Cuti" />
    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>
    <div v-if="page.props.flash.error" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ page.props.flash.error }}</div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Inbox Permintaan Cuti</h1>
            <p class="cal-page-copy">{{ isHrAdmin ? 'Semua permintaan cuti di tenant.' : 'Permintaan cuti dari tim Anda.' }}</p>
        </div>
    </div>

    <div v-if="requests.length" class="space-y-3">
        <div v-for="req in requests" :key="req.id" class="rounded-xl border bg-white p-5" style="border-color: var(--app-hairline)">
            <div class="flex items-start justify-between">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-100 text-gray-600"><UserRound class="h-5 w-5" /></div>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ req.employee_name }}</h3>
                            <p class="text-sm text-gray-500">{{ req.leave_type_name }} &middot; {{ req.start_date }} - {{ req.end_date }} ({{ req.total_days }} hari)</p>
                        </div>
                    </div>
                    <p v-if="req.reason" class="text-sm text-gray-600 ml-13 pl-1">"{{ req.reason }}"</p>
                    <p v-if="req.review_note && req.status !== 'submitted'" class="text-sm italic text-gray-500 ml-13 pl-1">Catatan: {{ req.review_note }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-1 text-xs font-medium" :class="statusColors[req.status] || 'bg-gray-50 text-gray-600 border-gray-200'">
                        <CheckCircle v-if="req.status === 'approved'" class="h-3 w-3" />
                        <XCircle v-if="req.status === 'rejected'" class="h-3 w-3" />
                        <Clock v-if="req.status === 'submitted'" class="h-3 w-3" />
                        {{ statusLabels[req.status] || req.status }}
                    </span>
                    <div v-if="req.status === 'submitted'" class="flex items-center gap-2">
                        <button type="button" class="cal-btn-primary text-xs py-1 px-3" @click="approve(req.id)"><CheckCircle class="h-3.5 w-3.5" />Setujui</button>
                        <button type="button" class="cal-btn-secondary text-xs py-1 px-3 !text-red-600" @click="openReject(req)"><XCircle class="h-3.5 w-3.5" />Tolak</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div v-else class="cal-item-card"><div class="cal-empty"><Inbox class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" /><p class="cal-empty-title">Inbox kosong</p><p class="cal-empty-copy">Belum ada permintaan cuti yang perlu ditinjau.</p></div></div>

    <Teleport to="body">
        <div v-if="showRejectModal" class="cal-modal-backdrop" @click="showRejectModal = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div><h2 class="cal-form-modal-title">Tolak Permintaan Cuti</h2><p class="cal-form-modal-copy">{{ rejectingRequest?.employee_name }} - {{ rejectingRequest?.leave_type_name }}</p></div>
                    <button type="button" class="cal-icon-btn" @click="showRejectModal = false"><span class="sr-only">Tutup</span><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="reject">
                    <label class="form-control"><span class="cal-form-label">Alasan Penolakan <span class="text-red-500">*</span></span><textarea v-model="rejectForm.review_note" class="cal-form-input h-24 resize-none" required placeholder="Tulis alasan penolakan..."></textarea></label>
                    <div class="cal-form-modal-footer"><button type="button" class="cal-btn-secondary" @click="showRejectModal = false">Batal</button><button type="submit" class="cal-btn-primary !bg-red-600 hover:!bg-red-700" :disabled="rejectForm.processing">Tolak Permintaan</button></div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
