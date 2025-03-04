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
                    {
                        input: "resources/scss/frontend.scss",
                        preload: true
                    },
                    {
                        input: "resources/scss/app.scss",
                        preload: true
                    },
                    {
                        input: "resources/scss/backend.scss",
                        preload: true
                    },
                    "resources/scss/font-awesome.scss",
                    "resources/js/app.js",
                    "resources/js/livewire.js",
                    {
                        input: "resources/js/oauth-message.js",
                        defer: true
                    },
                    {
                        input: "resources/js/editor.js",
                        defer: true
                    },
                    {
                        input: "resources/js/multi_editor.js",
                        defer: true
                    },
                    {
                        input: "resources/js/instant.js",
                        defer: true
                    }
        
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
        
        server: isServe ? {
            host: "127.0.0.1",
            port: 5173,
            cors: true,
        } : undefined
    }
});

