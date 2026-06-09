import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import CalConfirmDeleteModal from './components/CalConfirmDeleteModal.vue';

const appName = import.meta.env.VITE_APP_NAME || 'HR Management';

createInertiaApp({
    title: (title) => (title ? `${title} | ${appName}` : appName),
    resolve: (name) => {
        const pages = {
            ...import.meta.glob('./pages/Welcome.vue', { eager: true }),
            ...import.meta.glob('./pages/auth/Login.vue', { eager: true }),
            ...import.meta.glob('./pages/auth/ForgotPassword.vue', { eager: true }),
            ...import.meta.glob('./pages/auth/ResetPassword.vue', { eager: true }),
            ...import.meta.glob('./pages/auth/VerifyEmail.vue', { eager: true }),
            ...import.meta.glob('./pages/platform/**/*.vue', { eager: true }),
            ...import.meta.glob('./pages/tenant/**/*.vue', { eager: true }),
        };

        return pages[`./pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        createApp({
            render: () => [
                h(App, props),
                h(CalConfirmDeleteModal),
            ],
        })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#111827',
    },
});

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
