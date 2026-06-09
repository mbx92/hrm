<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import {
    ChevronDown,
    ChevronRight,
    CircleHelp,
    Download,
    LogOut,
    Map,
    Moon,
    UserRound,
} from '@lucide/vue';

defineProps({
    userName: {
        type: String,
        default: '',
    },
    userInitials: {
        type: String,
        default: '',
    },
});

const open = ref(false);
const root = ref(null);

const logout = () => {
    open.value = false;
    router.post('/logout');
};

const close = () => {
    open.value = false;
};

const toggle = () => {
    open.value = !open.value;
};

const onDocumentClick = (event) => {
    if (!root.value?.contains(event.target)) {
        open.value = false;
    }
};

onMounted(() => document.addEventListener('click', onDocumentClick));
onUnmounted(() => document.removeEventListener('click', onDocumentClick));
</script>

<template>
    <div ref="root" class="cal-profile-dropdown">
        <button
            type="button"
            class="cal-user-trigger"
            :class="{ 'cal-user-trigger-open': open }"
            @click.stop="toggle"
        >
            <span class="cal-avatar">
                <span class="cal-avatar-initials">{{ userInitials }}</span>
                <span class="cal-avatar-status" />
            </span>
            <span class="cal-user-name">{{ userName }}</span>
            <ChevronDown class="cal-user-chevron" :class="{ 'cal-user-chevron-open': open }" />
        </button>

        <div v-if="open" class="cal-profile-menu">
            <Link href="/settings/profile" class="cal-profile-item" @click="close">
                <UserRound class="h-4 w-4 shrink-0" />
                <span>Profil saya</span>
            </Link>
            <button type="button" class="cal-profile-item w-full text-left" @click="close">
                <Moon class="h-4 w-4 shrink-0" />
                <span>Tidak di kantor</span>
            </button>

            <div class="cal-profile-divider" />

            <button type="button" class="cal-profile-item w-full text-left" @click="close">
                <Map class="h-4 w-4 shrink-0" />
                <span>Peta produk</span>
            </button>
            <button type="button" class="cal-profile-item w-full text-left" @click="close">
                <CircleHelp class="h-4 w-4 shrink-0" />
                <span>Bantuan</span>
            </button>
            <button type="button" class="cal-profile-item cal-profile-item-with-action w-full text-left" @click="close">
                <Download class="h-4 w-4 shrink-0" />
                <span>Unduh aplikasi</span>
                <ChevronRight class="ml-auto h-4 w-4 shrink-0 opacity-50" />
            </button>

            <div class="cal-profile-divider" />

            <button type="button" class="cal-profile-item cal-profile-item-danger w-full text-left" @click="logout">
                <LogOut class="h-4 w-4 shrink-0" />
                <span>Keluar</span>
            </button>
        </div>
    </div>
</template>
