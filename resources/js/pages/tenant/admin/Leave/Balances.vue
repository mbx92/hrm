<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Wallet, TrendingUp, Pencil } from '@lucide/vue';
import { ref } from 'vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({
    balances: { type: Array, default: () => [] },
    employees: { type: Array, default: () => [] },
    leaveTypes: { type: Array, default: () => [] },
    currentYear: { type: Number, default: () => new Date().getFullYear() },
    filters: { type: Object, default: () => ({ employee_id: null }) },
});

const page = usePage();
const showAdjustModal = ref(false);
const adjustingBalance = ref(null);

const adjustForm = useForm({
    amount: 0,
    notes: '',
});

const openAdjust = (balance) => {
    adjustingBalance.value = balance;
    adjustForm.defaults({ amount: 0, notes: '' });
    adjustForm.reset();
    showAdjustModal.value = true;
};

const saveAdjust = () => {
    if (!adjustingBalance.value) return;
    adjustForm.post(`/app/admin/leave-balances/${adjustingBalance.value.id}/adjust`, {
        preserveScroll: true,
        onSuccess: () => { showAdjustModal.value = false; },
    });
};
</script>

<template>
    <Head title="Saldo Cuti" />
    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>
    <div v-if="page.props.flash.error" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ page.props.flash.error }}</div>

    <div class="cal-page-header">
        <div><h1 class="cal-page-title">Saldo Cuti {{ currentYear }}</h1><p class="cal-page-copy">Kelola saldo cuti karyawan.</p></div>
    </div>

    <div v-if="balances.length" class="overflow-x-auto rounded-lg border" style="border-color: var(--app-hairline)">
        <table class="min-w-full text-sm">
            <thead style="background: var(--app-soft)">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Karyawan</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Tipe Cuti</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Saldo Awal</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Terpakai</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Adjustment</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Saldo</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="b in balances" :key="b.id" class="border-t hover:bg-gray-50 transition-colors" style="border-color: var(--app-hairline)">
                    <td class="px-4 py-3"><div class="font-medium text-gray-900">{{ b.employee_name }}</div></td>
                    <td class="px-4 py-3 text-gray-600">{{ b.leave_type_name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ b.opening_balance }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ b.used_balance }}</td>
                    <td class="px-4 py-3" :class="b.adjustment > 0 ? 'text-emerald-600' : b.adjustment < 0 ? 'text-red-600' : 'text-gray-600'">{{ b.adjustment > 0 ? '+' : '' }}{{ b.adjustment }}</td>
                    <td class="px-4 py-3"><span :class="b.current_balance > 0 ? 'font-semibold text-gray-900' : 'font-semibold text-red-600'">{{ b.current_balance }}</span></td>
                    <td class="px-4 py-3"><button type="button" class="text-xs font-medium text-blue-600 hover:text-blue-800" @click="openAdjust(b)"><Pencil class="h-3.5 w-3.5" />Sesuaikan</button></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div v-else class="cal-item-card"><div class="cal-empty"><Wallet class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" /><p class="cal-empty-title">Belum ada data saldo cuti</p><p class="cal-empty-copy">Saldo akan dibuat otomatis saat employee mengakses cuti.</p></div></div>

    <Teleport to="body">
        <div v-if="showAdjustModal" class="cal-modal-backdrop" @click="showAdjustModal = false">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">Sesuaikan Saldo Cuti</h2>
                        <p class="cal-form-modal-copy">{{ adjustingBalance?.employee_name }} - {{ adjustingBalance?.leave_type_name }}</p>
                    </div>
                    <button type="button" class="cal-icon-btn" @click="showAdjustModal = false"><span class="sr-only">Tutup</span><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
                </div>
                <form class="cal-form-modal-body" @submit.prevent="saveAdjust">
                    <div class="p-3 rounded-lg bg-gray-50 mb-4"><div class="text-sm text-gray-500">Saldo saat ini: <span class="font-semibold text-gray-900">{{ adjustingBalance?.current_balance }}</span></div></div>
                    <label class="form-control"><span class="cal-form-label">Jumlah Penyesuaian <span class="text-red-500">*</span></span><input v-model.number="adjustForm.amount" type="number" class="cal-form-input" required step="0.5" /></label>
                    <label class="form-control"><span class="cal-form-label">Catatan <span class="text-red-500">*</span></span><textarea v-model="adjustForm.notes" class="cal-form-input h-20 resize-none" required placeholder="Alasan penyesuaian..."></textarea></label>
                    <div class="cal-form-modal-footer"><button type="button" class="cal-btn-secondary" @click="showAdjustModal = false">Batal</button><button type="submit" class="cal-btn-primary" :disabled="adjustForm.processing">Simpan Penyesuaian</button></div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
