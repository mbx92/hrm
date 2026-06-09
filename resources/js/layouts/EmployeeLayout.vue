<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Building2, CircleUserRound, LogOut, LayoutDashboard, Clock3, Wallet, FileText } from '@lucide/vue';

const page = usePage();

const logout = () => router.post('/logout');

const isActive = (href) => page.url === href || page.url.startsWith(href + '/');

const navItems = [
    { label: 'Dashboard', href: '/app/employee/dashboard', icon: LayoutDashboard },
    { label: 'Absensi', href: '/app/employee/attendance', icon: Clock3 },
    { label: 'Saldo Cuti', href: '/app/employee/leave/balance', icon: Wallet },
    { label: 'Pengajuan Cuti', href: '/app/employee/leave/history', icon: FileText },
];
</script>

<template>
    <Head />

    <div class="app-shell">
        <div class="app-frame max-w-6xl space-y-6">
            <header class="app-panel px-5 py-4 sm:px-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center gap-3">
                        <div class="app-icon-chip">
                            <Building2 class="h-5 w-5" />
                        </div>
                        <div>
                            <Link href="/app/employee/dashboard" class="text-base font-semibold tracking-tight text-neutral-950">
                                {{ page.props.tenant?.name || page.props.name }}
                            </Link>
                            <p class="text-sm text-slate-500">Employee self-service yang cepat, mobile-first, dan rapi.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="flex items-center gap-3 rounded-full border border-slate-200 bg-white px-4 py-2">
                            <CircleUserRound class="h-4 w-4 text-slate-400" />
                            <span class="hidden text-sm text-slate-500 sm:inline">{{ page.props.auth.user?.name }}</span>
                            <button class="text-sm font-medium text-neutral-950" @click="logout">
                                <span class="inline-flex items-center gap-2">
                                    <LogOut class="h-4 w-4" />
                                    Keluar
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Sub Navigation -->
            <nav class="flex gap-1 overflow-x-auto rounded-lg border bg-white p-1" style="border-color: var(--app-hairline)">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    class="inline-flex items-center gap-1.5 rounded-md px-3 py-2 text-sm font-medium transition-colors whitespace-nowrap"
                    :class="isActive(item.href) ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50'"
                >
                    <component :is="item.icon" class="h-4 w-4" />
                    {{ item.label }}
                </Link>
            </nav>

            <main>
                <slot />
            </main>
        </div>
    </div>
</template>
