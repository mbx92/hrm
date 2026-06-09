<script setup>
import { useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CalendarSearch,
    ChevronRight,
    Code2,
    ExternalLink,
    Globe,
    Link2,
    ReceiptText,
    Settings,
    Trash2,
    UserRound,
} from '@lucide/vue';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    tenant: {
        type: Object,
        default: null,
    },
    timezones: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['back', 'saved']);

const sectionItems = [
    { id: 'basics', title: 'Basics', icon: Link2 },
    { id: 'admin', title: 'Admin', icon: UserRound },
    { id: 'billing', title: 'Billing', icon: ReceiptText },
    { id: 'settings', title: 'Settings', icon: Settings },
];

const makeFormState = (tenant = null) => ({
    company_name: tenant?.name ?? '',
    subdomain: tenant?.subdomain ?? '',
    admin_name: tenant?.admin_name ?? '',
    admin_email: tenant?.admin_email ?? '',
    password: '',
    password_confirmation: '',
    locale: tenant?.locale ?? 'id',
    timezone: tenant?.timezone ?? 'Asia/Jakarta',
    is_active: tenant ? tenant.status === 'active' : false,
});

const form = useForm(makeFormState());
const activeSection = ref('basics');
const copyFeedback = ref('');

const isEditing = computed(() => !!props.tenant?.id);
const isHidden = computed(() => !form.is_active);
const editorTitle = computed(() => form.company_name || (isEditing.value ? props.tenant?.name : 'Perusahaan baru'));
const tenantPreviewUrl = computed(() => `https://${form.subdomain || 'subdomain'}.hr.localhost`);

const statusLabel = (status) => {
    const labels = {
        active: 'Aktif',
        pending_activation: 'Menunggu aktivasi',
    };

    return labels[status] || status;
};

const sectionSubtitle = (sectionId) => {
    switch (sectionId) {
        case 'basics':
            return form.subdomain ? `/${form.subdomain}` : 'Belum diisi';
        case 'admin':
            return form.admin_email || 'Belum diisi';
        case 'billing':
            return props.tenant?.plan || 'Belum ada paket';
        case 'settings':
            return form.timezone || 'Asia/Jakarta';
        default:
            return '';
    }
};

const syncForm = (tenant) => {
    const state = makeFormState(tenant);

    form.defaults(state);
    form.reset();
    form.clearErrors();
};

watch(
    () => props.tenant,
    (tenant) => {
        syncForm(tenant);
        activeSection.value = 'basics';
    },
    { immediate: true },
);

const submit = () => {
    const onSuccess = () => {
        emit('saved', {
            mode: isEditing.value ? 'edit' : 'create',
            subdomain: form.subdomain,
        });
    };

    if (isEditing.value) {
        form.patch(`/platform/tenants/${props.tenant.id}`, {
            preserveScroll: true,
            onSuccess,
        });

        return;
    }

    form.post('/platform/tenants', {
        preserveScroll: true,
        onSuccess,
    });
};

const openSection = (sectionId) => {
    activeSection.value = sectionId;
};

const copyTenantUrl = async () => {
    try {
        await navigator.clipboard.writeText(tenantPreviewUrl.value);
        copyFeedback.value = 'Tersalin';
    } catch {
        copyFeedback.value = 'Gagal menyalin';
    }

    globalThis.setTimeout(() => {
        copyFeedback.value = '';
    }, 1800);
};

const openTenantPreview = () => {
    globalThis.open(tenantPreviewUrl.value, '_blank', 'noopener,noreferrer');
};
</script>

