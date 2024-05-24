import { computed, ref } from "vue";

import { decipher } from "@/helpers/decipherhelper.js";
import { defineStore } from "pinia";
import { fetchUserData } from "@/services/account/index.ts";
import { Profile } from "@/services/account/types.ts";
export const useAuthStore = defineStore("useAuthStore", () => {
    const fetched = ref(false);
    const authenticated = ref(false);
    const user = ref<Profile>({
        name: "",
        first_name: "",
        last_name: "",
        email: "",
        email_verified: false,
        avatar: "",
        agency_configured: false,
        signature: "",
        domain: "",
        currency: "",
        has_custom_domain: false,
        custom_domain: "",
        agency_domain: "",
    });

    const isAuthenticated = computed(() => {
        return authenticated.value;
    });

    const isFetched = computed(() => {
        return fetched.value;
    });

    const isVerified = computed(() => {
        return user.value.email_verified;
    });

    const isAgencyConfigured = computed(() => {
        return user.value.agency_configured;
    });

    const getAvatar = computed(() => {
        return user.value.avatar;
    });

    const fetchUser = async () => {
        fetched.value = true;
        const response = await fetchUserData();
        const deciphered = decipher(
            import.meta.env.VITE_TRAVEL_SASS_SIGNATURE,
            response.data.data.signature,
        );
        if (["travel_admin", "travel_agent"].includes(deciphered)) {
            user.value = response.data.data;
            authenticated.value = true;
        }
    };

    const getUser =  () => {
        return new Promise((resolve, reject) => {
            const response = fetchUserData();
            try{
                const deciphered = decipher(
                    import.meta.env.VITE_TRAVEL_SASS_SIGNATURE,
                    response.data.data.signature,
                );
                if (["travel_admin", "travel_agent"].includes(deciphered)) {
                    user.value = response.data.data;
                    authenticated.value = true;
                    fetched.value = true;
                }
                resolve(user);
            }catch (error){
                reject(error);
            }
        });
    };

    function deAuthenticateUser() {
        authenticated.value = false;
        user.value = {
            name: "",
            email: "",
            email_verified: false,
            avatar: "",
            agency_configured: false,
            currency: "",
            agency_domain: "",
        };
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
