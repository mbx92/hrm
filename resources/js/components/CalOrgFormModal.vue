<script setup>
import { useForm } from '@inertiajs/vue3';
import { X } from '@lucide/vue';

const props = defineProps({
    open: { type: Boolean, default: false },
    type: { type: String, required: true },
    item: { type: Object, default: null },
});

const emit = defineEmits(['close']);

const isEditing = !!props.item;

const titles = {
    branch: { create: 'Cabang baru', edit: 'Edit cabang', desc: 'Buat cabang baru untuk perusahaan Anda.', descEdit: 'Perbarui data cabang.' },
    department: { create: 'Departemen baru', edit: 'Edit departemen', desc: 'Buat departemen baru untuk perusahaan Anda.', descEdit: 'Perbarui data departemen.' },
    position: { create: 'Jabatan baru', edit: 'Edit jabatan', desc: 'Buat jabatan baru untuk perusahaan Anda.', descEdit: 'Perbarui data jabatan.' },
};

const isBranch = props.type === 'branch';
const isDepartment = props.type === 'department';
const isPosition = props.type === 'position';

const form = useForm({
    name: props.item?.name ?? '',
    code: props.item?.code ?? '',
    address: props.item?.address ?? '',
    description: props.item?.description ?? '',
    is_active: props.item?.is_active ?? true,
});

const close = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

const url = () => {
    const base = `/app/admin/${props.type}s`;
    return isEditing ? `${base}/${props.item.id}` : base;
};

const submit = () => {
    const payload = {
        name: form.name,
        code: form.code || null,
    };

    if (isBranch) payload.address = form.address || null;
    if (isDepartment) payload.description = form.description || null;
    if (isDepartment || isPosition) payload.is_active = form.is_active;

    if (isEditing) {
        form.patch(url(), { data: payload, preserveScroll: true, onSuccess: () => close() });
    } else {
        form.post(url(), { data: payload, preserveScroll: true, onSuccess: () => close() });
    }
};
</script>

<template>
    <Teleport to="body">
        <div v-if="open" class="cal-modal-backdrop" @click="close">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">{{ isEditing ? titles[type].edit : titles[type].create }}</h2>
                        <p class="cal-form-modal-copy">{{ isEditing ? titles[type].descEdit : titles[type].desc }}</p>
                    </div>
                    <button type="button" class="cal-icon-btn" aria-label="Tutup" @click="close">
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <form class="cal-form-modal-body" @submit.prevent="submit">
                    <div class="grid gap-4" :class="isPosition ? '' : 'sm:grid-cols-2'">
                        <label class="form-control">
                            <span class="cal-form-label">Nama <span class="text-red-500">*</span></span>
                            <input v-model="form.name" class="cal-form-input" required />
                            <span v-if="form.errors.name" class="cal-form-error">{{ form.errors.name }}</span>
                        </label>

                        <label v-if="!isPosition" class="form-control">
                            <span class="cal-form-label">Kode</span>
                            <input v-model="form.code" class="cal-form-input" placeholder="Opsional" />
                            <span v-if="form.errors.code" class="cal-form-error">{{ form.errors.code }}</span>
                        </label>
                    </div>

                    <label v-if="isPosition" class="form-control">
                        <span class="cal-form-label">Kode</span>
                        <input v-model="form.code" class="cal-form-input" placeholder="Opsional" />
                        <span v-if="form.errors.code" class="cal-form-error">{{ form.errors.code }}</span>
                    </label>

                    <label v-if="isBranch" class="form-control">
                        <span class="cal-form-label">Alamat</span>
                        <textarea v-model="form.address" class="cal-form-input h-20 resize-none" placeholder="Alamat cabang"></textarea>
                        <span v-if="form.errors.address" class="cal-form-error">{{ form.errors.address }}</span>
                    </label>

                    <label v-if="isDepartment" class="form-control">
                        <span class="cal-form-label">Deskripsi</span>
                        <textarea v-model="form.description" class="cal-form-input h-20 resize-none" placeholder="Deskripsi departemen"></textarea>
                        <span v-if="form.errors.description" class="cal-form-error">{{ form.errors.description }}</span>
                    </label>

                    <label v-if="isDepartment || isPosition" class="flex items-center gap-3">
                        <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-gray-950 focus:ring-gray-950" />
                        <span class="text-sm font-medium" style="color: var(--app-ink)">Status aktif</span>
                    </label>

                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="close">Batal</button>
                        <button type="submit" class="cal-btn-primary" :disabled="form.processing">
                            {{ isEditing ? 'Simpan' : 'Buat' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
