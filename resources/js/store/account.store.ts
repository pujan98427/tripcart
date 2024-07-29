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
    getUserById,
    deleteAgencyUser,
    fetchAgencyUsages,
    purgeCloudflareCache,
    checkSubdomain, storeWebsiteInfo, storeAgencyAddress, storeUserAgency
} from "../services/account";
import { getCountries, getTimezones } from "../services/other";
import { Country, Timezone } from "../services/other/types";
import { Agency, ListRequestPayload, PasswordUpdate, Profile, UserAccess } from "../services/account/types";
import { createToaster } from "@/toast";
const toast = createToaster();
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
            try {
                const response =  await getAgencyProfile();
                this.companyProfile = response.data.data;
            }catch (error){
                // toast.error(error.response.data.message);
            }
        },
        async dispatchChangePassword(formData: PasswordUpdate) {
            return await updatePassword(formData);
        },

        async dispatchDeleteAgencyProfile(formData:{security_key: string}) {
            return await deleteAgencyProfile(formData);
        },

        async dispatchGetAgencyUsers(payload: ListRequestPayload) {
             const response = await getAgencyUsers(payload);
             this.users = response.data.data;
             return response;
        },

        async dispatchAddAgencyUsers(formData) {
             return await addAgencyUsers(formData);
        },

        async getUserById(userId) {
            const response = await getUserById(userId);
            return response.data.data;
        },
        async dispatchDeleteAgencyUser(userId) {
            return await deleteAgencyUser(userId);
        },
        async dispatchAgencyUsages() {
            return await fetchAgencyUsages();
        },
        async purgeCloudflareCache() {
            return await purgeCloudflareCache();
        },
        async dispatchCheckSubdomainAvailability(payload) {
            return await checkSubdomain(payload);
        },

        async dispatchStoreWebsiteInfo(payload) {
            return await storeWebsiteInfo(payload);
        },

        async dispatchStoreAgencyAddress(payload) {
            return await storeAgencyAddress(payload);
        },

        async dispatchSaveAgency(formData){
            return storeUserAgency(formData);
        }
    },
});
