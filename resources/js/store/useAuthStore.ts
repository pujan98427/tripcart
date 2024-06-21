import { computed, ref } from "vue";

import { decipher } from "@/helpers/decipherhelper.js";
import { defineStore } from "pinia";
import { fetchUserData } from "@/services/account/index.ts";
import { useRouter } from "vue-router";
import type { Profile } from "../services/account/types";

export const useAuthStore = defineStore("useAuthStore", () => {
    const fetched = ref(false);
    const authenticated = ref(false);
    const user = ref<Profile>(<Profile>{});
    const router = useRouter();

    const isAuthenticated = computed(() => {
        if (localStorage.getItem('isAuthenticated')) {
            return [true, 'true'].includes(localStorage.getItem('isAuthenticated'));
        }
        return authenticated.value;
    });

    const isFetched = computed(() => {
        return fetched.value;
    });

    const isVerified = computed(() => {
        if (localStorage.getItem('isVerified')) {
            return [true, 'true'].includes(localStorage.getItem('isVerified'));
        }
        // return user.value.email_verified;
        return false;
    });

    const isAgencyConfigured = computed(() => {
        if (localStorage.getItem('isAgencyConfigured')) {
            return [true, 'true'].includes(localStorage.getItem('isAgencyConfigured'));
        }
        return user.value.agency_configured;
    });

    const getAvatar = computed(() => {
        return user.value.avatar;
    });

    const fetchUser = async () => {
        fetched.value = true;
        await fetchData();
    };

    const getUser = () => {
        return new Promise((resolve, reject) => {
            try {
                fetchData().then(r => resolve(user));
            } catch (error) {
                reject(error);
            }

        });
    };
    async function fetchData() {
        try {
            const response = await fetchUserData();
            const deciphered = decipher(
                import.meta.env.VITE_TRAVEL_SASS_SIGNATURE,
                response.data.data.signature,
            );
            if (["travel_admin", "travel_agent"].includes(deciphered)) {
                user.value = response.data.data;
                authenticated.value = true;
                fetched.value = true;
                let isVerified = response?.data?.data?.email_verified ?? false;
                let isAgencyConfigured = response?.data?.data?.agency_configured ?? false;
                localStorage.setItem('isAuthenticated', 'true');
                localStorage.setItem('isVerified', isVerified.toString());
                localStorage.setItem('isAgencyConfigured', isAgencyConfigured.toString());
            } else {
                clearAuthLocalStates();
            }
        } catch (error) {
            clearAuthLocalStates();
            console.log(error);
        }
    }
    async function deAuthenticateUser() {
        clearAuthLocalStates();
        user.value = <Profile>{};
        authenticated.value = false;
    }

    function clearAuthLocalStates() {
        localStorage.removeItem('isAuthenticated');
        localStorage.removeItem('isVerified');
        localStorage.removeItem('isAgencyConfigured');
        router.push({ name: "login" });
    }

    return {
        user,
        fetchUser,
        getUser,
        isAuthenticated,
        isFetched,
        isVerified,
        deAuthenticateUser,
        isAgencyConfigured,
        getAvatar,
    };
});
