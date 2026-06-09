<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, CornerDownLeft, Search } from '@lucide/vue';

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    items: {
        type: Array,
        default: () => [],
    },
});

const emit = defineEmits(['close']);

const query = ref('');
const activeIndex = ref(0);
const inputRef = ref(null);

const filteredGroups = computed(() => {
    const term = query.value.trim().toLowerCase();

    return props.items
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => {
                if (!term) {
                    return true;
                }

                return (
                    item.label.toLowerCase().includes(term)
                    || item.description?.toLowerCase().includes(term)
                );
            }),
        }))
        .filter((group) => group.items.length > 0);
});

const flatItems = computed(() => filteredGroups.value.flatMap((group) => group.items));

watch(
    () => props.open,
    async (isOpen) => {
        if (!isOpen) {
            query.value = '';
            activeIndex.value = 0;
            return;
        }

        await nextTick();
        inputRef.value?.focus();
    },
);

watch(query, () => {
    activeIndex.value = 0;
});

const close = () => emit('close');

const openItem = (item) => {
    close();

    if (item.action) {
        item.action();
        return;
    }

    if (item.href) {
        router.visit(item.href);
    }
};

const onKeydown = (event) => {
    if (!props.open) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        close();
        return;
    }

    if (event.key === 'ArrowDown') {
        event.preventDefault();
        activeIndex.value = (activeIndex.value + 1) % Math.max(flatItems.value.length, 1);
        return;
    }

    if (event.key === 'ArrowUp') {
        event.preventDefault();
        activeIndex.value = activeIndex.value <= 0
            ? Math.max(flatItems.value.length - 1, 0)
            : activeIndex.value - 1;
        return;
    }

    if (event.key === 'Enter' && flatItems.value[activeIndex.value]) {
        event.preventDefault();
        openItem(flatItems.value[activeIndex.value]);
    }
};

onMounted(() => window.addEventListener('keydown', onKeydown));
onUnmounted(() => window.removeEventListener('keydown', onKeydown));

const isActive = (item) => {
    const index = flatItems.value.findIndex((entry) => entry.id === item.id);
    return index === activeIndex.value;
};
</script>

<template>
    <Teleport to="body">
        <div v-if="open" class="cal-modal-backdrop" @click="close">
            <div class="cal-command-palette" role="dialog" aria-modal="true" @click.stop>
                <div class="cal-command-header">
                    <Search class="h-4 w-4 shrink-0 text-slate-400" />
                    <input
                        ref="inputRef"
                        v-model="query"
                        type="text"
                        class="cal-command-input"
                        placeholder="Ketik perintah atau cari..."
                    />
                </div>

                <div class="cal-command-body">
                    <template v-if="flatItems.length">
                        <div v-for="group in filteredGroups" :key="group.label" class="cal-command-group">
                            <p class="cal-command-group-label">{{ group.label }}</p>
                            <button
                                v-for="item in group.items"
                                :key="item.id"
                                type="button"
                                class="cal-command-item"
                                :class="{ 'cal-command-item-active': isActive(item) }"
                                @click="openItem(item)"
                                @mouseenter="activeIndex = flatItems.findIndex((entry) => entry.id === item.id)"
                            >
                                <span>{{ item.label }}</span>
                                <span v-if="item.shortcut" class="cal-command-shortcut">{{ item.shortcut }}</span>
                            </button>
                        </div>
                    </template>
                    <div v-else class="cal-command-empty">Tidak ada hasil ditemukan.</div>
                </div>

                <div class="cal-command-footer">
                    <div class="cal-command-hint">
                        <span class="cal-kbd-group">
                            <kbd class="cal-kbd"><ArrowUp class="h-3 w-3" /></kbd>
                            <kbd class="cal-kbd"><ArrowDown class="h-3 w-3" /></kbd>
                        </span>
                        <span>Navigasi</span>
                    </div>
                    <div class="cal-command-hint">
                        <kbd class="cal-kbd"><CornerDownLeft class="h-3 w-3" /></kbd>
                        <span>Buka</span>
                    </div>
                    <div class="cal-command-hint cal-command-hint-right">
                        <span class="cal-kbd-group">
                            <kbd class="cal-kbd">⌘</kbd>
                            <kbd class="cal-kbd">K</kbd>
                        </span>
                        <span>Tutup</span>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>
