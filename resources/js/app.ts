import { createInertiaApp } from '@inertiajs/vue3';
import { createSSRApp, DefineComponent, h } from 'vue';

import Layout from '@/layouts/default.vue';

import '../css/app.css';

const appName = import.meta.env.VITE_APP_NAME || 'Michael "Garoad" Kelly';

await createInertiaApp({
    progress: {
        color: '#4B5563',
    },
    pages: {
        path: './pages',
        lazy: true,
    },
    title: (title) => (title ? `${title} | ${appName}` : appName),
    layout: () => Layout,
    resolve: (name) => {
        const pages = import.meta.glob<DefineComponent>('./pages/**/*.vue');
        return pages[`./pages/${name}.vue`]();
    },
    setup({ el, App, props, plugin }) {
        return createSSRApp({ render: () => h(App, props) })
            .use(plugin)
            .directive('focus', {
                mounted: (el: HTMLElement, shouldFocus) => {
                    if (shouldFocus.value !== false) {
                        el.focus();
                    }
                },
            })
            .mount(el);
    },
});
