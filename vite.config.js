import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600, 700],
                    preload: false,
                    optimizedFallbacks: false,
                }),
                bunny('Space Grotesk', {
                    preload: false,
                    optimizedFallbacks: false,
                    weights: [400, 500, 600, 700],
                }),
                bunny('IBM Plex Mono', {
                    preload: false,
                    optimizedFallbacks: false,
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
