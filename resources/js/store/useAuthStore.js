import { computed, ref } from "vue";

import { defineStore } from "pinia";
import { decipher } from "@/helpers/decipherhelper.js";

export const useAuthStore = defineStore("useAuthStore", () => {
    const fetched = ref(false);
    const authenticated = ref(false);
    const user = ref({
        name: "",
        email: "",
        email_verified: false,
        avatar: "",
        agency_configured: false,
        signature: ''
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

    const fetchUser = () => {
        fetched.value = true;
        axios
            .get("/api/v1/user")
            .then((res) => {
                const deciphered = decipher(import.meta.env.VITE_TRAVEL_SASS_SIGNATURE, res.data.data.signature);
                if (['travel_admin', 'travel_agent'].includes(deciphered)) {
                    user.value = res.data.data;
                    authenticated.value = true;
                }
            })
            .catch((err) => {
                console.log(err);
            });
    };

    const getUser = () => {
        return new Promise((resolve, reject) => {
            axios
                .get("/api/v1/user")
                .then((data) => {
                    user.value = data.data;
                    resolve(user);
                })
                .catch((error) => {
                    reject(error);
                })
                .finally(() => {});
        });
    };

    const deAuthenticateUser = () => {
        authenticated.value = false;
        fetched.value = false;
        user.value = {
            name: "",
            email: "",
            email_verified: false,
            avatar: "",
            agency_configured: false,
        };
    };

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
