<script setup>
import { useForm } from '@inertiajs/vue3';
import { X } from '@lucide/vue';

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    plan: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close']);

const isEditing = !!props.plan;

const form = useForm({
    code: props.plan?.code ?? '',
    name: props.plan?.name ?? '',
    description: props.plan?.description ?? '',
    monthly_price: props.plan?.monthly_price ?? 0,
    annual_price: props.plan?.annual_price ?? '',
    employee_limit: props.plan?.employee_limit ?? '',
    feature_flags: props.plan?.feature_flags?.join(', ') ?? '',
    is_active: props.plan?.is_active ?? true,
});

const close = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

const submit = () => {
    const payload = {
        ...form.data(),
        feature_flags: form.feature_flags
            ? form.feature_flags.split(',').map((f) => f.trim()).filter(Boolean)
            : [],
        annual_price: form.annual_price === '' ? null : Number(form.annual_price),
        employee_limit: form.employee_limit === '' ? null : Number(form.employee_limit),
        monthly_price: Number(form.monthly_price),
        is_active: form.is_active,
    };

    if (isEditing) {
        form.patch(`/platform/plans/${props.plan.id}`, {
            data: payload,
            preserveScroll: true,
            onSuccess: () => close(),
        });
    } else {
        form.post('/platform/plans', {
            data: payload,
            preserveScroll: true,
            onSuccess: () => close(),
        });
    }
};
</script>

<template>
    <Teleport to="body">
        <div v-if="open" class="cal-modal-backdrop" @click="close">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">{{ isEditing ? 'Edit paket' : 'Paket baru' }}</h2>
                        <p class="cal-form-modal-copy">{{ isEditing ? 'Perbarui detail paket langganan.' : 'Buat paket langganan baru untuk tenant.' }}</p>
                    </div>
                    <button type="button" class="cal-icon-btn" aria-label="Tutup" @click="close">
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <form class="cal-form-modal-body" @submit.prevent="submit">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="form-control">
                            <span class="cal-form-label">Kode</span>
                            <input v-model="form.code" class="cal-form-input" placeholder="contoh: basic" required />
                            <span v-if="form.errors.code" class="cal-form-error">{{ form.errors.code }}</span>
                        </label>

                        <label class="form-control">
                            <span class="cal-form-label">Nama paket</span>
                            <input v-model="form.name" class="cal-form-input" placeholder="contoh: Basic" required />
                            <span v-if="form.errors.name" class="cal-form-error">{{ form.errors.name }}</span>
                        </label>
                    </div>

                    <label class="form-control">
                        <span class="cal-form-label">Deskripsi</span>
                        <textarea v-model="form.description" class="cal-form-input h-20 resize-none" placeholder="Deskripsi singkat paket ini"></textarea>
                        <span v-if="form.errors.description" class="cal-form-error">{{ form.errors.description }}</span>
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="form-control">
                            <span class="cal-form-label">Harga bulanan (Rp)</span>
                            <input v-model="form.monthly_price" type="number" min="0" class="cal-form-input" placeholder="0" required />
                            <span v-if="form.errors.monthly_price" class="cal-form-error">{{ form.errors.monthly_price }}</span>
                        </label>

                        <label class="form-control">
                            <span class="cal-form-label">Harga tahunan (Rp)</span>
                            <input v-model="form.annual_price" type="number" min="0" class="cal-form-input" placeholder="Opsional" />
                            <span v-if="form.errors.annual_price" class="cal-form-error">{{ form.errors.annual_price }}</span>
                        </label>
                    </div>

                    <label class="form-control">
                        <span class="cal-form-label">Batas karyawan</span>
                        <input v-model="form.employee_limit" type="number" min="1" class="cal-form-input" placeholder="Opsional" />
                        <span v-if="form.errors.employee_limit" class="cal-form-error">{{ form.errors.employee_limit }}</span>
                    </label>

                    <label class="form-control">
                        <span class="cal-form-label">Fitur (pisahkan dengan koma)</span>
                        <input v-model="form.feature_flags" class="cal-form-input" placeholder="contoh: attendance, leave, billing" />
                        <span v-if="form.errors.feature_flags" class="cal-form-error">{{ form.errors.feature_flags }}</span>
                    </label>

                    <label class="flex items-center gap-3">
                        <input v-model="form.is_active" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-gray-950 focus:ring-gray-950" />
                        <span class="text-sm font-medium" style="color: var(--app-ink)">Paket aktif</span>
                    </label>

                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="close">Batal</button>
                        <button type="submit" class="cal-btn-primary" :disabled="form.processing">
                            {{ isEditing ? 'Simpan' : 'Buat paket' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
