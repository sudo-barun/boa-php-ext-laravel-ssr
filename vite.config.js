import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import inertia from '@inertiajs/vite';

export default defineConfig(({ mode }) => ({
    define: {
        // prevents `ReferenceError: process is not defined`
        // because of `process.env.NODE_ENV` in node_modules/vue/index.js
        'process.env.NODE_ENV': JSON.stringify(mode),
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            ssr: ['resources/js/ssr.js', 'resources/js/ssr_boa.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
        vue(),
        inertia({
            ssr: false,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
    ssr: {
        noExternal: true,
    },
}));
