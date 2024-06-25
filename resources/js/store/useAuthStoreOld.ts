import { computed, ref } from "vue";

import { decipher } from "@/helpers/decipherhelper.js";
import { defineStore } from "pinia";
import { fetchUserData } from "@/services/account/index.ts";
import type { Profile } from "../services/account/types";
import { login } from "../services/auth";
import useAuthHelper from "@/composables/useAuthHelper";


export const useAuthStore = defineStore("useAuthStore", () => {
    const user = ref<Profile>(<Profile>{});
    const { redirectIfAuthenticated } = useAuthHelper();


    const isAuthenticated = computed(() => {
        return JSON.parse(localStorage.getItem('isAuthenticated'));
    });

    const isVerified = computed(() => {
        return JSON.parse(localStorage.getItem('isVerified'));
    });

    const isAgencyConfigured = computed(() => {
        return JSON.parse(localStorage.getItem('isAgencyConfigured'));
    });

    const getAvatar = computed(() => {
        return user.value.avatar;
    });

    const getUser = computed(() => {
        return user.value;
    });

    async function dispatchLogin(payload: any) {
        const response = await login(payload);
        await fetchUser();
        return response;
    }

    async function fetchUser() {
        console.log('fetchUser')
        try {
            const response = await fetchUserData();
            const deciphered = decipher(
                import.meta.env.VITE_TRAVEL_SASS_SIGNATURE,
                response.data.data.signature,
            );
            if (["travel_admin", "travel_agent"].includes(deciphered)) {
                user.value = response.data.data;
                let isVerified = response?.data?.data?.email_verified ?? false;
                let isAgencyConfigured = response?.data?.data?.agency_configured ?? false;
                await setAuthSession(isVerified, isAgencyConfigured);
                redirectIfAuthenticated();
            }
        } catch (error) {
            clearAuthSession();
        }
    }

    async function setAuthSession(isVerified, isAgencyConfigured) {
        localStorage.setItem('isAuthenticated', JSON.stringify(true));
        localStorage.setItem('isVerified', JSON.stringify(isVerified));
        localStorage.setItem('isAgencyConfigured', JSON.stringify(isAgencyConfigured));
    }

    function clearAuthSession() {
        localStorage.removeItem('isAuthenticated');
        localStorage.removeItem('isVerified');
        localStorage.removeItem('isAgencyConfigured');
        user.value = <Profile>{};
    }

    return {
        user,
        getUser,
        isAuthenticated,
        isVerified,
        isAgencyConfigured,
        getAvatar,
        fetchUser,
        dispatchLogin,
        clearAuthSession
    };
});
