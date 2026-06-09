<script setup>
import { Ellipsis, Pencil, Trash2 } from '@lucide/vue';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

defineProps({
    showEdit: {
        type: Boolean,
        default: true,
    },
    showDelete: {
        type: Boolean,
        default: true,
    },
});

const emit = defineEmits(['edit', 'delete']);

const open = ref(false);
const trigger = ref(null);
const dropdown = ref(null);

const toggle = () => {
    open.value = !open.value;
};

const close = () => {
    open.value = false;
};

const onEdit = () => {
    close();
    emit('edit');
};

const onDelete = () => {
    close();
    emit('delete');
};

const onDocumentClick = (event) => {
    if (open.value && dropdown.value && !dropdown.value.contains(event.target) && !trigger.value?.contains(event.target)) {
        open.value = false;
    }
};

const positionDropdown = () => {
    if (!trigger.value || !dropdown.value) return;
    const rect = trigger.value.getBoundingClientRect();
    dropdown.value.style.top = rect.bottom + 4 + 'px';
    dropdown.value.style.right = window.innerWidth - rect.right + 'px';
};

watch(open, async (val) => {
    if (val) {
        await nextTick();
        positionDropdown();
    }
});

onMounted(() => {
    document.addEventListener('click', onDocumentClick);
    window.addEventListener('scroll', positionDropdown, true);
    window.addEventListener('resize', positionDropdown);
});

onUnmounted(() => {
    document.removeEventListener('click', onDocumentClick);
    window.removeEventListener('scroll', positionDropdown, true);
    window.removeEventListener('resize', positionDropdown);
});
</script>

<template>
    <div class="cal-item-menu">
        <button
            ref="trigger"
            type="button"
            class="cal-item-menu-btn"
            :class="{ 'cal-item-menu-btn-open': open }"
            aria-label="Aksi lainnya"
            @click.stop="toggle"
        >
            <Ellipsis class="h-4 w-4" />
        </button>

        <Teleport to="body">
            <div
                v-if="open"
                ref="dropdown"
                class="cal-item-menu-dropdown-teleport"
            >
                <button
                    v-if="showEdit"
                    type="button"
                    class="cal-item-menu-item"
                    @click="onEdit"
                >
                    <Pencil class="h-4 w-4 shrink-0" />
                    <span>Edit</span>
                </button>
                <slot name="extra" :close="close" />
                <button
                    v-if="showDelete"
                    type="button"
                    class="cal-item-menu-item cal-item-menu-item-danger"
                    @click="onDelete"
                >
                    <Trash2 class="h-4 w-4 shrink-0" />
                    <span>Hapus</span>
                </button>
            </div>
        </Teleport>
    </div>
</template>

<style>
.cal-item-menu-dropdown-teleport {
    position: fixed;
    z-index: 9999;
    min-width: 140px;
    overflow: hidden;
    border-radius: 0.75rem;
    border: 1px solid var(--app-hairline, #e5e7eb);
    background: white;
    padding: 0.25rem 0;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
}
</style>
