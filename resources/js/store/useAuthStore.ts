import { defineStore } from "pinia";
import type { Profile } from "../services/account/types";
import { fetchUserData } from "@/services/account/index.ts";
import { decipher } from "@/helpers/decipherhelper.js";
import { login } from "../services/auth";

export const useAuthStore = defineStore("useAuthStore", {
    state: () => ({
        user: {} as Profile,
    }),

    getters: {
        isAuthenticated() {
            return JSON.parse(localStorage.getItem('isAuthenticated'));
        },
        isVerified() {
            return JSON.parse(localStorage.getItem('isVerified'));
        },
        isAgencyConfigured() {
            return JSON.parse(localStorage.getItem('isAgencyConfigured'));
        },
        getAvatar() {
            return this.user.avatar;
        },
        getUser() {
            return this.user;
        }
    },

    actions: {
        async dispatchLogin(payload: any) {
            const response = await login(payload);
            await this.fetchUser();
            return response;
        },

        async fetchUser() {
            try {
                const response = await fetchUserData();
                const deciphered = decipher(
                    //@ts-ignore
                    import.meta.env.VITE_TRAVEL_SASS_SIGNATURE,
                    response.data.data.signature,
                );
                if (["travel_admin", "travel_agent"].includes(deciphered)) {
                    this.user = response.data.data;
                    let isVerified = response?.data?.data?.email_verified ?? false;
                    let isAgencyConfigured = response?.data?.data?.agency_configured ?? false;
                    await this.setAuthSession(isVerified, isAgencyConfigured);
                    //@ts-ignore
                    window.Laravel.jsPermissions = response.data.data.permissions;
                }
            } catch (error) {
                this.clearAuthSession();
            }
        },

        async setAuthSession(isVerified, isAgencyConfigured) {
            localStorage.setItem('isAuthenticated', JSON.stringify(true));
            localStorage.setItem('isVerified', JSON.stringify(isVerified));
            localStorage.setItem('isAgencyConfigured', JSON.stringify(isAgencyConfigured));
        },

        clearAuthSession() {
            localStorage.removeItem('isAuthenticated');
            localStorage.removeItem('isVerified');
            localStorage.removeItem('isAgencyConfigured');
            this.user = <Profile>{};
        }
    }

});
