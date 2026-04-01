import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/assets/css/app.css', 'resources/assets/js/app.js', 'frontend/App.jsx', 'resources/frontend/App.jsx'],
            refresh: ['resources/views/**', 'frontend', 'resouces/frontend/**'],
            // detectTls: 'microbis.test',
        }),
        react(),
    ],
    resolve: {
        alias: {
            '@': '/frontend',
            '_@': '/resources/frontend', 
        },
    },
    define: {
        'process.env.NODE_ENV': '"development"',   // ← Force React dev mode
    },
    build: {
        minify: false,       // ⛔ No minification
        sourcemap: true,     // 📌 Readable output + mapping to source
        rollupOptions: {
            output: {
                compact: false, // ⛔ Prevent compacting output
            }
        }
    }

});