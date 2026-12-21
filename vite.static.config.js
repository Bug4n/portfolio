import { cp } from 'node:fs/promises';
import { fileURLToPath } from 'node:url';
import { resolve } from 'node:path';
import { defineConfig } from 'vite';

const rootDirectory = fileURLToPath(new URL('.', import.meta.url));
const publicFiles = ['favicon.ico', 'offline.html', 'robots.txt', 'service-worker.js', 'images'];

export default defineConfig({
    publicDir: false,
    build: {
        outDir: 'dist',
        emptyOutDir: true,
    },
    plugins: [
        {
            name: 'copy-static-public-assets',
            apply: 'build',
            async closeBundle() {
                await Promise.all(publicFiles.map((file) => cp(
                    resolve(rootDirectory, 'public', file),
                    resolve(rootDirectory, 'dist', file),
                    { recursive: true },
                )));
            },
        },
    ],
});
