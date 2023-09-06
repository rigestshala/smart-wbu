import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/assets/css/app.css', 'resources/assets/js/app.js', 'frontend/App.jsx'],
            refresh: ['resources/views/**', 'frontend'],
            // detectTls: 'microbis.test',
        }),
        react(),
    ],
    resolve: {
        alias: {
            '@': '/frontend',
        },
    },
});