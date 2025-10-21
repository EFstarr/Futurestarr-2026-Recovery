// vite.config.mjs
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

// Fix for __dirname in ES modules
const __dirname = path.dirname(fileURLToPath(import.meta.url));

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app-v2.css',
                'resources/js/app-v2.js'
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    // This allows Vue to correctly handle asset URLs when using
                    // 'resources' aliases in <img :src=""> tags
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],

    css: {
        // Correctly resolve the path to your postcss config
        postcss: path.resolve(__dirname, 'postcss.config.mjs')
    },

    resolve: {
        alias: {
            // Correctly resolve aliases using the new __dirname
            '@': path.resolve(__dirname, 'resources/js'),
            '@images': path.resolve(__dirname, 'resources/images'),
            '@video': path.resolve(__dirname, 'resources/videos'),
            'vue': 'vue/dist/vue.esm-bundler.js', // Ensures Vue template compiler is available
        },
    },

    // The 'build' block (including rollupOptions) has been removed.
    // The laravel-vite-plugin automatically handles all the necessary
    // build configuration (like manifest, outDir, etc.) based on its 'input' array.
    // This prevents conflicts and simplifies your config.

    server: {
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        watch: {
            // Stop Vite from watching files that can cause high CPU usage
            ignored: [
                '**/public/**',
                '**/.git/**',
                '**/storage/**',
                '**/.idea/**',
                '**/vendor/**',
            ],
        },
    },
});
