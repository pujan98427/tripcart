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
                "resources/js/multi_editor.js",
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            "@": path.resolve(__dirname, "resources/js/"),
            "@scss": path.resolve(__dirname, "resources/scss/"),
        },
    },
    server: {
        http: {
            key: "D:/laragon/etc/ssl/laragon.key",
            cert: "D:/laragon/etc/ssl/laragon.crt",
        },
        host: "travel-saas.test",
    },
});
