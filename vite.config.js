import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { readdirSync } from 'node:fs';

// One stylesheet per wedding theme; core.css and pola/ are imported by them
const weddingThemes = readdirSync('resources/css/themes')
    .filter((file) => file.endsWith('.css') && file !== 'core.css')
    .map((file) => `resources/css/themes/${file}`);

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/themes/wedding/index.js',
                'resources/js/themes/wedding/motion/index.js',
                ...weddingThemes,
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
