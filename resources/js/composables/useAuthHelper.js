import {useAuthStore} from "@/store/useAuthStore.js";
import {useRouter} from "vue-router";

export default function useAuthHelper() {

    const router = useRouter();

    const authStore = useAuthStore();

    const redirectIfAuthenticated = () => {
        if (authStore.isAuthenticated) {
            router.push({
                name: "dashboard",
            });
        }
    }

    return {
        redirectIfAuthenticated
    }
}