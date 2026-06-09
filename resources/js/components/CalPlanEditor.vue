<script setup>
import { useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Bold,
    CalendarSearch,
    ChevronRight,
    Code2,
    ExternalLink,
    Italic,
    Link2,
    ReceiptText,
    Sparkles,
    Trash2,
    UsersRound,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    plan: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['back', 'delete', 'saved']);

const sectionItems = [
    {
        id: 'basics',
        title: 'Basics',
        icon: Link2,
    },
    {
        id: 'pricing',
        title: 'Pricing',
        icon: ReceiptText,
    },
    {
        id: 'limits',
        title: 'Limits',
        icon: UsersRound,
    },
    {
        id: 'features',
        title: 'Features',
        icon: Sparkles,
    },
];

const makeFormState = (plan = null) => ({
    code: plan?.code ?? '',
    name: plan?.name ?? '',
    description: plan?.description ?? '',
    monthly_price: plan?.monthly_price ?? 0,
    annual_price: plan?.annual_price ?? '',
    employee_limit: plan?.employee_limit ?? '',
    feature_flags: plan?.feature_flags?.join(', ') ?? '',
    is_active: plan?.is_active ?? true,
});

const form = useForm(makeFormState());
const activeSection = ref('basics');
const copyFeedback = ref('');

const isEditing = computed(() => !!props.plan?.id);
const isHidden = computed(() => !form.is_active);
const editorTitle = computed(() => form.name || (isEditing.value ? props.plan?.name : 'Paket baru'));
const planPreviewUrl = computed(() => `${globalThis.location?.origin || ''}/plans/${form.code || 'slug-paket'}`);

const formatRupiah = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(Number(value) || 0);
};

const featureCount = computed(() => {
    if (!form.feature_flags) {
        return 0;
    }

    return form.feature_flags.split(',').map((feature) => feature.trim()).filter(Boolean).length;
});

const sectionSubtitle = (sectionId) => {
    switch (sectionId) {
        case 'basics':
            return form.monthly_price ? `${formatRupiah(form.monthly_price)}/bln` : 'Belum diisi';
        case 'pricing':
            return form.monthly_price ? formatRupiah(form.monthly_price) : 'Belum diisi';
        case 'limits':
            return form.employee_limit ? `${form.employee_limit} karyawan` : 'Tanpa batas';
        case 'features':
            return featureCount.value ? `${featureCount.value} fitur` : '0 fitur';
        default:
            return '';
    }
};

const syncForm = (plan) => {
    const state = makeFormState(plan);

    form.defaults(state);
    form.reset();
    form.clearErrors();
};

watch(
    () => props.plan,
    (plan) => {
        syncForm(plan);
        activeSection.value = 'basics';
    },
    { immediate: true },
);

const submit = () => {
    const payload = {
        ...form.data(),
        feature_flags: form.feature_flags
            ? form.feature_flags.split(',').map((feature) => feature.trim()).filter(Boolean)
            : [],
        annual_price: form.annual_price === '' ? null : Number(form.annual_price),
        employee_limit: form.employee_limit === '' ? null : Number(form.employee_limit),
        monthly_price: Number(form.monthly_price),
        is_active: form.is_active,
    };

    const onSuccess = () => {
        emit('saved', {
            mode: isEditing.value ? 'edit' : 'create',
            code: form.code,
        });
    };

    if (isEditing.value) {
        form.patch(`/platform/plans/${props.plan.id}`, {
            data: payload,
            preserveScroll: true,
            onSuccess,
        });

        return;
    }

    form.post('/platform/plans', {
        data: payload,
        preserveScroll: true,
        onSuccess,
    });
};

const openSection = (sectionId) => {
    activeSection.value = sectionId;
};

const copyPlanUrl = async () => {
    try {
        await navigator.clipboard.writeText(planPreviewUrl.value);
        copyFeedback.value = 'Tersalin';
    } catch {
        copyFeedback.value = 'Gagal menyalin';
    }

    globalThis.setTimeout(() => {
        copyFeedback.value = '';
    }, 1800);
};

const openPlanPreview = () => {
    globalThis.open(planPreviewUrl.value, '_blank', 'noopener,noreferrer');
};
</script>

