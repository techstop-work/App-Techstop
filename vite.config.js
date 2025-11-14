import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: 'localhost',
        hmr: {
            host: 'localhost'
        }
    },
    build: {
        rollupOptions: {
            output: {
                manualChunks: {
                    vendor: ['axios']
                }
            }
        },
        minify: 'esbuild',
        chunkSizeWarningLimit: 1000
    },
    esbuild: {
        drop: ['console', 'debugger']
    }
});