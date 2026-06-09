<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { MapPin, Plus } from '@lucide/vue';
import { ref } from 'vue';
import CalItemMenu from '@/components/CalItemMenu.vue';
import CalOrgFormModal from '@/components/CalOrgFormModal.vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

defineProps({ branches: Array });

const page = usePage();
const { confirm } = useConfirmDelete();
const formOpen = ref(false);
const editing = ref(null);

const openCreate = () => { editing.value = null; formOpen.value = true; };
const openEdit = (item) => { editing.value = item; formOpen.value = true; };
const closeForm = () => { formOpen.value = false; editing.value = null; };

const destroy = async (id) => {
    const ok = await confirm({ title: 'Hapus cabang', message: 'Cabang yang dihapus tidak dapat dikembalikan.' });
    if (!ok) return;
    useForm({}).delete(`/app/admin/branches/${id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Cabang" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Cabang</h1>
            <p class="cal-page-copy">Kelola daftar cabang atau lokasi perusahaan Anda.</p>
        </div>
        <div class="cal-page-actions">
            <button type="button" class="cal-btn-primary" @click="openCreate">
                <Plus class="h-4 w-4" /> Cabang baru
            </button>
        </div>
    </div>

    <div v-if="branches.length" class="cal-item-list">
        <div v-for="branch in branches" :key="branch.id" class="cal-item-card">
            <div class="cal-item-card-body">
                <div class="cal-item-card-content">
                    <div class="cal-item-card-heading">
                        <span class="cal-item-card-title">{{ branch.name }}</span>
                        <span v-if="branch.code" class="cal-badge-subtle">{{ branch.code }}</span>
                    </div>
                    <div v-if="branch.address" class="cal-item-card-meta">
                        <MapPin class="h-3.5 w-3.5 shrink-0" />
                        <span>{{ branch.address }}</span>
                    </div>
                </div>
                <CalItemMenu @edit="openEdit(branch)" @delete="destroy(branch.id)" />
            </div>
        </div>
    </div>

    <div v-else class="cal-item-card">
        <div class="cal-empty">
            <MapPin class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada cabang</p>
            <p class="cal-empty-copy">Tambahkan cabang pertama untuk perusahaan Anda.</p>
        </div>
    </div>

    <CalOrgFormModal type="branch" :open="formOpen" :item="editing" @close="closeForm" />
</template>
