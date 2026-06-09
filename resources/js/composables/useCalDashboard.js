import { inject } from 'vue';

const key = Symbol('calDashboard');

export function provideCalDashboard(state) {
    return { [key]: state };
}

export function useCalDashboard() {
    const state = inject(key);

    if (!state) {
        return {
            openCommandPalette: () => {},
            openCreateTenant: () => {},
            canCreateTenant: false,
        };
    }

    return state;
}

export { key as calDashboardKey };
