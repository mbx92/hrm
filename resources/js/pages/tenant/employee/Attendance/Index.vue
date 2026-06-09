<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { CalendarCheck, Clock, LogIn, LogOut, History } from '@lucide/vue';
import EmployeeLayout from '@/layouts/EmployeeLayout.vue';

defineOptions({ layout: EmployeeLayout });

const props = defineProps({
    employee: { type: Object, default: () => ({}) },
    today: { type: Object, default: () => ({ can_check_in: false, can_check_out: false }) },
    history: { type: Array, default: () => [] },
});

const page = usePage();

const clockInForm = useForm({});
const clockOutForm = useForm({});

const checkIn = () => {
    clockInForm.post('/app/employee/attendance/clock-in', { preserveScroll: true });
};

const checkOut = () => {
    clockOutForm.post('/app/employee/attendance/clock-out', { preserveScroll: true });
};

const statusLabels = {
    present: 'Hadir',
    late: 'Terlambat',
    absent: 'Tidak Hadir',
    half_day: 'Setengah Hari',
};

const statusColors = {
    present: 'bg-emerald-50 text-emerald-700 border-emerald-200',
    late: 'bg-amber-50 text-amber-700 border-amber-200',
    absent: 'bg-red-50 text-red-700 border-red-200',
    half_day: 'bg-blue-50 text-blue-700 border-blue-200',
};
</script>

<template>
    <Head title="Absensi Saya" />

    <div
        v-if="page.props.flash.success"
        class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700"
    >
        {{ page.props.flash.success }}
    </div>
    <div
        v-if="page.props.flash.error"
        class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
    >
        {{ page.props.flash.error }}
    </div>

    <!-- Today's Status -->
    <div class="rounded-xl border bg-white p-6 mb-6" style="border-color: var(--app-hairline)">
        <div class="flex items-center gap-3 mb-4">
            <CalendarCheck class="h-6 w-6 text-gray-700" />
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Absensi Hari Ini</h2>
                <p class="text-sm text-gray-500">{{ today.attendance_date || new Date().toISOString().split('T')[0] }}</p>
            </div>
        </div>

        <!-- Status badge if checked in -->
        <div v-if="today.status" class="mb-4">
            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-sm font-medium" :class="statusColors[today.status] || 'bg-gray-50 text-gray-600 border-gray-200'">
                {{ statusLabels[today.status] || today.status }}
            </span>
            <span v-if="today.late_minutes" class="ml-2 text-sm text-amber-600">
                Terlambat {{ today.late_minutes }} menit
            </span>
        </div>

        <!-- Clock in/out times -->
        <div v-if="today.clock_in_at" class="mb-4 space-y-1 text-sm text-gray-600">
            <div class="flex items-center gap-2">
                <LogIn class="h-4 w-4 text-emerald-600" />
                <span>Check-in: <strong>{{ today.clock_in_at }}</strong></span>
            </div>
            <div v-if="today.clock_out_at" class="flex items-center gap-2">
                <LogOut class="h-4 w-4 text-red-600" />
                <span>Check-out: <strong>{{ today.clock_out_at }}</strong></span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3">
            <button
                type="button"
                class="cal-btn-primary"
                :disabled="!today.can_check_in || clockInForm.processing"
                @click="checkIn"
            >
                <LogIn class="h-4 w-4" />
                {{ clockInForm.processing ? 'Memproses...' : 'Check-in' }}
            </button>
            <button
                type="button"
                class="cal-btn-secondary"
                :disabled="!today.can_check_out || clockOutForm.processing"
                @click="checkOut"
            >
                <LogOut class="h-4 w-4" />
                {{ clockOutForm.processing ? 'Memproses...' : 'Check-out' }}
            </button>
        </div>
    </div>

    <!-- Attendance History -->
    <div class="rounded-xl border bg-white p-6" style="border-color: var(--app-hairline)">
        <div class="flex items-center gap-3 mb-4">
            <History class="h-6 w-6 text-gray-700" />
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Riwayat Absensi</h2>
                <p class="text-sm text-gray-500">30 hari terakhir</p>
            </div>
        </div>

        <div v-if="history.length" class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b" style="border-color: var(--app-hairline)">
                        <th class="px-3 py-2 text-left font-medium text-gray-500">Tanggal</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500">Check-in</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500">Check-out</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500">Status</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500">Terlambat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="item in history"
                        :key="item.id"
                        class="border-b hover:bg-gray-50 transition-colors"
                        style="border-color: var(--app-hairline)"
                    >
                        <td class="px-3 py-2 text-gray-900">{{ item.attendance_date }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ item.clock_in_at || '-' }}</td>
                        <td class="px-3 py-2 text-gray-600">{{ item.clock_out_at || '-' }}</td>
                        <td class="px-3 py-2">
                            <span class="text-xs px-2 py-0.5 rounded-full" :class="statusColors[item.status] || 'bg-gray-50 text-gray-600 border-gray-200'">
                                {{ statusLabels[item.status] || item.status }}
                            </span>
                        </td>
                        <td class="px-3 py-2 text-gray-600">{{ item.late_minutes ? item.late_minutes + ' mnt' : '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else class="cal-empty">
            <Clock class="mx-auto mb-2 h-6 w-6" style="color: var(--app-muted)" />
            <p class="cal-empty-title">Belum ada riwayat absensi</p>
            <p class="cal-empty-copy">Riwayat absensi akan muncul setelah Anda melakukan check-in.</p>
        </div>
    </div>
</template>
