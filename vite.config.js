import vue from "@vitejs/plugin-vue";
import laravel from "laravel-vite-plugin";
import path from "path";
import { defineConfig } from "vite";

export default defineConfig((configEnv) => {
    const isServe = configEnv.command === "serve";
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
                    "resources/js/app.js",
                    "resources/js/livewire.js",
                ],
                preload: [
                    "resources/scss/frontend.scss",
                    "resources/scss/app.scss",
                ],

                refresh: true,
                scriptAttributes: {
                    "resources/js/editor.js": {
                        defer: true,
                    },
                    "resources/js/multi_editor.js": {
                        defer: true,
                    },
                    "resources/js/instant.js": {
                        defer: true,
                    },
                    "resources/js/oauth-message.js": {
                        defer: true,
                    },
                },
            }),
        ],

        resolve: {
            alias: {
                "@": path.resolve(__dirname, "resources/js/"),
                "@scss": path.resolve(__dirname, "resources/scss/"),
            },
        },

        server: isServe
            ? {
                  host: "127.0.0.1",
                  port: 5173,
                  cors: true,
              }
            : undefined,
    };
});
