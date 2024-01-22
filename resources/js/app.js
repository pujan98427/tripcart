import './bootstrap';

import { createApp } from 'vue';
import App from './App.vue';
import router from './router/router.js';
import { createPinia } from 'pinia';
import { createI18n } from 'vue-i18n';
import optimistic from '@/directives/optimistic.js';

const pinia = createPinia();
const i18n = createI18n({
    legacy: false,
    locale: 'en',
    fallbackLocale: 'en',
});

const app = createApp(App);

app.directive('optimistic', optimistic);

app.use(pinia).use(router).use(i18n).mount('#app');
