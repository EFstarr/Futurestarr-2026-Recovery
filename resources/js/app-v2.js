import './bootstrap';

// Check your css folder. If the file is named 'app.css', change this line!
import '../css/app-v2.css'; 

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from 'ziggy-js'; // Use the npm package
import { Ziggy } from './ziggy';     // Import the generated routes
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
            // Apply Global Layout if the page doesn't specify one
            module.default.layout = module.default.layout || AppLayout;
        });
        
        return page;
    },
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy) // Pass the generated Ziggy config here
            .component('font-awesome-icon', FontAwesomeIcon)
            .mount(el);
    },
    progress: {
        color: '#ff503f',
    },
});
