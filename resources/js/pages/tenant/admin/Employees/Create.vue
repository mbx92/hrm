<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    formOptions: Object,
});

const page = usePage();

const form = useForm({
    employee_code: '',
    full_name: '',
    email: '',
    phone: '',
    job_title: '',
    employment_status: 'active',
    employment_type: 'permanent',
    join_date: '',
    contract_end_date: '',
    branch_id: null,
    department_id: null,
    position_id: null,
    manager_id: null,
});

const submit = () => form.post('/app/admin/employees');
</script>

<template>
    <Head title="Tambah Karyawan" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>

    <div class="flex items-center gap-3 mb-8">
        <Link href="/app/admin/employees" class="cal-icon-btn" aria-label="Kembali"><ArrowLeft class="h-4 w-4" /></Link>
        <div>
            <h1 class="cal-page-title">Tambah Karyawan</h1>
            <p class="cal-page-copy">Isi data karyawan baru untuk perusahaan Anda.</p>
        </div>
    </div>

    <form class="cal-item-card" @submit.prevent="submit">
        <div class="border-b px-5 py-4" style="border-color: var(--app-hairline)"><h2 class="text-sm font-semibold" style="color: var(--app-ink)">Data dasar</h2></div>
        <div class="px-5 py-4 space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Kode karyawan <span class="text-red-500">*</span></span>
                    <input v-model="form.employee_code" class="cal-form-input" required />
                    <span v-if="form.errors.employee_code" class="cal-form-error">{{ form.errors.employee_code }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Nama lengkap <span class="text-red-500">*</span></span>
                    <input v-model="form.full_name" class="cal-form-input" required />
                    <span v-if="form.errors.full_name" class="cal-form-error">{{ form.errors.full_name }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Email</span>
                    <input v-model="form.email" type="email" class="cal-form-input" />
                    <span v-if="form.errors.email" class="cal-form-error">{{ form.errors.email }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Telepon</span>
                    <input v-model="form.phone" class="cal-form-input" />
                    <span v-if="form.errors.phone" class="cal-form-error">{{ form.errors.phone }}</span>
                </label>
            </div>
        </div>

        <div class="border-t border-b px-5 py-4" style="border-color: var(--app-hairline)"><h2 class="text-sm font-semibold" style="color: var(--app-ink)">Pekerjaan</h2></div>
        <div class="px-5 py-4 space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Jabatan</span>
                    <input v-model="form.job_title" class="cal-form-input" />
                    <span v-if="form.errors.job_title" class="cal-form-error">{{ form.errors.job_title }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Status kerja <span class="text-red-500">*</span></span>
                    <select v-model="form.employment_status" class="cal-form-input" required>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                        <option value="on_leave">Cuti</option>
                        <option value="terminated">Berhenti</option>
                    </select>
                    <span v-if="form.errors.employment_status" class="cal-form-error">{{ form.errors.employment_status }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Tipe kerja <span class="text-red-500">*</span></span>
                    <select v-model="form.employment_type" class="cal-form-input" required>
                        <option value="permanent">Tetap</option>
                        <option value="contract">Kontrak</option>
                        <option value="intern">Magang</option>
                        <option value="freelance">Freelance</option>
                    </select>
                    <span v-if="form.errors.employment_type" class="cal-form-error">{{ form.errors.employment_type }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Tanggal masuk</span>
                    <input v-model="form.join_date" type="date" class="cal-form-input" />
                    <span v-if="form.errors.join_date" class="cal-form-error">{{ form.errors.join_date }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Kontrak berakhir</span>
                    <input v-model="form.contract_end_date" type="date" class="cal-form-input" />
                    <span v-if="form.errors.contract_end_date" class="cal-form-error">{{ form.errors.contract_end_date }}</span>
                </label>
            </div>
        </div>

        <div class="border-t border-b px-5 py-4" style="border-color: var(--app-hairline)"><h2 class="text-sm font-semibold" style="color: var(--app-ink)">Organisasi</h2></div>
        <div class="px-5 py-4 space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Cabang</span>
                    <select v-model="form.branch_id" class="cal-form-input">
                        <option :value="null">Pilih cabang</option>
                        <option v-for="b in formOptions.branches" :key="b.id" :value="b.id">{{ b.name }}</option>
                    </select>
                    <span v-if="form.errors.branch_id" class="cal-form-error">{{ form.errors.branch_id }}</span>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Departemen</span>
                    <select v-model="form.department_id" class="cal-form-input">
                        <option :value="null">Pilih departemen</option>
                        <option v-for="d in formOptions.departments" :key="d.id" :value="d.id">{{ d.name }}</option>
                    </select>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Jabatan</span>
                    <select v-model="form.position_id" class="cal-form-input">
                        <option :value="null">Pilih jabatan</option>
                        <option v-for="p in formOptions.positions" :key="p.id" :value="p.id">{{ p.name }}</option>
                    </select>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Manajer</span>
                    <select v-model="form.manager_id" class="cal-form-input">
                        <option :value="null">Tidak ada</option>
                        <option v-for="m in formOptions.managers" :key="m.id" :value="m.id">{{ m.full_name }} ({{ m.employee_code }})</option>
                    </select>
                </label>
            </div>
        </div>

        <div class="border-t px-5 py-4 flex justify-end gap-2" style="border-color: var(--app-hairline)">
            <Link href="/app/admin/employees" class="cal-btn-secondary">Batal</Link>
            <button type="submit" class="cal-btn-primary" :disabled="form.processing">Simpan karyawan</button>
        </div>
    </form>
</template>
