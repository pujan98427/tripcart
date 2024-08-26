import "./bootstrap";

import App from "./App.vue";
import autoResize from "./directives/auto-resize.js";
import numericOnly from "./directives/numeric-only.js";
import inputResize from "./directives/auto-inputSize.js";
import { createApp } from "vue";
import { createI18n } from "vue-i18n";
import { createPinia } from "pinia";
import optimistic from "@/directives/optimistic.js";
import router from "./router/router.js";
import VueLazyLoad from "vue3-lazyload";
import LaravelPermissionToVueJS from "laravel-permission-to-vuejs";

const pinia = createPinia();
const i18n = createI18n({
    legacy: false,
    locale: "en",
    fallbackLocale: "en",
});

const app = createApp(App);

app.directive("optimistic", optimistic);
app.directive("autoResize", autoResize);
app.directive("numericOnly", numericOnly);
app.directive("inputResize", inputResize);

app.use(VueLazyLoad, {
    loading: "/images/imageLoading.webp",
    error: "",
    lifecycle: {
        loading: (el) => {},
        error: (el) => {},
        loaded: (el) => {}
    }
});

app.use(LaravelPermissionToVueJS);

app.use(pinia).use(router).use(i18n).mount("#app");
