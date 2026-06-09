<script setup>
import { Boxes, LayoutGrid, Users2 } from '@lucide/vue';
import CalDashboardLayout from '@/layouts/CalDashboardLayout.vue';

const navItems = [
    { label: 'Ringkasan', href: '/platform/dashboard', icon: LayoutGrid },
    { label: 'Perusahaan', href: '/platform/tenants', icon: Users2 },
    { label: 'Paket', href: '/platform/plans', icon: Boxes },
];
</script>

<template>
    <CalDashboardLayout :nav-items="navItems" :can-create-tenant="true">
        <slot />
    </CalDashboardLayout>
</template>
