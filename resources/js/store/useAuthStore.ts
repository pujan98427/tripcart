import { computed, ref } from "vue";

import { decipher } from "@/helpers/decipherhelper.js";
import { defineStore } from "pinia";
import { Profile } from "@/services/account/types.ts";
import { fetchUserData } from "@/services/account/index.ts";
import { useRouter } from "vue-router";

export const useAuthStore = defineStore("useAuthStore", () => {
    const fetched = ref(false);
    const authenticated = ref(false);
    const user = ref<Profile>(<Profile>{});
    const router = useRouter();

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

    const fetchUser = async () => {
        fetched.value = true;
        // eslint-disable-next-line no-undef
        await fetchData();
    };

    const getUser = () => {
        return new Promise((resolve, reject) => {
            try{
                fetchData().then(r => resolve(user));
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
                clearAuthLocalStates();
            }
        }catch (error){
            clearAuthLocalStates();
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
        clearAuthLocalStates();
    }

    function clearAuthLocalStates(){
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
