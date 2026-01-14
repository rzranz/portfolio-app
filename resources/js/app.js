import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// AOS
import AOS from 'aos';
import 'aos/dist/aos.css';

// FontAwesome (CSS only)
import '@fortawesome/fontawesome-free/css/all.css';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,

    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue')
        ),

    setup({ el, App, props, plugin }) {
        const vueApp = createApp({
            render: () => h(App, props),
        });

        // Inertia & Ziggy
        vueApp.use(plugin);
        vueApp.use(ZiggyVue);

        // Init AOS SEKALI SAJA (BEST PRACTICE)
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic',
        });

        vueApp.mount(el);
    },

    progress: {
        color: '#4B5563',
    },
});
