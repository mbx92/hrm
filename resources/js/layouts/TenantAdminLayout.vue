<script setup>
import { BadgeDollarSign, BriefcaseBusiness, Building2, CalendarCheck, CalendarDays, CalendarRange, Clock, FolderTree, Inbox, MapPin, Timer, UsersRound, Wallet } from '@lucide/vue';
import CalDashboardLayout from '@/layouts/CalDashboardLayout.vue';

const navItems = [
    { label: 'Karyawan', href: '/app/admin/employees', icon: UsersRound },
    { label: 'Absensi', href: '/app/admin/attendance', icon: CalendarCheck },
    { label: 'Inbox Cuti', href: '/app/admin/leave-inbox', icon: Inbox },
    { label: 'Tipe Cuti', href: '/app/admin/leave-types', icon: CalendarRange },
    { label: 'Hari Libur', href: '/app/admin/holidays', icon: CalendarDays },
    { label: 'Saldo Cuti', href: '/app/admin/leave-balances', icon: Wallet },
    { label: 'Jadwal Kerja', href: '/app/admin/work-schedules', icon: Clock },
    { label: 'Penugasan Shift', href: '/app/admin/shift-assignments', icon: Timer },
    { label: 'Tagihan', href: '/app/admin/billing', icon: BadgeDollarSign },
    { label: 'Profil', href: '/app/admin/company-profile', icon: Building2 },
    { label: 'Cabang', href: '/app/admin/branches', icon: MapPin },
    { label: 'Departemen', href: '/app/admin/departments', icon: FolderTree },
    { label: 'Jabatan', href: '/app/admin/positions', icon: BriefcaseBusiness },
];
</script>

<template>
    <CalDashboardLayout :nav-items="navItems">
        <slot />
    </CalDashboardLayout>
</template>
