import { computed, ref } from "vue";

import { decipher } from "@/helpers/decipherhelper.js";
import { defineStore } from "pinia";
import { Profile } from "@/services/account/types.ts";
import axios from "axios";
import { fetchUserData } from "@/services/account/index.ts";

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
        if (localStorage.getItem('isAuthenticated')) {
            return [true,'true'].includes(localStorage.getItem('isAuthenticated'));
        }
        return authenticated.value;
    });

    const isFetched = computed(() => {
        return fetched.value;
    });

    const isVerified = computed(() => {
        if (localStorage.getItem('isVerified')) {
            return [true,'true'].includes(localStorage.getItem('isVerified'));
        }
        return user.value.email_verified;
    });

    const isAgencyConfigured = computed(() => {
        if (localStorage.getItem('isAgencyConfigured')) {
            return [true,'true'].includes(localStorage.getItem('isAgencyConfigured'));
        }
        return user.value.agency_configured;
    });

    const getAvatar = computed(() => {
        return user.value.avatar;
    });

    const fetchUser = () => {
        fetched.value = true;
        // eslint-disable-next-line no-undef
        fetchData();
    };

    const getUser = () => {
        return new Promise((resolve, reject) => {
            // eslint-disable-next-line no-undef
            try{
                fetchData();
                resolve(user);
            }catch(error){
                reject(error);
            }

        });
    };
    async function fetchData() {
        try{
            const response = await fetchUserData();
            const deciphered = decipher(
                import.meta.env.VITE_TRAVEL_SASS_SIGNATURE,
                response.data.data.signature,
            );
            if (["travel_admin", "travel_agent"].includes(deciphered)) {
                user.value = response.data.data;
                authenticated.value = true;
                fetched.value = true;
                localStorage.setItem('isAuthenticated','true');
                let isVerified = response?.data?.data?.email_verified??false;
                localStorage.setItem('isVerified',isVerified.toString());
                let isAgencyConfigured = response?.data?.data?.agency_configured??false;
                localStorage.setItem('isAgencyConfigured',isAgencyConfigured.toString());
            }else{
                localStorage.setItem('isAuthenticated','false');
                localStorage.setItem('isVerified','false');
                localStorage.setItem('isAgencyConfigured','false');
            }
        }catch (error){
            localStorage.removeItem('isAuthenticated');
            localStorage.removeItem('isVerified');
            localStorage.removeItem('isAgencyConfigured');
            console.log(error);
        }
    }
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
        localStorage.removeItem('isAuthenticated');
        localStorage.removeItem('isVerified');
        localStorage.removeItem('isAgencyConfigured');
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
