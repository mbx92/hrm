<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { Building2, ExternalLink, Link2, Plus } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import CalTenantEditor from '@/components/CalTenantEditor.vue';
import PlatformLayout from '@/layouts/PlatformLayout.vue';

defineOptions({ layout: PlatformLayout });

const props = defineProps({
    tenants: Array,
    timezones: Array,
});

const page = usePage();
const selectedTenantId = ref(null);
const editorMode = ref(null);
const pendingSubdomain = ref(null);

const selectedTenant = computed(() => {
    return props.tenants.find((tenant) => tenant.id === selectedTenantId.value) ?? null;
});

const editorTenant = computed(() => {
    if (editorMode.value === 'create') {
        return null;
    }

    return selectedTenant.value;
});

const showEditor = computed(() => editorMode.value === 'create' || !!selectedTenant.value);

const statusLabel = (status) => {
    const labels = {
        active: 'Aktif',
        pending_activation: 'Menunggu aktivasi',
    };

    return labels[status] || status;
};

const openCreate = () => {
    selectedTenantId.value = null;
    editorMode.value = 'create';
};

const openEdit = (tenant) => {
    selectedTenantId.value = tenant.id;
    editorMode.value = 'edit';
};

const closeEditor = () => {
    selectedTenantId.value = null;
    editorMode.value = null;
    pendingSubdomain.value = null;
};

const handleSaved = ({ mode, subdomain }) => {
    if (mode === 'create') {
        pendingSubdomain.value = subdomain;
        editorMode.value = 'edit';
        return;
    }

    pendingSubdomain.value = null;
};

const copyTenantUrl = async (subdomain) => {
    try {
        await navigator.clipboard.writeText(`https://${subdomain}.hr.localhost`);
    } catch {
        // ignore
    }
};

const openTenantPortal = (subdomain) => {
    globalThis.open(`https://${subdomain}.hr.localhost`, '_blank', 'noopener,noreferrer');
};

watch(
    () => props.tenants,
    (tenants) => {
        if (pendingSubdomain.value) {
            const createdTenant = tenants.find((tenant) => tenant.subdomain === pendingSubdomain.value);

            if (createdTenant) {
                selectedTenantId.value = createdTenant.id;
                editorMode.value = 'edit';
                pendingSubdomain.value = null;
            }
        }

        if (selectedTenantId.value && !tenants.some((tenant) => tenant.id === selectedTenantId.value)) {
            closeEditor();
        }
    },
    { deep: true },
);
</script>

<template>
    <Head title="Perusahaan" />

    <div v-if="showEditor" class="cal-plan-editor-page">
        <div v-if="page.props.flash.success" class="cal-plan-flash cal-plan-flash-success">
            {{ page.props.flash.success }}
        </div>

        <div v-if="page.props.flash.error" class="cal-plan-flash cal-plan-flash-error">
            {{ page.props.flash.error }}
        </div>

        <CalTenantEditor
            :tenant="editorTenant"
            :timezones="timezones"
            @back="closeEditor"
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
                <h1 class="cal-page-title">Perusahaan</h1>
                <p class="cal-page-copy">Kelola pendaftaran, aktivasi, dan tagihan semua perusahaan.</p>
            </div>
            <div class="cal-page-actions">
                <input type="search" class="cal-search-input" placeholder="Cari" />
                <button type="button" class="cal-btn-primary" @click="openCreate">
                    <Plus class="h-4 w-4" />
                    Baru
                </button>
            </div>
        </div>

        <div v-if="tenants.length" class="cal-item-list">
            <article
                v-for="tenant in tenants"
                :key="tenant.id"
                class="cal-item-card cal-item-card-clickable"
                @click="openEdit(tenant)"
            >
                <div class="cal-item-card-body">
                    <div class="cal-item-card-content">
                        <div class="cal-item-card-heading">
                            <span class="cal-item-card-title">{{ tenant.name }}</span>
                            <span class="cal-badge-subtle">/{{ tenant.subdomain }}</span>
                            <span
                                class="cal-badge"
                                :class="{ 'cal-badge-warning': tenant.status !== 'active' }"
                            >
                                {{ statusLabel(tenant.status) }}
                            </span>
                        </div>
                        <div class="cal-item-card-meta">
                            <span v-if="tenant.plan">{{ tenant.plan }}</span>
                            <span>{{ tenant.invoice_status || 'Belum ada tagihan' }}</span>
                        </div>
                    </div>
                    <div @click.stop>
                        <CalItemMenu :show-delete="false" @edit="openEdit(tenant)">
                            <template #extra="{ close }">
                                <button
                                    type="button"
                                    class="cal-item-menu-item"
                                    @click="close(); openTenantPortal(tenant.subdomain)"
                                >
                                    <ExternalLink class="h-4 w-4 shrink-0" />
                                    <span>Buka portal</span>
                                </button>
                                <button
                                    type="button"
                                    class="cal-item-menu-item"
                                    @click="close(); copyTenantUrl(tenant.subdomain)"
                                >
                                    <Link2 class="h-4 w-4 shrink-0" />
                                    <span>Salin tautan</span>
                                </button>
                            </template>
                        </CalItemMenu>
                    </div>
                </div>
            </article>
        </div>

        <div v-else class="cal-item-card">
            <div class="cal-empty">
                <Building2 class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
                <p class="cal-empty-title">Belum ada perusahaan</p>
                <p class="cal-empty-copy">Perusahaan yang mendaftar akan muncul di sini.</p>
            </div>
        </div>
    </template>
</template>
