import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite'
import { existsSync } from 'node:fs'

// app.js ikut bila masih ada, karena halaman welcome bawaan Laravel memakainya.
const input = ['resources/css/app.css', 'resources/js/inertia.js', 'resources/js/app.js'].filter((f) => existsSync(f))

export default defineConfig({
  plugins: [
    laravel({ input, refresh: true }),
    vue({ template: { transformAssetUrls: { base: null, includeAbsolute: false } } }),
    tailwindcss(),
  ],
  resolve: { alias: { '@': '/resources/js' } },
})
