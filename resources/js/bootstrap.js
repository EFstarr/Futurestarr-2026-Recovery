/**
 * Load Lodash
 * A modern JavaScript utility library.
 */
import _ from 'lodash';
window._ = _;

/**
 * Load Axios
 * This is CRITICAL for your Vue/Inertia app to communicate with the Laravel backend.
 * It automatically handles the CSRF token so your requests don't fail.
 */
import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * NOTE: jQuery and Bootstrap are NOT imported here.
 * * 1. Your legacy pages load them via CDN in 'talent.blade.php'.
 * 2. Your new pages use Tailwind CSS and Vue.js.
 * * Importing them here would double-load the libraries and break your layout.
 */