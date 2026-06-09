<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, BadgeCheck, Building2, CalendarCheck, CalendarDays, Clock3, LayoutDashboard, UsersRound, Video } from '@lucide/vue';

const page = usePage();

const featureCards = [
    {
        title: 'Absensi & Cuti',
        description: 'Pantau kehadiran, ajukan cuti, dan kelola izin karyawan dengan alur yang sederhana.',
        icon: CalendarCheck,
    },
    {
        title: 'Manajemen Perusahaan',
        description: 'Atur data perusahaan, kelola tim, dan siapkan fondasi HR yang rapi.',
        icon: Building2,
    },
    {
        title: 'Portal Karyawan',
        description: 'Karyawan bisa kelola absensi, cuti, dan profil sendiri dengan mudah.',
        icon: UsersRound,
    },
];
</script>

<template>
    <Head title="Beranda" />

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="app-frame flex min-h-screen flex-col">
            <div class="app-topbar flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="app-icon-chip">
                        <Building2 class="h-5 w-5" />
                    </span>
                    <div>
                        <div class="text-base font-semibold tracking-tight text-neutral-950">{{ page.props.name }}</div>
                        <div class="text-sm text-slate-500">Platform HR modern</div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <Link href="/login" class="app-ghost-button">Masuk</Link>
                    <Link href="/signup" class="app-black-button">Daftar</Link>
                </div>
            </div>

            <div class="app-hero-grid flex-1">
                <div>
                    <p class="app-kicker">
                        <BadgeCheck class="h-3.5 w-3.5" />
                        Kelola HR Lebih Mudah
                    </p>
                    <h1 class="app-display mt-6 max-w-4xl">
                        HR yang bersih, rapi, dan mudah dipakai sejak hari pertama.
                    </h1>
                    <p class="app-page-copy mt-6">
                        Semua kebutuhan HR dalam satu tempat — data karyawan, manajemen perusahaan,
                        dan portal karyawan dengan tampilan yang bersih dan mudah digunakan.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <Link href="/signup" class="app-black-button">
                            Mulai daftar
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <Link href="/login" class="app-ghost-button">Masuk ke dashboard</Link>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-3">
                        <div
                            v-for="card in featureCards"
                            :key="card.title"
                            class="app-panel p-5"
                        >
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl border border-slate-200 bg-white text-neutral-950">
                                <component :is="card.icon" class="h-4 w-4" />
                            </span>
                            <h2 class="mt-4 text-base font-semibold tracking-tight text-neutral-950">{{ card.title }}</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-500">{{ card.description }}</p>
                        </div>
                    </div>
                </div>

                <div class="app-calendar-mock">
                    <div class="app-page-header">
                        <p class="app-kicker">Lihat Lebih Dulu</p>
                        <h2 class="text-2xl font-semibold tracking-tight text-neutral-950">Tampilan yang bersih dan nyaman dipakai</h2>
                        <p class="text-sm leading-7 text-slate-500">
                            Desain minimalis dengan fokus pada informasi utama, tanpa gangguan visual yang tidak perlu.
                        </p>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="app-panel-soft p-5">
                            <div class="flex items-start justify-between">
                                <div>
                                    <p class="text-sm font-semibold text-neutral-950">Demo HR</p>
                                    <p class="mt-1 text-sm text-slate-500">Tur singkat untuk admin perusahaan</p>
                                </div>
                                <LayoutDashboard class="h-5 w-5 text-slate-400" />
                            </div>

                            <div class="mt-5 flex items-center gap-2 text-sm text-slate-500">
                                <Video class="h-4 w-4" />
                                Cal Video
                            </div>

                            <div class="mt-4 grid grid-cols-3 gap-2">
                                <div class="app-time-pill text-center">15m</div>
                                <div class="app-time-pill text-center">30m</div>
                                <div class="app-time-pill text-center">45m</div>
                            </div>

                            <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-4">
                                <div class="flex items-center justify-between">
                                    <div class="inline-flex items-center gap-2 text-sm font-medium text-neutral-950">
                                        <CalendarDays class="h-4 w-4 text-slate-400" />
                                        Mei 2026
                                    </div>
                                    <span class="text-xs uppercase tracking-[0.18em] text-slate-400">Asia/Jakarta</span>
                                </div>

                                <div class="mt-4 grid grid-cols-7 gap-2 text-center text-xs text-slate-400">
                                    <span>Min</span>
                                    <span>Sen</span>
                                    <span>Sel</span>
                                    <span>Rab</span>
                                    <span>Kam</span>
                                    <span>Jum</span>
                                    <span>Sab</span>
                                </div>
                                <div class="mt-3 grid grid-cols-7 gap-2 text-center text-sm">
                                    <span class="rounded-xl py-2 text-slate-400">11</span>
                                    <span class="rounded-xl py-2 text-slate-400">12</span>
                                    <span class="rounded-xl py-2 text-slate-400">13</span>
                                    <span class="app-active-cell">14</span>
                                    <span class="rounded-xl py-2 text-slate-600">15</span>
                                    <span class="rounded-xl py-2 text-slate-600">16</span>
                                    <span class="rounded-xl py-2 text-slate-600">17</span>
                                </div>
                            </div>
                        </div>

                        <div class="app-page-grid">
                            <div class="app-muted-card">
                                <div class="inline-flex items-center gap-2 text-sm font-medium text-neutral-950">
                                    <Clock3 class="h-4 w-4 text-slate-400" />
                                    Tagihan
                                </div>
                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    Upload bukti pembayaran dengan mudah dan rapi.
                                </p>
                            </div>

                            <div class="app-muted-card">
                                <p class="text-sm font-medium text-neutral-950">Fitur Selanjutnya</p>
                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    Direktori karyawan, absensi, dan cuti dengan alur yang konsisten.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
