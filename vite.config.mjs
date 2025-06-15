// vite.config.mjs
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import laravel from 'laravel-vite-plugin'
import path from 'node:path'

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/app-v2.css',
        'resources/js/app-v2.js'
      ],
      refresh: true
    }),
    vue()
  ],

  css: {
    postcss: path.resolve(__dirname, 'postcss.config.mjs')
  },

  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'resources/js'),
      '@images': path.resolve(__dirname, 'resources/images'),
      '@video': path.resolve(__dirname, 'resources/videos')
    }
  },

  build: {
    manifest: true, // ✅ Corrected — this tells Vite to generate manifest.json in `outDir`
    outDir: 'public/build',
    emptyOutDir: true,
    rollupOptions: {
      input: {
        app: path.resolve(__dirname, 'resources/js/app-v2.js')
      },
      output: {
        assetFileNames: 'assets/[name]-[hash][extname]',
        chunkFileNames: 'assets/[name]-[hash].js',
        entryFileNames: 'assets/[name]-[hash].js'
      }
    }
  },

  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    watch: {
      ignored: [
        '**/public/**',
        '**/.git/**',
        '**/storage/**',
        '**/.idea/**',
        '**/vendor/**'
      ]
    }
  }
})
