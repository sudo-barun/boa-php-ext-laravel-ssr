import './polyfill.js';
import { createInertiaApp, Link } from '@inertiajs/vue3';
import { createSSRApp, h } from 'vue';
import { renderToString } from 'vue/server-renderer';
import Layout from './Layout.vue';

const render = async (page) => {
    return JSON.stringify(await createInertiaApp({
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
    }))
};

globalThis.render = render;
