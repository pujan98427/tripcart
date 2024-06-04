import { createRouter, createWebHistory } from "vue-router";
import { decipher } from "@/helpers/decipherhelper.js";
import routes from "./routes";
import { useAuthStore } from "@/store/useAuthStore";

const router = createRouter({
    history: createWebHistory("/trip/cart"),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const authStore = useAuthStore();

    if (!authStore.isFetched) {
        await authStore.fetchUser();
    }

    document.title = `Travel Engine - ${to.meta.title}`;

    if (to.matched.some((route) => route.meta.auth === true)) {
        if (authStore.isAuthenticated) {
            if (!authStore.isVerified) {
                if (to.name.trim()!='verify-email') {
                    next({
                        name: "verify-email"
                    });
                }
                next();
            } else {
                if (!authStore.isAgencyConfigured && to.name.trim()!='agency-details') {
                    next({
                        name: "agency-details"
                    });
                }else if(authStore.isAgencyConfigured && to.name.trim()=='agency-details'){
                    next({
                        name: "dashboard"
                    });
                }
                next();
            }
        } else {
            next({
                name: "login"
            });
        }
    } else {
        next();
    }
});

// eslint-disable-next-line no-undef
axios.interceptors.response.use(
    function (response) {
        return response;
    },
    function (error) {
        if (
            [401, 419].includes(error.response.status) &&
            !error.response.request.responseURL.endsWith("api/user")
        ) {
            const authStore = useAuthStore();
            authStore.deAuthenticateUser();
            router.push({
                name: "login",
            });
        }
        return Promise.reject(error);
    },
);

export default router;
