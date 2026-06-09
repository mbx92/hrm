import js from '@eslint/js';
import prettier from 'eslint-config-prettier/flat';
import importPlugin from 'eslint-plugin-import';
import vue from 'eslint-plugin-vue';

export default [
    {
        ignores: [
            'bootstrap/ssr/**',
            'node_modules/**',
            'public/**',
            'resources/js/actions/**',
            'resources/js/components/**',
            'resources/js/composables/**',
            'resources/js/lib/**',
            'resources/js/layouts/AppLayout.vue',
            'resources/js/layouts/app/**',
            'resources/js/layouts/auth/**',
            'resources/js/layouts/settings/**',
            'resources/js/pages/auth/ConfirmPassword.vue',
            'resources/js/pages/auth/Register.vue',
            'resources/js/pages/auth/TwoFactorChallenge.vue',
            'resources/js/pages/settings/**',
            'resources/js/types/**',
            'resources/js/**/*.ts',
            'vendor/**',
        ],
    },
    js.configs.recommended,
    ...vue.configs['flat/essential'],
    {
        files: ['resources/js/**/*.js', 'resources/js/**/*.vue'],
        languageOptions: {
            sourceType: 'module',
            globals: {
                window: 'readonly',
                document: 'readonly',
                navigator: 'readonly',
                console: 'readonly',
            },
        },
        plugins: {
            import: importPlugin,
        },
        rules: {
            'import/order': [
                'error',
                {
                    alphabetize: {
                        caseInsensitive: true,
                        order: 'asc',
                    },
                    groups: ['builtin', 'external', 'internal', 'parent', 'sibling', 'index'],
                },
            ],
            'no-undef': 'off',
            'vue/multi-word-component-names': 'off',
        },
    },
    prettier,
];
