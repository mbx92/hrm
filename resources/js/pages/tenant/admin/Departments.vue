<script setup>
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { FolderTree, Plus } from '@lucide/vue';
import { ref } from 'vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import CalOrgFormModal from '@/components/CalOrgFormModal.vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({ departments: Array });

const page = usePage();
const { confirm } = useConfirmDelete();
const formOpen = ref(false);
const editing = ref(null);

const openCreate = () => { editing.value = null; formOpen.value = true; };
const openEdit = (item) => { editing.value = item; formOpen.value = true; };
const closeForm = () => { formOpen.value = false; editing.value = null; };

const toggleActive = (id) => {
    router.patch(`/app/admin/departments/${id}/toggle-active`, {}, { preserveScroll: true });
};

const destroy = async (id) => {
    const ok = await confirm({ title: 'Hapus departemen', message: 'Departemen yang dihapus tidak dapat dikembalikan.' });
    if (!ok) return;
    useForm({}).delete(`/app/admin/departments/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Departemen" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Departemen</h1>
            <p class="cal-page-copy">Kelola struktur departemen di perusahaan Anda.</p>
        </div>
        <div class="cal-page-actions">
            <button type="button" class="cal-btn-primary" @click="openCreate">
                <Plus class="h-4 w-4" /> Departemen baru
            </button>
        </div>
    </div>

    <div v-if="departments.length" class="cal-item-list">
        <div v-for="dept in departments" :key="dept.id" class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <span class="cal-item-card-title">{{ dept.name }}</span>
                        <span v-if="dept.code" class="cal-badge-subtle">{{ dept.code }}</span>
                        <span :class="['cal-badge', { 'cal-badge-warning': !dept.is_active }]">
                            {{ dept.is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <p v-if="dept.description" class="cal-item-card-schedule">{{ dept.description }}</p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        class="cal-toggle"
                        :class="{ 'cal-toggle-active': dept.is_active }"
                        :aria-label="dept.is_active ? 'Nonaktifkan' : 'Aktifkan'"
                        @click="toggleActive(dept.id)"
                    >
                        <span class="cal-toggle-knob" />
                    </button>
                    <CalItemMenu @edit="openEdit(dept)" @delete="destroy(dept.id)" />
                </div>
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <FolderTree class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada departemen</p>
            <p class="cal-empty-copy">Tambahkan departemen pertama untuk perusahaan Anda.</p>
        </div>
    </div>

    <CalOrgFormModal type="department" :open="formOpen" :item="editing" @close="closeForm" />
</template>