<template>
    <div class="cal-plan-editor">
        <header class="cal-plan-editor-topbar">
            <div class="cal-plan-editor-topbar-left">
                <button type="button" class="cal-plan-back-btn" aria-label="Kembali ke daftar paket" @click="emit('back')">
                    <ArrowLeft class="h-4 w-4" />
                </button>
                <h1 class="cal-plan-editor-title">{{ editorTitle }}</h1>
            </div>

            <div class="cal-plan-editor-topbar-right">
                <div class="cal-plan-status-toggle">
                    <span class="cal-plan-status-label">Tersembunyi</span>
                    <button
                        type="button"
                        class="cal-toggle"
                        :class="{ 'cal-toggle-active': isHidden }"
                        :aria-pressed="isHidden"
                        aria-label="Sembunyikan paket dari tenant"
                        @click="form.is_active = !form.is_active"
                    >
                        <span class="cal-toggle-knob" />
                    </button>
                </div>

                <span class="cal-plan-vdivider" aria-hidden="true" />

                <div class="cal-plan-icon-actions">
                    <button type="button" class="cal-plan-icon-btn" aria-label="Buka pratinjau paket" @click="openPlanPreview">
                        <ExternalLink class="h-4 w-4" />
                    </button>
                    <button type="button" class="cal-plan-icon-btn" aria-label="Salin URL paket" @click="copyPlanUrl">
                        <Link2 class="h-4 w-4" />
                    </button>
                    <button type="button" class="cal-plan-icon-btn" aria-label="Kode paket">
                        <Code2 class="h-4 w-4" />
                    </button>
                    <button type="button" class="cal-plan-icon-btn" aria-label="Kalender">
                        <CalendarSearch class="h-4 w-4" />
                    </button>
                </div>

                <span class="cal-plan-vdivider" aria-hidden="true" />

                <button
                    v-if="isEditing"
                    type="button"
                    class="cal-plan-icon-btn cal-plan-icon-btn-danger"
                    aria-label="Hapus paket"
                    @click="emit('delete', props.plan.id)"
                >
                    <Trash2 class="h-4 w-4" />
                </button>

                <button type="submit" form="plan-editor-form" class="cal-plan-save-btn" :disabled="form.processing">
                    Simpan
                </button>
            </div>
        </header>

        <p v-if="copyFeedback" class="cal-plan-copy-feedback">{{ copyFeedback }}</p>

        <div class="cal-plan-editor-body">
            <aside class="cal-plan-editor-sidebar">
                <nav class="cal-plan-sidebar-nav">
                    <button
                        v-for="section in sectionItems"
                        :key="section.id"
                        type="button"
                        class="cal-plan-nav-item"
                        :class="{ 'cal-plan-nav-item-active': activeSection === section.id }"
                        @click="openSection(section.id)"
                    >
                        <div class="cal-plan-nav-content">
                            <component :is="section.icon" class="cal-plan-nav-icon" />
                            <div class="cal-plan-nav-text">
                                <span class="cal-plan-nav-title">{{ section.title }}</span>
                                <span class="cal-plan-nav-copy">{{ sectionSubtitle(section.id) }}</span>
                            </div>
                        </div>
                        <ChevronRight v-if="activeSection === section.id" class="cal-plan-nav-chevron" />
                    </button>
                </nav>
            </aside>

            <div class="cal-plan-editor-content">
                <form id="plan-editor-form" class="cal-plan-editor-form" @submit.prevent="submit">
                    <template v-if="activeSection === 'basics'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Judul</span>
                                <input v-model="form.name" class="cal-form-input" placeholder="contoh: Professional" required />
                                <span v-if="form.errors.name" class="cal-form-error">{{ form.errors.name }}</span>
                            </label>

                            <label class="cal-plan-field">
                                <span class="cal-form-label">Deskripsi</span>
                                <div class="cal-plan-rich-editor">
                                    <div class="cal-plan-rich-toolbar" aria-hidden="true">
                                        <span class="cal-plan-rich-style">Normal</span>
                                        <span class="cal-plan-rich-divider" />
                                        <Bold class="h-3.5 w-3.5" />
                                        <Italic class="h-3.5 w-3.5" />
                                        <Link2 class="h-3.5 w-3.5" />
                                    </div>
                                    <textarea
                                        v-model="form.description"
                                        class="cal-plan-rich-textarea"
                                        placeholder="Jelaskan siapa yang cocok memakai paket ini dan benefit utamanya."
                                    />
                                </div>
                                <span v-if="form.errors.description" class="cal-form-error">{{ form.errors.description }}</span>
                            </label>

                            <label class="cal-plan-field">
                                <span class="cal-form-label">URL</span>
                                <div class="cal-plan-url-input">
                                    <span class="cal-plan-url-prefix">hr.localhost/plans/</span>
                                    <input
                                        v-model="form.code"
                                        class="cal-plan-url-slug"
                                        placeholder="slug-paket"
                                        required
                                    />
                                </div>
                                <span v-if="form.errors.code" class="cal-form-error">{{ form.errors.code }}</span>
                            </label>
                        </section>

                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Harga bulanan</span>
                                <div class="cal-plan-suffix-input">
                                    <input
                                        v-model="form.monthly_price"
                                        type="number"
                                        min="0"
                                        class="cal-plan-suffix-field"
                                        placeholder="0"
                                        required
                                    />
                                    <span class="cal-plan-suffix-label">Bulan</span>
                                </div>
                                <span v-if="form.errors.monthly_price" class="cal-form-error">{{ form.errors.monthly_price }}</span>
                            </label>

                            <div class="cal-plan-inline-toggle">
                                <button
                                    type="button"
                                    class="cal-toggle"
                                    :class="{ 'cal-toggle-active': form.annual_price !== '' && form.annual_price !== null }"
                                    :aria-pressed="form.annual_price !== '' && form.annual_price !== null"
                                    aria-label="Aktifkan harga tahunan"
                                    @click="form.annual_price = form.annual_price === '' ? 0 : ''"
                                >
                                    <span class="cal-toggle-knob" />
                                </button>
                                <span class="cal-plan-inline-toggle-label">Izinkan harga tahunan</span>
                            </div>
                        </section>
                    </template>

                    <template v-else-if="activeSection === 'pricing'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Harga bulanan</span>
                                <div class="cal-plan-suffix-input">
                                    <input
                                        v-model="form.monthly_price"
                                        type="number"
                                        min="0"
                                        class="cal-plan-suffix-field"
                                        placeholder="0"
                                        required
                                    />
                                    <span class="cal-plan-suffix-label">Bulan</span>
                                </div>
                                <span v-if="form.errors.monthly_price" class="cal-form-error">{{ form.errors.monthly_price }}</span>
                            </label>
                        </section>

                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Harga tahunan</span>
                                <div class="cal-plan-suffix-input">
                                    <input
                                        v-model="form.annual_price"
                                        type="number"
                                        min="0"
                                        class="cal-plan-suffix-field"
                                        placeholder="Opsional"
                                    />
                                    <span class="cal-plan-suffix-label">Tahun</span>
                                </div>
                                <span v-if="form.errors.annual_price" class="cal-form-error">{{ form.errors.annual_price }}</span>
                            </label>
                        </section>
                    </template>

                    <template v-else-if="activeSection === 'limits'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Batas karyawan</span>
                                <div class="cal-plan-suffix-input">
                                    <input
                                        v-model="form.employee_limit"
                                        type="number"
                                        min="1"
                                        class="cal-plan-suffix-field"
                                        placeholder="Opsional"
                                    />
                                    <span class="cal-plan-suffix-label">Karyawan</span>
                                </div>
                                <span v-if="form.errors.employee_limit" class="cal-form-error">{{ form.errors.employee_limit }}</span>
                            </label>
                        </section>
                    </template>

                    <template v-else-if="activeSection === 'features'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Feature flags</span>
                                <input
                                    v-model="form.feature_flags"
                                    class="cal-form-input"
                                    placeholder="contoh: attendance, leave, billing"
                                />
                                <p class="cal-plan-field-hint">Pisahkan beberapa fitur dengan koma.</p>
                                <span v-if="form.errors.feature_flags" class="cal-form-error">{{ form.errors.feature_flags }}</span>
                            </label>
                        </section>
                    </template>
                </form>
            </div>
        </div>
    </div>
</template>
