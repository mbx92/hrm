<script setup>
import { useForm } from '@inertiajs/vue3';
import { X } from '@lucide/vue';

defineProps({
    open: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close']);

const form = useForm({
    company_name: '',
    subdomain: '',
    admin_name: '',
    admin_email: '',
    password: '',
    password_confirmation: '',
});

const close = () => {
    form.reset();
    form.clearErrors();
    emit('close');
};

const submit = () => {
    form.post('/platform/tenants', {
        preserveScroll: true,
        onSuccess: () => close(),
    });
};
</script>

<template>
    <Teleport to="body">
        <div v-if="open" class="cal-modal-backdrop" @click="close">
            <div class="cal-form-modal" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-form-modal-header">
                    <div>
                        <h2 class="cal-form-modal-title">Perusahaan baru</h2>
                        <p class="cal-form-modal-copy">Buat perusahaan dan akun admin pertamanya.</p>
                    </div>
                    <button type="button" class="cal-icon-btn" aria-label="Tutup" @click="close">
                        <X class="h-4 w-4" />
                    </button>
                </div>

                <form class="cal-form-modal-body" @submit.prevent="submit">
                    <label class="form-control">
                        <span class="cal-form-label">Nama perusahaan</span>
                        <input v-model="form.company_name" class="cal-form-input" required />
                        <span v-if="form.errors.company_name" class="cal-form-error">{{ form.errors.company_name }}</span>
                    </label>

                    <label class="form-control">
                        <span class="cal-form-label">Subdomain</span>
                        <input v-model="form.subdomain" class="cal-form-input" placeholder="contoh: acme" required />
                        <span v-if="form.errors.subdomain" class="cal-form-error">{{ form.errors.subdomain }}</span>
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="form-control">
                            <span class="cal-form-label">Nama admin</span>
                            <input v-model="form.admin_name" class="cal-form-input" required />
                            <span v-if="form.errors.admin_name" class="cal-form-error">{{ form.errors.admin_name }}</span>
                        </label>

                        <label class="form-control">
                            <span class="cal-form-label">Email admin</span>
                            <input v-model="form.admin_email" type="email" class="cal-form-input" required />
                            <span v-if="form.errors.admin_email" class="cal-form-error">{{ form.errors.admin_email }}</span>
                        </label>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="form-control">
                            <span class="cal-form-label">Kata sandi</span>
                            <input v-model="form.password" type="password" class="cal-form-input" required />
                        </label>

                        <label class="form-control">
                            <span class="cal-form-label">Konfirmasi kata sandi</span>
                            <input v-model="form.password_confirmation" type="password" class="cal-form-input" required />
                            <span v-if="form.errors.password" class="cal-form-error">{{ form.errors.password }}</span>
                        </label>
                    </div>

                    <div class="cal-form-modal-footer">
                        <button type="button" class="cal-btn-secondary" @click="close">Batal</button>
                        <button type="submit" class="cal-btn-primary" :disabled="form.processing">
                            Buat perusahaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>
