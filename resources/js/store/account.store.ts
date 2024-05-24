import { defineStore } from "pinia";
import { updateProfile, checkUsername } from "../services/account";
import { getCountries, getTimezones } from "../services/other";
import { Country, Timezone } from "../services/other/types";
export const useAccountStore = defineStore("account", {
    state: () => ({
        timezones: [] as Timezone[],
        countries: [] as Country[],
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
    },
});
