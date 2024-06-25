import { createRouter, createWebHistory } from "vue-router";
import routes from "./routes";
import { useEventBus } from "@/eventBus";

const router = createRouter({
    history: createWebHistory("/trip/cart"),
    routes,
});
const { emitEvent } = useEventBus();
router.beforeEach(async (to, from, next) => {
    document.title = `Travel Engine - ${to.meta.title}`;
    next();
});

export default router;
