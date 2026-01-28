import './bootstrap';
import '../css/app.css'; // Ensure you have a corresponding css/app.css file

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

// 1. Import Ziggy for route() support
import { ZiggyVue } from '../../vendor/tightenco/ziggy/dist/vue.m';

// 2. Import the Main Layout (Header + Footer)
import AppLayout from './Layouts/AppLayout.vue';

/* --- FontAwesome Configuration --- */
import { library } from '@fortawesome/fontawesome-svg-core';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

// Import only the icons used in your design to keep the file size small
import { 
    faUser, 
    faLock, 
    faEye, 
    faEyeSlash, 
    faMagnifyingGlass, 
    faSearch, 
    faRss, 
    faChevronDown 
} from '@fortawesome/free-solid-svg-icons';

import { 
    faFacebookF, 
    faTwitter, 
    faLinkedin, 
    faLinkedinIn 
} from '@fortawesome/free-brands-svg-icons';

// Add icons to the library
library.add(
    faUser, faLock, faEye, faEyeSlash, faMagnifyingGlass, faSearch, faRss, faChevronDown,
    faFacebookF, faTwitter, faLinkedin, faLinkedinIn
);

const appName = window.document.getElementsByTagName('title')[0]?.innerText || 'FutureStarr';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => {
        // Resolves the page component
        const page = resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob("./Pages/**/*.vue")
        );
        
        // Automatically applies the AppLayout (Header/Footer) to every page
        // unless the page explicitly overrides it.
        page.then((module) => {
            module.default.layout = module.default.layout || AppLayout;
        });
        
        return page;
    },
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue) // Enables route('home') in Vue components
            .component('font-awesome-icon', FontAwesomeIcon)
            .mount(el);
    },
    progress: {
        color: '#ff503f', // FutureStarr Red progress bar
    },
});