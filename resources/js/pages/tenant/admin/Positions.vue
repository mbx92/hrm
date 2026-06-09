<script setup>
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { BriefcaseBusiness, Plus } from '@lucide/vue';
import { ref } from 'vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import CalOrgFormModal from '@/components/CalOrgFormModal.vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({ positions: Array });

const page = usePage();
const { confirm } = useConfirmDelete();
const formOpen = ref(false);
const editing = ref(null);

const openCreate = () => { editing.value = null; formOpen.value = true; };
const openEdit = (item) => { editing.value = item; formOpen.value = true; };
const closeForm = () => { formOpen.value = false; editing.value = null; };

const toggleActive = (id) => {
    router.patch(`/app/admin/positions/${id}/toggle-active`, {}, { preserveScroll: true });
};

const destroy = async (id) => {
    const ok = await confirm({ title: 'Hapus jabatan', message: 'Jabatan yang dihapus tidak dapat dikembalikan.' });
    if (!ok) return;
    useForm({}).delete(`/app/admin/positions/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Jabatan" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Jabatan</h1>
            <p class="cal-page-copy">Kelola daftar jabatan atau posisi di perusahaan Anda.</p>
        </div>
        <div class="cal-page-actions">
            <button type="button" class="cal-btn-primary" @click="openCreate">
                <Plus class="h-4 w-4" /> Jabatan baru
            </button>
        </div>
    </div>

    <div v-if="positions.length" class="cal-item-list">
        <div v-for="pos in positions" :key="pos.id" class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <span class="cal-item-card-title">{{ pos.name }}</span>
                        <span v-if="pos.code" class="cal-badge-subtle">{{ pos.code }}</span>
                        <span :class="['cal-badge', { 'cal-badge-warning': !pos.is_active }]">
                            {{ pos.is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        class="cal-toggle"
                        :class="{ 'cal-toggle-active': pos.is_active }"
                        :aria-label="pos.is_active ? 'Nonaktifkan' : 'Aktifkan'"
                        @click="toggleActive(pos.id)"
                    >
                        <span class="cal-toggle-knob" />
                    </button>
                    <CalItemMenu @edit="openEdit(pos)" @delete="destroy(pos.id)" />
                </div>
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <BriefcaseBusiness class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada jabatan</p>
            <p class="cal-empty-copy">Tambahkan jabatan pertama untuk perusahaan Anda.</p>
        </div>
    </div>

    <CalOrgFormModal type="position" :open="formOpen" :item="editing" @close="closeForm" />
</template>
