import { defineConfig, loadEnv } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');

    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
            tailwindcss(),
        ],
        server: {
            host: '0.0.0.0',
            port: parseInt(env.VITE_PORT),
            strictPort: true,
            hmr: {
                protocol: 'ws',
                host: env.VITE_HOST,
                port: parseInt(env.VITE_PORT),
            },
            cors: {
                origin: 'http://172.20.40.145:3035',
                credentials: true,
            },
        },
    }
});
