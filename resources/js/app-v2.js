import './bootstrap';
import '../css/app-v2.css'; 

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

// 1. FIX: Import route as a DEFAULT export (no curly braces)
import route from 'ziggy-js';

// 2. Import your generated Ziggy configuration
import { Ziggy } from './ziggy';

import AppLayout from './Layouts/AppLayout.vue';

/* --- FontAwesome Setup --- */
import { library } from '@fortawesome/fontawesome-svg-core';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import { 
    faUser, faLock, faEye, faEyeSlash, faMagnifyingGlass, faSearch, 
    faRss, faChevronDown 
} from '@fortawesome/free-solid-svg-icons';
import { 
    faFacebookF, faTwitter, faLinkedin, faLinkedinIn 
} from '@fortawesome/free-brands-svg-icons';

library.add(
    faUser, faLock, faEye, faEyeSlash, faMagnifyingGlass, faSearch, faRss, faChevronDown,
    faFacebookF, faTwitter, faLinkedin, faLinkedinIn
);

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'FutureStarr';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => {
        const page = resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob("./Pages/**/*.vue")
        );
        page.then((module) => {
            module.default.layout = module.default.layout || AppLayout;
        });
        return page;
    },
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(App, props) });

        app.use(plugin);
        app.component('font-awesome-icon', FontAwesomeIcon);

        // 3. Manually mixin the route function
        // This makes route() available in all your Vue components
        app.mixin({
            methods: {
                route: (name, params, absolute, config = Ziggy) => route(name, params, absolute, config),
            },
        });

        app.mount(el);
    },
    progress: {
        color: '#ff503f',
    },
});