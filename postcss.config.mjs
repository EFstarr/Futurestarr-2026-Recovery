// postcss.config.mjs

/**
 * This is the modern PostCSS configuration for Tailwind CSS v4
 * when used with a build tool like Vite.
 */
export default {
  plugins: {
    '@tailwindcss/postcss': {}, // Use the plugin package
    'autoprefixer': {},
  },
}

