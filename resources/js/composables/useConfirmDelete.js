import { reactive } from 'vue';

const state = reactive({
    open: false,
    title: 'Konfirmasi hapus',
    message: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
    confirmLabel: 'Hapus',
    resolve: null,
});

export function useConfirmDelete() {
    const confirm = (options = {}) => {
        return new Promise((resolve) => {
            state.title = options.title ?? 'Konfirmasi hapus';
            state.message = options.message ?? 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
            state.confirmLabel = options.confirmLabel ?? 'Hapus';
            state.resolve = resolve;
            state.open = true;
        });
    };

    const handleConfirm = () => {
        state.resolve?.(true);
        state.open = false;
    };

    const handleCancel = () => {
        state.resolve?.(false);
        state.open = false;
    };

    return {
        state,
        confirm,
        handleConfirm,
        handleCancel,
    };
}
