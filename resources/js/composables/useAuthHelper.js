import { useAuthStore } from "@/store/useAuthStore.js";
import { useRouter } from "vue-router";

export default function useAuthHelper() {
    const router = useRouter();

    const authStore = useAuthStore();

    const redirectIfAuthenticated = () => {
        if (!authStore.isVerified) {
            return router.push({
                name: "verify-email",
            });
        }

        if (!authStore.isAgencyConfigured) {
            return router.push({
                name: "agency-details",
            });
        }

        if (
            authStore.isVerified &&
            authStore.isAgencyConfigured &&
            authStore.isAuthenticated
        ) {
            return router.push({
                name: "dashboard",
            });
        }
    };

    return {
        redirectIfAuthenticated,
    };
}
