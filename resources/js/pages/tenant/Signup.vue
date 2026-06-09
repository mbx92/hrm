<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowRight, BadgeCheck, Building2, CreditCard } from '@lucide/vue';

const form = useForm({
    company_name: '',
    subdomain: '',
    admin_name: '',
    admin_email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => form.post('/signup');
</script>

<template>
    <Head title="Daftar" />

    <div class="app-auth-page">
        <div class="app-frame">
            <div class="grid min-h-[calc(100vh-2rem)] items-center gap-8 lg:grid-cols-[minmax(0,0.88fr)_500px]">
                <div class="space-y-5">
                    <Link href="/" class="inline-flex items-center gap-3 text-sm font-semibold tracking-tight text-neutral-950">
                        <span class="app-icon-chip">
                            <Building2 class="h-5 w-5" />
                        </span>
                        <span>
                            HR Management
                            <span class="block text-xs font-normal text-slate-500">Platform HR modern</span>
                        </span>
                    </Link>

                    <p class="app-kicker">
                        <BadgeCheck class="h-3.5 w-3.5" />
                        Daftar Perusahaan
                    </p>
                    <h1 class="app-display max-w-2xl text-4xl md:text-5xl">
                        Daftarkan perusahaan Anda dalam hitungan menit.
                    </h1>
                    <p class="app-page-copy max-w-xl">
                        Setelah mendaftar, akun Anda akan langsung aktif dan bisa digunakan
                        untuk mengelola tim dan karyawan.
                    </p>

                    <div class="grid gap-2.5 sm:max-w-xl">
                        <div class="app-auth-list-item">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-neutral-950">
                                    <Building2 class="h-4 w-4" />
                                </span>
                                <div>
                                    <h2 class="text-sm font-semibold text-neutral-950">Langsung bisa digunakan</h2>
                                    <p class="mt-1 text-sm leading-6 text-slate-500">Akun admin langsung aktif. Atur perusahaan dan kelola karyawan tanpa menunggu lama.</p>
                                </div>
                            </div>
                        </div>

                        <div class="app-auth-list-item">
                            <div class="flex items-start gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-neutral-950">
                                    <CreditCard class="h-4 w-4" />
                                </span>
                                <div>
                                    <h2 class="text-sm font-semibold text-neutral-950">Pilih paket sesuai kebutuhan</h2>
                                    <p class="mt-1 text-sm leading-6 text-slate-500">Masuk dulu, lalu pilih paket yang paling cocok untuk perusahaan Anda.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="app-auth-card">
                    <div class="mb-5">
                        <div>
                            <p class="app-kicker">Daftar</p>
                            <h2 class="mt-4 text-2xl font-semibold tracking-tight text-neutral-950">Daftar perusahaan</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-500">Isi data perusahaan dan admin.</p>
                        </div>
                    </div>

                    <form class="grid gap-3.5" @submit.prevent="submit">
                        <label class="form-control">
                            <span class="mb-2 text-sm font-medium text-neutral-950">Nama Perusahaan</span>
                            <input v-model="form.company_name" class="app-input" required />
                            <span v-if="form.errors.company_name" class="mt-2 text-xs text-red-500">{{ form.errors.company_name }}</span>
                        </label>

                        <label class="form-control">
                            <span class="mb-2 text-sm font-medium text-neutral-950">Subdomain</span>
                            <input v-model="form.subdomain" class="app-input" placeholder="contoh: acme" required />
                            <span v-if="form.errors.subdomain" class="mt-2 text-xs text-red-500">{{ form.errors.subdomain }}</span>
                        </label>

                        <div class="grid gap-4 md:grid-cols-2">
                            <label class="form-control">
                                <span class="mb-2 text-sm font-medium text-neutral-950">Nama Admin</span>
                                <input v-model="form.admin_name" class="app-input" required />
                            </label>

                            <label class="form-control">
                                <span class="mb-2 text-sm font-medium text-neutral-950">Email Admin</span>
                                <input v-model="form.admin_email" type="email" class="app-input" required />
                                <span v-if="form.errors.admin_email" class="mt-2 text-xs text-red-500">{{ form.errors.admin_email }}</span>
                            </label>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <label class="form-control">
                                <span class="mb-2 text-sm font-medium text-neutral-950">Kata sandi</span>
                                <input v-model="form.password" type="password" class="app-input" required />
                            </label>

                            <label class="form-control">
                                <span class="mb-2 text-sm font-medium text-neutral-950">Konfirmasi kata sandi</span>
                                <input v-model="form.password_confirmation" type="password" class="app-input" required />
                                <span v-if="form.errors.password" class="mt-2 text-xs text-red-500">{{ form.errors.password }}</span>
                            </label>
                        </div>

                        <button class="app-black-button mt-1 w-full" :disabled="form.processing">
                            Daftar sekarang
                            <ArrowRight class="h-4 w-4" />
                        </button>
                    </form>

                    <div class="mt-6 border-t border-slate-200 pt-4">
                        <Link href="/login" class="text-sm text-slate-500 transition hover:text-neutral-950">
                            Sudah punya akun? Masuk di sini
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