<template>
    <div class="cal-plan-editor">
        <header class="cal-plan-editor-topbar">
            <div class="cal-plan-editor-topbar-left">
                <button type="button" class="cal-plan-back-btn" aria-label="Kembali ke daftar perusahaan" @click="emit('back')">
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
                        aria-label="Sembunyikan perusahaan"
                        @click="form.is_active = !form.is_active"
                    >
                        <span class="cal-toggle-knob" />
                    </button>
                </div>

                <span class="cal-plan-vdivider" aria-hidden="true" />

                <div class="cal-plan-icon-actions">
                    <button type="button" class="cal-plan-icon-btn" aria-label="Buka portal perusahaan" @click="openTenantPreview">
                        <ExternalLink class="h-4 w-4" />
                    </button>
                    <button type="button" class="cal-plan-icon-btn" aria-label="Salin URL perusahaan" @click="copyTenantUrl">
                        <Link2 class="h-4 w-4" />
                    </button>
                    <button type="button" class="cal-plan-icon-btn" aria-label="Subdomain">
                        <Code2 class="h-4 w-4" />
                    </button>
                    <button type="button" class="cal-plan-icon-btn" aria-label="Kalender">
                        <CalendarSearch class="h-4 w-4" />
                    </button>
                </div>

                <span v-if="isEditing" class="cal-plan-vdivider" aria-hidden="true" />

                <button
                    v-if="isEditing"
                    type="button"
                    class="cal-plan-icon-btn cal-plan-icon-btn-danger"
                    aria-label="Hapus perusahaan"
                    disabled
                >
                    <Trash2 class="h-4 w-4" />
                </button>

                <button type="submit" form="tenant-editor-form" class="cal-plan-save-btn" :disabled="form.processing">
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
                <form id="tenant-editor-form" class="cal-plan-editor-form" @submit.prevent="submit">
                    <template v-if="activeSection === 'basics'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Nama perusahaan</span>
                                <input v-model="form.company_name" class="cal-form-input" placeholder="contoh: Acme Corp" required />
                                <span v-if="form.errors.company_name" class="cal-form-error">{{ form.errors.company_name }}</span>
                            </label>

                            <label class="cal-plan-field">
                                <span class="cal-form-label">URL</span>
                                <div class="cal-plan-url-input">
                                    <span class="cal-plan-url-prefix">hr.localhost/</span>
                                    <input
                                        v-model="form.subdomain"
                                        class="cal-plan-url-slug"
                                        placeholder="acme"
                                        required
                                    />
                                </div>
                                <span v-if="form.errors.subdomain" class="cal-form-error">{{ form.errors.subdomain }}</span>
                            </label>
                        </section>

                        <section v-if="isEditing" class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Status</span>
                                <div class="cal-plan-suffix-input">
                                    <input
                                        class="cal-plan-suffix-field"
                                        :value="statusLabel(tenant?.status)"
                                        readonly
                                    />
                                    <span class="cal-plan-suffix-label">Status</span>
                                </div>
                            </label>

                            <div class="cal-plan-inline-toggle">
                                <button
                                    type="button"
                                    class="cal-toggle"
                                    :class="{ 'cal-toggle-active': form.is_active }"
                                    :aria-pressed="form.is_active"
                                    aria-label="Aktifkan perusahaan"
                                    @click="form.is_active = !form.is_active"
                                >
                                    <span class="cal-toggle-knob" />
                                </button>
                                <span class="cal-plan-inline-toggle-label">Perusahaan aktif</span>
                            </div>
                        </section>
                    </template>

                    <template v-else-if="activeSection === 'admin'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Nama admin</span>
                                <input
                                    v-model="form.admin_name"
                                    class="cal-form-input"
                                    placeholder="Nama lengkap admin"
                                    :readonly="isEditing"
                                    :required="!isEditing"
                                />
                                <span v-if="form.errors.admin_name" class="cal-form-error">{{ form.errors.admin_name }}</span>
                            </label>

                            <label class="cal-plan-field">
                                <span class="cal-form-label">Email admin</span>
                                <input
                                    v-model="form.admin_email"
                                    type="email"
                                    class="cal-form-input"
                                    placeholder="admin@perusahaan.com"
                                    :readonly="isEditing"
                                    :required="!isEditing"
                                />
                                <span v-if="form.errors.admin_email" class="cal-form-error">{{ form.errors.admin_email }}</span>
                            </label>
                        </section>

                        <section v-if="!isEditing" class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Kata sandi</span>
                                <input v-model="form.password" type="password" class="cal-form-input" required />
                            </label>

                            <label class="cal-plan-field">
                                <span class="cal-form-label">Konfirmasi kata sandi</span>
                                <input v-model="form.password_confirmation" type="password" class="cal-form-input" required />
                                <span v-if="form.errors.password" class="cal-form-error">{{ form.errors.password }}</span>
                            </label>
                        </section>
                    </template>

                    <template v-else-if="activeSection === 'billing'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Paket langganan</span>
                                <input
                                    class="cal-form-input"
                                    :value="tenant?.plan || 'Belum ada paket'"
                                    readonly
                                />
                            </label>

                            <label class="cal-plan-field">
                                <span class="cal-form-label">Status tagihan</span>
                                <input
                                    class="cal-form-input"
                                    :value="tenant?.invoice_status || 'Belum ada tagihan'"
                                    readonly
                                />
                            </label>
                        </section>

                        <section v-if="isEditing" class="cal-plan-field-card">
                            <p class="cal-plan-field-hint">
                                Terdaftar pada {{ tenant?.created_at || '-' }}.
                            </p>
                        </section>
                    </template>

                    <template v-else-if="activeSection === 'settings'">
                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Bahasa</span>
                                <div class="cal-plan-suffix-input">
                                    <select v-model="form.locale" class="cal-plan-suffix-field">
                                        <option value="id">Indonesia</option>
                                        <option value="en">English</option>
                                    </select>
                                    <span class="cal-plan-suffix-label">
                                        <Globe class="h-3.5 w-3.5" />
                                    </span>
                                </div>
                                <span v-if="form.errors.locale" class="cal-form-error">{{ form.errors.locale }}</span>
                            </label>
                        </section>

                        <section class="cal-plan-field-card">
                            <label class="cal-plan-field">
                                <span class="cal-form-label">Zona waktu</span>
                                <div class="cal-plan-suffix-input">
                                    <select v-model="form.timezone" class="cal-plan-suffix-field">
                                        <option v-for="tz in timezones" :key="tz.value" :value="tz.value">
                                            {{ tz.label }}
                                        </option>
                                    </select>
                                    <span class="cal-plan-suffix-label">TZ</span>
                                </div>
                                <span v-if="form.errors.timezone" class="cal-form-error">{{ form.errors.timezone }}</span>
                            </label>
                        </section>
                    </template>
                </form>
            </div>
        </div>
    </div>
</template>
