<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Search, Settings } from '@lucide/vue';
import { computed, onMounted, onUnmounted, provide, ref } from 'vue';
import CalCommandPalette from '@/components/CalCommandPalette.vue';
import CalCreateTenantModal from '@/components/CalCreateTenantModal.vue';
import CalProfileDropdown from '@/components/CalProfileDropdown.vue';
import { calDashboardKey } from '@/composables/useCalDashboard.js';

const props = defineProps({
    navItems: {
        type: Array,
        required: true,
    },
    canCreateTenant: {
        type: Boolean,
        default: false,
    },
});

const page = usePage();
const commandPaletteOpen = ref(false);
const createTenantOpen = ref(false);

const isActive = (href) => page.url === href || page.url.startsWith(`${href}/`);

const userInitials = () => {
    const name = page.props.auth.user?.name || '';
    return name
        .split(' ')
        .map((part) => part[0])
        .join('')
        .slice(0, 2)
        .toUpperCase();
};

const openCommandPalette = () => {
    commandPaletteOpen.value = true;
};

const closeCommandPalette = () => {
    commandPaletteOpen.value = false;
};

const openCreateTenant = () => {
    createTenantOpen.value = true;
};

const closeCreateTenant = () => {
    createTenantOpen.value = false;
};

provide(calDashboardKey, {
    openCommandPalette,
    openCreateTenant,
    canCreateTenant: computed(() => props.canCreateTenant),
});

const commandGroups = computed(() => {
    const navigation = props.navItems.map((item) => ({
        id: `nav-${item.href}`,
        label: item.label,
        href: item.href,
    }));

    const actions = [];

    if (props.canCreateTenant) {
        actions.push({
            id: 'create-tenant',
            label: 'Buat perusahaan baru',
            description: 'Tambah perusahaan dan admin',
            action: openCreateTenant,
            shortcut: 'N',
        });
    }

    actions.push({
        id: 'settings',
        label: 'Pengaturan',
        href: '/settings/profile',
        shortcut: 'S',
    });

    return [
        { label: 'Navigasi', items: navigation },
        { label: 'Aksi', items: actions },
    ];
});

const onGlobalKeydown = (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
        event.preventDefault();
        commandPaletteOpen.value = !commandPaletteOpen.value;
    }
};

onMounted(() => window.addEventListener('keydown', onGlobalKeydown));
onUnmounted(() => window.removeEventListener('keydown', onGlobalKeydown));
</script>

<template>
    <Head />

    <div class="cal-shell">
        <aside class="cal-sidebar">
            <div class="cal-sidebar-top">
                <CalProfileDropdown
                    :user-name="page.props.auth.user?.name || ''"
                    :user-initials="userInitials()"
                />

                <button type="button" class="cal-search-trigger" aria-label="Cari" @click="openCommandPalette">
                    <Search class="h-4 w-4" />
                </button>
            </div>

            <nav class="cal-nav">
                <Link
                    v-for="item in navItems"
                    :key="item.href"
                    :href="item.href"
                    class="cal-nav-item"
                    :class="{ 'cal-nav-item-active': isActive(item.href) }"
                >
                    <component :is="item.icon" class="h-4 w-4 shrink-0" />
                    <span>{{ item.label }}</span>
                </Link>
            </nav>

            <div class="cal-sidebar-bottom">
                <Link
                    href="/settings/profile"
                    class="cal-footer-link"
                    :class="{ 'cal-footer-link-active': isActive('/settings') }"
                >
                    <Settings class="h-4 w-4 shrink-0" />
                    <span>Pengaturan</span>
                </Link>

                <p class="cal-copyright">
                    © {{ new Date().getFullYear() }} {{ page.props.name }}
                </p>
            </div>
        </aside>

        <main class="cal-main">
            <slot />
        </main>
    </div>

    <CalCommandPalette
        :open="commandPaletteOpen"
        :items="commandGroups"
        @close="closeCommandPalette"
    />

    <CalCreateTenantModal
        v-if="canCreateTenant"
        :open="createTenantOpen"
        @close="closeCreateTenant"
    />
</template>
