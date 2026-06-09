<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Building2 } from '@lucide/vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    companyName: String,
    locale: String,
    timezone: String,
    profile: {
        type: Object,
        default: null,
    },
    timezones: Array,
});

const page = usePage();

const form = useForm({
    company_name: props.companyName,
    address: props.profile?.address ?? '',
    phone: props.profile?.phone ?? '',
    email: props.profile?.email ?? '',
    website: props.profile?.website ?? '',
    tax_id: props.profile?.tax_id ?? '',
    industry: props.profile?.industry ?? '',
    company_size: props.profile?.company_size ?? '',
    locale: props.locale,
    timezone: props.timezone,
});

const submit = () => {
    form.patch('/app/admin/company-profile', {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Profil Perusahaan" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        {{ page.props.flash.success }}
    </div>

    <div class="cal-page-header">
        <div>
            <h1 class="cal-page-title">Profil Perusahaan</h1>
            <p class="cal-page-copy">Kelola informasi perusahaan, preferensi bahasa, dan zona waktu.</p>
        </div>
    </div>

    <form class="cal-item-card" @submit.prevent="submit">
        <div class="px-5 py-4">
            <h2 class="flex items-center gap-2 text-sm font-semibold tracking-tight" style="color: var(--app-ink)">
                <Building2 class="h-4 w-4" />
                Informasi dasar
            </h2>
            <p class="mt-1 text-sm" style="color: var(--app-muted)">
                Data perusahaan ditampilkan di seluruh aplikasi untuk karyawan Anda.
            </p>
        </div>

        <div class="border-t px-5 py-4 space-y-4" style="border-color: var(--app-hairline)">
            <label class="form-control">
                <span class="cal-form-label">Nama perusahaan <span class="text-red-500">*</span></span>
                <input v-model="form.company_name" class="cal-form-input" required />
                <span v-if="form.errors.company_name" class="cal-form-error">{{ form.errors.company_name }}</span>
            </label>

            <label class="form-control">
                <span class="cal-form-label">Alamat</span>
                <textarea v-model="form.address" class="cal-form-input h-20 resize-none" placeholder="Alamat lengkap perusahaan"></textarea>
                <span v-if="form.errors.address" class="cal-form-error">{{ form.errors.address }}</span>
            </label>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Telepon</span>
                    <input v-model="form.phone" class="cal-form-input" placeholder="+62" />
                    <span v-if="form.errors.phone" class="cal-form-error">{{ form.errors.phone }}</span>
                </label>

                <label class="form-control">
                    <span class="cal-form-label">Email perusahaan</span>
                    <input v-model="form.email" type="email" class="cal-form-input" placeholder="info@perusahaan.com" />
                    <span v-if="form.errors.email" class="cal-form-error">{{ form.errors.email }}</span>
                </label>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Website</span>
                    <input v-model="form.website" class="cal-form-input" placeholder="https://" />
                    <span v-if="form.errors.website" class="cal-form-error">{{ form.errors.website }}</span>
                </label>

                <label class="form-control">
                    <span class="cal-form-label">NPWP</span>
                    <input v-model="form.tax_id" class="cal-form-input" placeholder="00.000.000.0-000.000" />
                    <span v-if="form.errors.tax_id" class="cal-form-error">{{ form.errors.tax_id }}</span>
                </label>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Industri</span>
                    <input v-model="form.industry" class="cal-form-input" placeholder="Teknologi, Manufaktur, dll." />
                    <span v-if="form.errors.industry" class="cal-form-error">{{ form.errors.industry }}</span>
                </label>

                <label class="form-control">
                    <span class="cal-form-label">Ukuran perusahaan</span>
                    <select v-model="form.company_size" class="cal-form-input">
                        <option value="">Pilih</option>
                        <option value="1-10">1-10 karyawan</option>
                        <option value="11-50">11-50 karyawan</option>
                        <option value="51-200">51-200 karyawan</option>
                        <option value="201-500">201-500 karyawan</option>
                        <option value="501+">501+ karyawan</option>
                    </select>
                    <span v-if="form.errors.company_size" class="cal-form-error">{{ form.errors.company_size }}</span>
                </label>
            </div>
        </div>

        <div class="border-t px-5 py-4" style="border-color: var(--app-hairline)">
            <h2 class="text-sm font-semibold tracking-tight" style="color: var(--app-ink)">
                Preferensi
            </h2>
            <p class="mt-1 text-sm" style="color: var(--app-muted)">
                Pengaturan bahasa dan zona waktu memengaruhi tampilan tanggal, jam, dan format di seluruh aplikasi.
            </p>
        </div>

        <div class="border-t px-5 py-4 space-y-4" style="border-color: var(--app-hairline)">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Bahasa <span class="text-red-500">*</span></span>
                    <select v-model="form.locale" class="cal-form-input" required>
                        <option value="id">Bahasa Indonesia</option>
                        <option value="en">English</option>
                    </select>
                    <span v-if="form.errors.locale" class="cal-form-error">{{ form.errors.locale }}</span>
                </label>

                <label class="form-control">
                    <span class="cal-form-label">Zona waktu <span class="text-red-500">*</span></span>
                    <select v-model="form.timezone" class="cal-form-input" required>
                        <option v-for="tz in timezones" :key="tz.value" :value="tz.value">
                            {{ tz.label }}
                        </option>
                    </select>
                    <span v-if="form.errors.timezone" class="cal-form-error">{{ form.errors.timezone }}</span>
                </label>
            </div>
        </div>

        <div class="border-t px-5 py-4 flex justify-end gap-2" style="border-color: var(--app-hairline)">
            <button type="submit" class="cal-btn-primary" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : 'Simpan perubahan' }}
            </button>
        </div>
    </form>
</template>
