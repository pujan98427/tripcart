import vue from "@vitejs/plugin-vue";
import laravel from "laravel-vite-plugin";
import path from "path";
import { defineConfig } from "vite";

export default defineConfig((configEnv) => {
    const isServe = configEnv.command === "serve";
    const timestamp = new Date().getTime();
    
    return {
        plugins: [
            vue({
                template: {
                    transformAssetUrls: {
                        base: null,
                        includeAbsolute: false,
                    },
                },
            }),
            laravel({
                input: [
                    "resources/scss/frontend.scss",
                    "resources/scss/app.scss",
                    "resources/scss/backend.scss",
                    "resources/scss/font-awesome.scss",
                    "resources/scss/animation.scss",
                    "resources/js/app.js",
                    "resources/js/oauth-message.js",
                    "resources/js/carousel.js",
                    "resources/js/editor.js",
                    "resources/js/multi_editor.js",
                    "resources/js/instant.js"
                ],
                refresh: true,
            }),
        ],
        build: {
            rollupOptions: {
                output: {
                    entryFileNames: `assets/[name]-[hash]-${timestamp}.js`,
                    chunkFileNames: `assets/[name]-[hash]-${timestamp}.js`,
                    assetFileNames: (assetInfo) => {
                        if (assetInfo.name.endsWith(".css")) {
                            return `assets/[name]-[hash]-${timestamp}.css`;
                        }
                        return `assets/[name]-[hash]-${timestamp}.[ext]`;
                    }
                }
            },
            manifest: true,
            emptyOutDir: true,
            sourcemap: true
        },
        resolve: {
            alias: {
                "@": path.resolve(process.cwd(), "resources/js/"),
                "@scss": path.resolve(process.cwd(), "resources/scss/"),
            },
        },
        server: isServe ? {
            host: "127.0.0.1",
            port: 5173,
            cors: true,
        } : undefined
    };
});