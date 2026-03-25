// resources/js/app.jsx
import '../css/app.css';
import './bootstrap';
import { createInertiaApp, router } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';
import { registerSW } from 'virtual:pwa-register'

const updateSW = registerSW({
    onNeedRefresh() {
        if (confirm('Versi baru tersedia. Muat ulang sekarang?')) {
            updateSW(true)
        }
    },
    onOfflineReady() {
        console.log('PWA siap dipakai offline ✨')
    },
})

if (window.Ziggy) {
    window.Ziggy.url = window.location.origin;
    window.Ziggy.location = new URL(window.location.href);
}

function killSnapOverlay() {
    try { window.snap?.hide?.(); } catch { }
    document.querySelectorAll('iframe').forEach((ifr) => {
        const src = (ifr.getAttribute('src') || '').toLowerCase();
        if (src.includes('midtrans') || src.includes('snap')) {
            ifr.closest('div')?.remove();
            ifr.remove();
        }
    });
    ['overflow', 'overflowX', 'overflowY'].forEach(p => {
        document.body.style.removeProperty(p);
        document.documentElement.style.removeProperty(p);
    });
}

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.jsx`, import.meta.glob('./Pages/**/*.jsx')),
    setup({ el, App, props }) {
        // panggil saat navigasi inertia & saat halaman disajikan ulang
        router.on('success', () => setTimeout(killSnapOverlay, 30));
        window.addEventListener('pageshow', () => setTimeout(killSnapOverlay, 30));

        const root = createRoot(el);
        root.render(<App {...props} />);
    },
    progress: { color: '#4B5563' },
});
