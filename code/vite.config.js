import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // 'resources/assets/css/style.css',
                'resources/assets/scss/style.scss',
                'resources/assets/scss/tenant-public-form.scss',
                'resources/assets/css/ristora-public-home.css',
                'resources/assets/css/icons.css',
                'resources/js/app.js'
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: [
                '**/vendor/**',
                '**/storage/**',
                '**/bootstrap/cache/**',
            ],
        },
    },
});
