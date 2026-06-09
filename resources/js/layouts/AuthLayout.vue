<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Building2, CircleCheckBig } from '@lucide/vue';

const page = usePage();
</script>

<template>
    <Head />

    <div class="app-auth-page">
        <div class="app-frame">
            <div class="app-auth-grid">
                <div class="app-auth-side">
                    <div class="max-w-xl">
                        <Link href="/" class="flex items-center gap-3 text-sm font-semibold tracking-tight text-neutral-950">
                            <span class="app-icon-chip">
                                <Building2 class="h-5 w-5" />
                            </span>
                            <span>
                                {{ page.props.name }}
                                <span class="block text-xs font-normal text-slate-500">Platform HR modern</span>
                            </span>
                        </Link>

                        <div class="mt-12 app-page-header">
                            <p class="app-kicker">
                                <CircleCheckBig class="h-3.5 w-3.5" />
                                HR Modern Indonesia
                            </p>
                            <h1 class="app-display mt-5">
                                Kelola tim Anda dengan lebih mudah dan efisien.
                            </h1>
                            <p class="app-page-copy">
                                Satu tempat untuk semua kebutuhan HR — dari data karyawan, absensi,
                                hingga penggajian. Dirancang khusus untuk perusahaan di Indonesia.
                            </p>
                        </div>

                    </div>
                </div>

                <div class="mx-auto w-full max-w-md">
                    <div class="mb-5 lg:hidden">
                        <Link href="/" class="flex items-center gap-3 text-sm font-semibold tracking-tight text-neutral-950">
                            <span class="app-icon-chip h-10 w-10">
                                <Building2 class="h-4 w-4" />
                            </span>
                            <span>
                                {{ page.props.name }}
                                <span class="block text-xs font-normal text-slate-500">Platform HR modern</span>
                            </span>
                        </Link>
                    </div>

                    <div class="app-auth-card">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
