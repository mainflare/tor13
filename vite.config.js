import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/main.js',
                'resources/css/tours.css',
                'resources/js/tours.js',
                'resources/js/trip-form.js',
                'resources/css/single-blog.css',
                'resources/js/single-blog.js',
                'resources/css/single-tour.css',
                'resources/js/single-tour.js',
                'resources/css/contact-us.css',
                'resources/js/contact-form.js',
                'resources/css/blog.css',
                'resources/css/tailor-tour.css',
                'resources/js/tailor-tour.js',
                'resources/css/why-sunraa-tours.css',
                'resources/css/footer.css',
                'resources/css/confirmation.css',
                'resources/css/search.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    build: {
        rollupOptions: {
            output: {
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name && assetInfo.name.match(/\.(png|jpe?g|gif|svg)$/)) {
                        return 'assets/images/[name]-[hash][extname]';
                    }
                    return 'assets/[name]-[hash][extname]';
                }
            }
        }
    }
});
