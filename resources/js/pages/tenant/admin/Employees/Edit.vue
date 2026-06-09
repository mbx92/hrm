<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import TenantAdminLayout from '@/layouts/TenantAdminLayout.vue';

defineOptions({ layout: TenantAdminLayout });

const props = defineProps({
    employee: Object,
    formOptions: Object,
});

const page = usePage();

const form = useForm({
    employee_code: props.employee.employee_code,
    full_name: props.employee.full_name,
    email: props.employee.email ?? '',
    phone: props.employee.phone ?? '',
    job_title: props.employee.job_title ?? '',
    employment_status: props.employee.employment_status,
    employment_type: props.employee.employment_type,
    join_date: props.employee.join_date ?? '',
    contract_end_date: props.employee.contract_end_date ?? '',
    branch_id: props.employee.branch_id ?? null,
    department_id: props.employee.department_id ?? null,
    position_id: props.employee.position_id ?? null,
    manager_id: props.employee.manager_id ?? null,
});

const submit = () => form.patch(`/app/admin/employees/${props.employee.id}`);
</script>

<template>
    <Head :title="`Edit ${employee.full_name}`" />

    <div v-if="page.props.flash.success" class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ page.props.flash.success }}</div>

    <div class="flex items-center gap-3 mb-8">
        <Link :href="`/app/admin/employees/${employee.id}`" class="cal-icon-btn" aria-label="Kembali"><ArrowLeft class="h-4 w-4" /></Link>
        <div>
            <h1 class="cal-page-title">Edit {{ employee.full_name }}</h1>
            <p class="cal-page-copy">{{ employee.employee_code }}</p>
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
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Telepon</span>
                    <input v-model="form.phone" class="cal-form-input" />
                </label>
            </div>
        </div>

        <div class="border-t border-b px-5 py-4" style="border-color: var(--app-hairline)"><h2 class="text-sm font-semibold" style="color: var(--app-ink)">Pekerjaan</h2></div>
        <div class="px-5 py-4 space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="form-control">
                    <span class="cal-form-label">Jabatan</span>
                    <input v-model="form.job_title" class="cal-form-input" />
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Status kerja <span class="text-red-500">*</span></span>
                    <select v-model="form.employment_status" class="cal-form-input" required>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                        <option value="on_leave">Cuti</option>
                        <option value="terminated">Berhenti</option>
                    </select>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Tipe kerja <span class="text-red-500">*</span></span>
                    <select v-model="form.employment_type" class="cal-form-input" required>
                        <option value="permanent">Tetap</option>
                        <option value="contract">Kontrak</option>
                        <option value="intern">Magang</option>
                        <option value="freelance">Freelance</option>
                    </select>
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Tanggal masuk</span>
                    <input v-model="form.join_date" type="date" class="cal-form-input" />
                </label>
                <label class="form-control">
                    <span class="cal-form-label">Kontrak berakhir</span>
                    <input v-model="form.contract_end_date" type="date" class="cal-form-input" />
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
            <Link :href="`/app/admin/employees/${employee.id}`" class="cal-btn-secondary">Batal</Link>
            <button type="submit" class="cal-btn-primary" :disabled="form.processing">Simpan perubahan</button>
        </div>
    </form>
</template>
