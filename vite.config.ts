import inertia from '@inertiajs/vite';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import { defineConfig, lazyPlugins } from 'vite-plus';
import manifestSRI from 'vite-plugin-manifest-sri';

export default defineConfig({
    resolve: {
        alias: {
            '@': '/resources/js',
            '~': '/node_modules',
        },
    },
    build: {
        sourcemap: true,
    },
    plugins: lazyPlugins(() => [
        laravel({
            input: [
                'resources/js/app.ts',
                'resources/js/pages/error.vue',
                'resources/css/app.css',
            ],
            refresh: true,
            valetTls: process.env.VITE_VALET_TLS
                ? 'garoadmusic.test'
                : undefined,
        }),
        inertia({
            ssr: {
                entry: 'resources/js/ssr.ts',
                port: 13715,
                cluster: true,
            },
        }),
        wayfinder({
            formVariants: false,
            skipDatabase: true,
        }),
        tailwindcss(),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        manifestSRI(),
    ]),
    ssr: {
        noExternal: [
            '@inertiajs/vue3/server',
            'lodash',
            'laravel-echo',
            'pusher-js',
        ],
    },
    server: {
        watch: {
            ignored: [
                '**/.agents/**',
                '**/.claude/**',
                '**/.cursor/**',
                '**/.junie/**',
                '**/vendor/**',
            ],
        },
    },
    lint: {
        ignorePatterns: [
            '**/.agents/**',
            '**/.claude/**',
            '**/.cursor/**',
            '**/.junie/**',
            'AGENTS.md',
            'vendor/**',
            'node_modules/**',
            'public/**',
            'bootstrap/ssr/**',
            'tailwind.config.js',
            'resources/js/actions/**',
            'resources/js/components/ui/*',
            'resources/js/routes/**',
            'resources/js/wayfinder/**',
        ],
        options: {
            denyWarnings: true,
            typeAware: true,
        },
    },
    fmt: {
        printWidth: 80,
        tabWidth: 4,
        singleQuote: true,
        semi: true,
        singleAttributePerLine: false,
        htmlWhitespaceSensitivity: 'css',
        ignorePatterns: [
            '.github/**',
            '**/.agents/**',
            '**/.claude/**',
            '**/.cursor/**',
            '**/.junie/**',
            'AGENTS.md',
            'composer.json',
            'public/**',
            'resources/js/actions/**',
            'resources/js/components/ui/*',
            'resources/js/routes/**',
            'resources/js/wayfinder/**',
            'resources/views/mail/*',
        ],
        sortTailwindcss: {
            functions: ['clsx', 'cn', 'cva'],
            stylesheet: 'resources/css/app.css',
        },
    },
});
