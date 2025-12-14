// vite.config.js

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

// 1. CRITICAL IMPORT for the '@' alias to work
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
    server: {
        host: 'localhost', // Or '127.0.0.1'
    },
    plugins: [
        // 2. THIS IS THE BLOCK THAT WAS MISSING OR BROKEN
        laravel({
            input: [
                'resources/css/app.css', // Your main CSS file
                'resources/js/app.js',   // Your main JS file (Vue/Inertia entry point)
            ],
            refresh: true,
        }),
        vue({
            template: {
                // Allows using the Ziggy route() function in templates
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],

    // 3. The ALIAS BLOCK required for imports like '@/Layouts/AppLayout.vue'
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
        },
    },
});
