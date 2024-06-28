import { createRouter, createWebHistory } from "vue-router";
import routes from "./routes";

const router = createRouter({
    history: createWebHistory("/trip/cart"),
    routes,
});

router.beforeEach(async (to, from, next) => {
    document.title = `Travel Engine - ${to.meta.title}`;
    next();
});

export default router;
