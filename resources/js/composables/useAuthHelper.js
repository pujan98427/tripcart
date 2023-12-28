import { useAuthStore } from "@/store/useAuthStore.js";
import { useRouter } from "vue-router";

export default function useAuthHelper() {
    const router = useRouter();

    const authStore = useAuthStore();

    const redirectIfAuthenticated = () => {
        if (!authStore.isVerified) {
            router.push({
                name: "verify-email",
            });
        }

        if (!authStore.isAgencyConfigured) {
            router.push({
                name: "agency-details",
            });
        }

        if (
            authStore.isVerified &&
            authStore.isAgencyConfigured &&
            authStore.isAuthenticated
        ) {
            router.push({
                name: "dashboard",
            });
        }
    };

    return {
        redirectIfAuthenticated,
    };
}
