import { defineStore } from "pinia";
import {
    updateProfile,
    checkUsername,
    getAgencyProfile,
    updateAgencyProfile,
    updatePassword,
    deleteAgencyProfile,
    getAgencyUsers,
    addAgencyUsers,
    getUserById, deleteAgencyUser
} from "../services/account";
import { getCountries, getTimezones } from "../services/other";
import { Country, Timezone } from "../services/other/types";
import { Agency, PasswordUpdate, Profile } from "../services/account/types";
export const useAccountStore = defineStore("account", {
    state: () => ({
        timezones: [] as Timezone[],
        countries: [] as Country[],
        companyProfile: {} as Agency,
        users: [] as Profile[]
    }),
    getters: {

    },
    actions: {
        async dispatchGetCountries() {
            if(!this.countries.length){
                const response = await getCountries();
                this.countries = response.data.data;
            }
        },
        async dispatchGetTimezones() {
            const response = await getTimezones();
            this.timezones = response.data.data;
        },
        async dispatchUpdateProfile(formData: Profile) {
            return await updateProfile(formData);
        },
        async dispatchCheckUsername(formData: {username:string}) {
            return await checkUsername(formData);
        },

        async dispatchUpdateAgencyProfile(formData: Agency) {
            return await updateAgencyProfile(formData);
        },
        async dispatchGetAgencyProfile() {
            const response =  await getAgencyProfile();
            this.companyProfile = response.data.data;
        },
        async dispatchChangePassword(formData: PasswordUpdate) {
            return await updatePassword(formData);
        },

        async dispatchDeleteAgencyProfile(formData:{security_key: string}) {
            return await deleteAgencyProfile(formData);
        },

        async dispatchGetAgencyUsers(filter:string, perPage:number) {
             const response = await getAgencyUsers(filter, perPage);
             this.users = response.data.data.data;
        },

        async dispatchAddAgencyUsers(formData: Profile) {
             return await addAgencyUsers(formData);
        },

        async getUserById(userId) {
            const response = await getUserById(userId);
            console.log(response.data.data)
            return response.data.data;
        },
        async dispatchDeleteAgencyUser(userId) {
            return await deleteAgencyUser(userId);
        },
    },
});
