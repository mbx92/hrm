<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Plus, Zap } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import CalPlanEditor from '@/components/CalPlanEditor.vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import PlatformLayout from '@/layouts/PlatformLayout.vue';

defineOptions({ layout: PlatformLayout });

const props = defineProps({
    plans: Array,
});

const page = usePage();
const selectedPlanId = ref(null);
const editorMode = ref(null);
const pendingPlanCode = ref(null);

const selectedPlan = computed(() => {
    return props.plans.find((plan) => plan.id === selectedPlanId.value) ?? null;
});

const editorPlan = computed(() => {
    if (editorMode.value === 'create') {
        return null;
    }

    return selectedPlan.value;
});

const showEditor = computed(() => editorMode.value === 'create' || !!selectedPlan.value);

const formatRupiah = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);
};

const openCreate = () => {
    selectedPlanId.value = null;
    editorMode.value = 'create';
};

const openEdit = (plan) => {
    selectedPlanId.value = plan.id;
    editorMode.value = 'edit';
};

const closeEditor = () => {
    selectedPlanId.value = null;
    editorMode.value = null;
    pendingPlanCode.value = null;
};

const { confirm } = useConfirmDelete();

const destroy = async (planId) => {
    const confirmed = await confirm({
        title: 'Hapus paket',
        message: 'Paket yang dihapus tidak dapat dikembalikan. Pastikan tidak ada langganan aktif yang menggunakan paket ini.',
    });

    if (!confirmed) return;

    useForm({}).delete(`/platform/plans/${planId}`, {
        preserveScroll: true,
        onSuccess: () => {
            if (selectedPlanId.value === planId) {
                closeEditor();
            }
        },
    });
};

const handleSaved = ({ mode, code }) => {
    if (mode === 'create') {
        pendingPlanCode.value = code;
        editorMode.value = 'edit';
        return;
    }

    pendingPlanCode.value = null;
};

watch(
    () => props.plans,
    (plans) => {
        if (pendingPlanCode.value) {
            const createdPlan = plans.find((plan) => plan.code === pendingPlanCode.value);

            if (createdPlan) {
                selectedPlanId.value = createdPlan.id;
                editorMode.value = 'edit';
                pendingPlanCode.value = null;
            }
        }

        if (selectedPlanId.value && !plans.some((plan) => plan.id === selectedPlanId.value)) {
            closeEditor();
        }
    },
    { deep: true },
);
</script>

<template>
    <Head title="Paket" />

    <div v-if="showEditor" class="cal-plan-editor-page">
        <div v-if="page.props.flash.success" class="cal-plan-flash cal-plan-flash-success">
            {{ page.props.flash.success }}
        </div>

        <div v-if="page.props.flash.error" class="cal-plan-flash cal-plan-flash-error">
            {{ page.props.flash.error }}
        </div>

        <CalPlanEditor
            :plan="editorPlan"
            @back="closeEditor"
            @delete="destroy"
            @saved="handleSaved"
        />
    </div>

    <template v-else>
        <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ page.props.flash.success }}
        </div>

        <div v-if="page.props.flash.error" class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ page.props.flash.error }}
        </div>

        <div class="cal-page-header">
            <div>
                <h1 class="cal-page-title">Paket</h1>
                <p class="cal-page-copy">Kelola paket langganan yang tersedia untuk tenant.</p>
            </div>
            <div class="cal-page-actions">
                <button type="button" class="cal-btn-primary" @click="openCreate">
                    <Plus class="h-4 w-4" />
                    Paket baru
                </button>
            </div>
        </div>

        <div v-if="plans.length" class="cal-item-list">
            <article
                v-for="plan in plans"
                :key="plan.id"
                class="cal-item-card cal-item-card-clickable"
                @click="openEdit(plan)"
            >
                <div class="cal-item-card-body">
                    <div class="cal-item-card-content">
                        <div class="cal-item-card-heading">
                            <span class="cal-item-card-title">{{ plan.name }}</span>
                            <span class="cal-badge-subtle">{{ plan.code }}</span>
                            <span
                                class="cal-badge"
                                :class="{ 'cal-badge-warning': !plan.is_active }"
                            >
                                {{ plan.is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p v-if="plan.description" class="cal-item-card-schedule">{{ plan.description }}</p>
                        <div class="cal-item-card-meta">
                            <span class="font-semibold" style="color: var(--app-ink)">
                                {{ formatRupiah(plan.monthly_price) }}/bln
                            </span>
                            <span v-if="plan.employee_limit">{{ plan.employee_limit }} karyawan</span>
                            <span>{{ plan.subscriptions_count }} langganan</span>
                        </div>
                    </div>
                    <div @click.stop>
                        <CalItemMenu @edit="openEdit(plan)" @delete="destroy(plan.id)" />
                    </div>
                </div>
            </article>
        </div>

        <div v-else class="cal-item-card">
            <div class="cal-empty">
                <Zap class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
                <p class="cal-empty-title">Belum ada paket</p>
                <p class="cal-empty-copy">Buat paket langganan pertama untuk tenant.</p>
            </div>
        </div>
    </template>
</template>
