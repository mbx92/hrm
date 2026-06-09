<script setup>
import { AlertTriangle } from '@lucide/vue';
import { useConfirmDelete } from '@/composables/useConfirmDelete.js';

const { state, handleConfirm, handleCancel } = useConfirmDelete();
</script>

<template>
    <Teleport to="body">
        <div v-if="state.open" class="cal-modal-backdrop" @click="handleCancel">
            <div class="cal-confirm-modal" role="alertdialog" aria-modal="true" @click.stop>
                <div class="cal-confirm-modal-body">
                    <div class="cal-confirm-icon">
                        <AlertTriangle class="h-6 w-6" />
                    </div>
                    <div>
                        <h2 class="cal-confirm-title">{{ state.title }}</h2>
                        <p class="cal-confirm-message">{{ state.message }}</p>
                    </div>
                </div>

                <div class="cal-confirm-modal-footer">
                    <button type="button" class="cal-btn-secondary" @click="handleCancel">
                        Batal
                    </button>
                    <button type="button" class="cal-btn-danger" @click="handleConfirm">
                        {{ state.confirmLabel }}
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<style scoped>
.cal-confirm-modal {
    width: 100%;
    max-width: 28rem;
    overflow: hidden;
    border-radius: 0.875rem;
    border: 1px solid var(--app-hairline);
    background: #fff;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
}

.cal-confirm-modal-body {
    display: flex;
    gap: 1rem;
    padding: 1.5rem 1.5rem 1rem;
}

.cal-confirm-icon {
    display: flex;
    height: 2.5rem;
    width: 2.5rem;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    border-radius: 9999px;
    background: #fef2f2;
    color: #dc2626;
}

.cal-confirm-title {
    font-size: 1rem;
    font-weight: 600;
    line-height: 1.5;
    color: var(--app-ink);
}

.cal-confirm-message {
    margin-top: 0.25rem;
    font-size: 0.875rem;
    line-height: 1.5;
    color: var(--app-muted);
}

.cal-confirm-modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 0.5rem;
    padding: 1rem 1.5rem 1.5rem;
}

.cal-btn-danger {
    display: inline-flex;
    height: 2.25rem;
    align-items: center;
    justify-content: center;
    gap: 0.375rem;
    border-radius: 0.5rem;
    padding: 0 1rem;
    font-size: 0.875rem;
    font-weight: 600;
    transition: background 0.15s;
    border: none;
    cursor: pointer;
    background: #dc2626;
    color: #fff;
}

.cal-btn-danger:hover {
    background: #b91c1c;
}
</style>
