<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { ArrowUpCircle, FileImage, ReceiptText } from '@lucide/vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    currentPlan: Object,
    plans: Array,
    invoices: Array,
});

const page = usePage();
const forms = {};
const planForm = useForm({
    plan_id: null,
});

const getForm = (invoiceId) => {
    if (!forms[invoiceId]) {
        forms[invoiceId] = useForm({
            payment_reference: '',
            notes: '',
            payment_proof: null,
        });
    }

    return forms[invoiceId];
};

const submit = (invoiceId) => {
    getForm(invoiceId).post(`/app/admin/billing/${invoiceId}/payment-reference`);
};

const selectPlan = () => {
    planForm.post('/app/admin/billing/plan');
};
</script>

<template>
    <Head title="Tagihan" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ page.props.flash.success }}
    </div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Tagihan</h1>
            <p class="cal-page-copy">Kelola paket langganan dan kirim bukti pembayaran perusahaan Anda.</p>
        </div>
    </div>

    <div class="space-y-6">

        <div v-if="!props.currentPlan" class="app-panel p-6">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="app-kicker">Langkah berikutnya</p>
                    <h2 class="mt-4 text-2xl font-semibold tracking-tight text-neutral-950">Pilih paket tenant Anda</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">
                        Registrasi sudah berhasil. Sekarang pilih paket untuk membuat subscription dan invoice pertama.
                    </p>
                </div>
            </div>

            <div class="mt-6 grid gap-4 lg:grid-cols-3">
                <label
                    v-for="plan in props.plans"
                    :key="plan.id"
                    class="cursor-pointer rounded-[24px] border border-slate-200 p-5 transition hover:border-slate-300"
                    :class="planForm.plan_id === plan.id ? 'border-neutral-950 bg-slate-50' : 'bg-white'"
                >
                    <input v-model="planForm.plan_id" type="radio" class="sr-only" :value="plan.id" />
                    <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">{{ plan.code }}</p>
                    <h3 class="mt-3 text-lg font-semibold tracking-tight text-neutral-950">{{ plan.name }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-500">{{ plan.description }}</p>
                    <div class="mt-5">
                        <p class="text-2xl font-semibold tracking-tight text-neutral-950">
                            Rp{{ Number(plan.monthly_price).toLocaleString('id-ID') }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">hingga {{ plan.employee_limit }} karyawan</p>
                    </div>
                </label>
            </div>

            <div class="mt-6 flex justify-end">
                <button class="app-black-button" :disabled="planForm.processing || !planForm.plan_id" @click="selectPlan">
                    Pilih paket
                </button>
            </div>
        </div>

        <div v-else class="app-panel p-5">
            <p class="text-sm font-semibold text-neutral-950">Paket aktif untuk onboarding</p>
            <p class="mt-2 text-sm text-slate-500">
                {{ props.currentPlan.name }} · {{ props.currentPlan.billing_cycle }} · {{ props.currentPlan.status }}
            </p>
        </div>

        <div class="grid gap-4">
            <div v-for="invoice in props.invoices" :key="invoice.id" class="app-panel p-5 sm:p-6">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <div class="inline-flex items-center gap-2 text-sm font-semibold text-neutral-950">
                                <ReceiptText class="h-4 w-4" />
                                {{ invoice.invoice_number }}
                            </div>
                            <p class="mt-2 text-sm text-slate-500">Jatuh tempo {{ invoice.due_date || '-' }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-semibold tracking-tight text-neutral-950">
                                Rp{{ Number(invoice.amount).toLocaleString('id-ID') }}
                            </div>
                            <div class="mt-2">
                                <span class="app-status-badge">
                                    <span
                                        class="app-status-dot"
                                        :class="invoice.status === 'paid' ? 'bg-emerald-500' : 'bg-amber-500'"
                                    />
                                {{ invoice.status }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div v-if="invoice.proof_uploaded" class="app-muted-card text-sm text-slate-500">
                        Bukti terakhir: <span class="font-medium text-neutral-950">{{ invoice.proof_name }}</span>
                    </div>

                    <form class="grid gap-4 md:grid-cols-2" @submit.prevent="submit(invoice.id)">
                        <label class="form-control">
                            <span class="mb-2 text-sm font-medium text-neutral-950">Referensi pembayaran</span>
                            <input
                                v-model="getForm(invoice.id).payment_reference"
                                type="text"
                                class="app-input"
                                :placeholder="invoice.payment_reference || 'Nomor referensi transfer'"
                            />
                        </label>
                        <label class="form-control">
                            <span class="mb-2 text-sm font-medium text-neutral-950">Catatan</span>
                            <input
                                v-model="getForm(invoice.id).notes"
                                type="text"
                                class="app-input"
                                placeholder="Catatan tambahan"
                            />
                        </label>
                        <label class="form-control md:col-span-2">
                            <span class="mb-2 inline-flex items-center gap-2 text-sm font-medium text-neutral-950">
                                <FileImage class="h-4 w-4" />
                                Bukti pembayaran
                            </span>
                            <input
                                type="file"
                                class="app-file"
                                accept=".jpg,.jpeg,.png,.pdf"
                                @change="getForm(invoice.id).payment_proof = $event.target.files[0]"
                            />
                        </label>
                        <button class="app-black-button md:justify-self-end" :disabled="getForm(invoice.id).processing">
                            <ArrowUpCircle class="h-4 w-4" />
                            Kirim
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
