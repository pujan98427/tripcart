import vue from "@vitejs/plugin-vue";
import laravel from "laravel-vite-plugin";
import path from "path";
import { defineConfig } from "vite";

export default defineConfig({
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
                "resources/scss/app.scss",
                "resources/scss/backend.scss",
                "resources/scss/frontend.scss",
                "resources/scss/font-awesome.scss",
                "resources/js/app.js",
                "resources/js/oauth-message.js",
                "resources/js/livewire.js",
                "resources/js/editor.js",
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            "@": path.resolve(__dirname, "resources/js/"),
        },
    },
    server: {
        https: {
            key: "C:/laragon/etc/ssl/laragon.key",
            cert: "C:/laragon/etc/ssl/laragon.crt",
        },
        host: "travel-saas.test",
    },
});
