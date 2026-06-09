<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { BellRing, CalendarClock, Clock3, UserRound, Building2, Briefcase, Hash, CalendarDays, FileText, Mail, Phone } from '@lucide/vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';

defineOptions({ layout: EmployeeLayout });

defineProps({
    tenantName: String,
    employee: Object,
});
</script>

<template>
    <Head title="Portal Karyawan" />

    <div class="space-y-6">
        <div class="app-panel p-6 sm:p-7">
            <div class="app-page-header">
                <p class="app-kicker">Employee self-service</p>
                <h1 class="app-page-title">Selamat datang di portal karyawan {{ tenantName }}</h1>
                <p class="app-page-copy">
                    Area ini menjadi dasar untuk riwayat absensi, pengajuan cuti, dan profil karyawan pada fase berikutnya.
                </p>
            </div>
        </div>

        <div v-if="employee" class="app-panel p-6 sm:p-7">
            <div class="flex items-center gap-4 mb-6">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-neutral-100 text-neutral-600">
                    <UserRound class="h-8 w-8" />
                </div>
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-neutral-950">{{ employee.full_name }}</h2>
                    <p class="text-sm text-slate-500">{{ employee.job_title || 'Belum diatur' }}</p>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="space-y-3">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Informasi Pekerjaan</h3>
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-sm">
                            <Hash class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Kode:</span>
                            <span class="font-medium text-neutral-900">{{ employee.employee_code }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <Briefcase class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Jabatan:</span>
                            <span class="font-medium text-neutral-900">{{ employee.position_name || '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <Building2 class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Departemen:</span>
                            <span class="font-medium text-neutral-900">{{ employee.department_name || '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <Building2 class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Cabang:</span>
                            <span class="font-medium text-neutral-900">{{ employee.branch_name || '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <UserRound class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Atasan:</span>
                            <span class="font-medium text-neutral-900">{{ employee.manager_name || '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <FileText class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Status:</span>
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                {{ employee.employment_status }}
                            </span>
                            <span class="text-slate-500">({{ employee.employment_type }})</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <CalendarDays class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Tanggal Masuk:</span>
                            <span class="font-medium text-neutral-900">{{ employee.join_date || '-' }}</span>
                        </div>
                        <div v-if="employee.contract_end_date" class="flex items-center gap-2 text-sm">
                            <CalendarDays class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Kontrak Berakhir:</span>
                            <span class="font-medium text-neutral-900">{{ employee.contract_end_date }}</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-400">Informasi Personal</h3>
                    <div class="space-y-2">
                        <div class="flex items-center gap-2 text-sm">
                            <Mail class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Email:</span>
                            <span class="font-medium text-neutral-900">{{ employee.email || '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-sm">
                            <Phone class="h-4 w-4 text-slate-400" />
                            <span class="text-slate-600">Telepon:</span>
                            <span class="font-medium text-neutral-900">{{ employee.phone || '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="app-panel p-5">
            <div class="inline-flex items-center gap-2 text-sm font-semibold text-amber-700">
                <BellRing class="h-4 w-4" />
                Data karyawan belum tersedia
            </div>
            <p class="mt-2 text-sm text-slate-500">
                Akun Anda belum ditautkan ke data karyawan. Silakan hubungi administrator untuk bantuan.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <Link href="/app/employee/attendance" class="app-panel p-5 hover:shadow-md transition-shadow cursor-pointer block">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-950">
                    <Clock3 class="h-5 w-5" />
                </span>
                <h2 class="mt-4 text-base font-semibold tracking-tight text-neutral-950">Absensi</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Check-in, check-out, dan riwayat kehadiran Anda.</p>
            </Link>
            <Link href="/app/employee/leave/balance" class="app-panel p-5 hover:shadow-md transition-shadow cursor-pointer block">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-950">
                    <CalendarClock class="h-5 w-5" />
                </span>
                <h2 class="mt-4 text-base font-semibold tracking-tight text-neutral-950">Saldo Cuti</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Lihat sisa kuota cuti tahunan dan jenis cuti lainnya.</p>
            </Link>
            <Link href="/app/employee/leave/history" class="app-panel p-5 hover:shadow-md transition-shadow cursor-pointer block">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-neutral-100 text-neutral-950">
                    <UserRound class="h-5 w-5" />
                </span>
                <h2 class="mt-4 text-base font-semibold tracking-tight text-neutral-950">Pengajuan Cuti</h2>
                <p class="mt-2 text-sm leading-6 text-slate-500">Ajukan cuti dan pantau status permintaan Anda.</p>
            </Link>
        </div>

        <div class="app-panel p-5">
            <div class="inline-flex items-center gap-2 text-sm font-semibold text-neutral-950">
                <BellRing class="h-4 w-4" />
                Kenapa tampilannya dibuat lebih ringkas?
            </div>
            <p class="mt-3 text-sm leading-7 text-slate-500">
                Supaya informasi penting tetap terbaca cepat di layar mobile tanpa membuat employee bingung dengan terlalu banyak panel besar.
            </p>
        </div>
    </div>
</template>
