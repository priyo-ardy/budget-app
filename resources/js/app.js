import './bootstrap';
import { createApp, h } from 'vue'; // 1. WAJIB DITAMBAHKAN
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

import "../css/app.css";

createInertiaApp({
    // Pastikan struktur folder dan penamaan file '.imports.vue' ini sudah sesuai dengan project Anda
    resolve: (name) => resolvePageComponent(`./pages/${name}.imports.vue`, import.meta.glob("./pages/**/*imports.vue")),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) }) // 2. DIUBAH MENJADI ARROW FUNCTION
            .use(plugin)
            .mount(el);
    },
});
