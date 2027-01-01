import './polyfill.js';
import { createInertiaApp, Link } from '@inertiajs/vue3';
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import Layout from './Layout.vue';
import createServer from '@inertiajs/vue3/server';

createServer(async (page) => {
    return createInertiaApp({
        layout: () => Layout,
        page,
        render: renderToString,
        resolve: name => {
            const pages = import.meta.glob('./Pages/**/*.vue')
            return pages[`./Pages/${name}.vue`]()
        },
        setup({ App, props, plugin }) {
            return createSSRApp({
                render: () => h(App, props),
            }).component('Link', Link).use(plugin)
        },
    });
});
