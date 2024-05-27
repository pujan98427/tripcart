import { defineStore } from "pinia";
import {
    updateProfile,
    checkUsername,
    getAgencyProfile, updateAgencyProfile, updatePassword, deleteAgencyProfile
} from "../services/account";
import { getCountries, getTimezones } from "../services/other";
import { Country, Timezone } from "../services/other/types";
import { Agency } from "../services/account/types";
export const useAccountStore = defineStore("account", {
    state: () => ({
        timezones: [] as Timezone[],
        countries: [] as Country[],
        companyProfile: [] as Agency[],
    }),
    getters: {

    },
    actions: {
        async dispatchGetCountries() {
            const response = await getCountries();
            this.countries = response.data.data;
        },
        async dispatchGetTimezones() {
            const response = await getTimezones();
            this.timezones = response.data.data;
        },
        async dispatchUpdateProfile(formData) {
            return await updateProfile(formData);
        },
        async dispatchCheckUsername(formData) {
            return await checkUsername(formData);
        },

        async dispatchUpdateAgencyProfile(formData: Agency) {
            return await updateAgencyProfile(formData);
        },
        async dispatchGetAgencyProfile() {
            const response =  await getAgencyProfile();
            this.companyProfile = response.data.data;
        },
        async dispatchChangePassword(formData) {
            return await updatePassword(formData);
        },

        async dispatchDeleteAgencyProfile(formData) {
            return await deleteAgencyProfile(formData);
        },
    },
});
