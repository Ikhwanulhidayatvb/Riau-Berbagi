
import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import react from '@vitejs/plugin-react'
import { VitePWA } from 'vite-plugin-pwa'

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/js/app.jsx'], // sesuaikan
      refresh: true,
    }),
    react(),
    VitePWA({
      registerType: 'prompt',            // minta user reload saat ada versi baru
      devOptions: { enabled: true },     // aktif di dev; matikan kalau tidak perlu
      manifest: {
        name: 'Riau Berbagi',
        short_name: 'RiauBerbagi',
        description: 'Platform donasi sosial Pekanbaru',
        start_url: '/',
        scope: '/',
        display: 'standalone',
        background_color: '#ffffff',
        theme_color: '#10b981',
        icons: [
          { src: '/pwa-icons/icon-192.png', sizes: '192x192', type: 'image/png' },
          { src: '/pwa-icons/icon-512.png', sizes: '512x512', type: 'image/png' },
          { src: '/pwa-icons/icon-512-maskable.png', sizes: '512x512', type: 'image/png', purpose: 'maskable' },
        ],
      },
      workbox: {
        navigateFallback: '/offline.html',
        globPatterns: ['**/*.{js,css,html,ico,png,svg,webp,woff2}'],
        runtimeCaching: [
          // Halaman Inertia (navigasi)
          {
            urlPattern: ({ request }) => request.mode === 'navigate',
            handler: 'NetworkFirst',
            options: {
              cacheName: 'pages',
              networkTimeoutSeconds: 5,
              expiration: { maxEntries: 50, maxAgeSeconds: 60 * 60 * 24 },
            },
          },
          // Asset build & font
          {
            urlPattern: /\/(build|resources)\/.*\.(?:js|css|woff2)$/,
            handler: 'StaleWhileRevalidate',
            options: { cacheName: 'assets' },
          },
          // Gambar (termasuk /img)
          {
            urlPattern: /\/img\/.*\.(?:png|jpg|jpeg|svg|webp|gif|ico)$/i,
            handler: 'StaleWhileRevalidate',
            options: {
              cacheName: 'images',
              expiration: { maxEntries: 100, maxAgeSeconds: 60 * 60 * 24 * 30 },
            },
          },
          // Endpoint GET (jika ada) – jangan cache POST Midtrans!
          {
            urlPattern: ({ url, request }) =>
              request.method === 'GET' &&
              url.origin === self.location.origin &&
              /\/(donasi|campaign|category)/.test(url.pathname),
            handler: 'NetworkFirst',
            options: {
              cacheName: 'api',
              expiration: { maxEntries: 50, maxAgeSeconds: 300 },
            },
          },
        ],
      },
    }),
  ],
})
