import { defineStore } from "pinia";
import { updateProfile, uploadAvatar } from "../services/account";
export const useAccountStore = defineStore("account", {
    state: () => ({
    }),
    getters: {

    },
    actions: {
        async dispatchUpdateProfile(formData) {
            await updateProfile(formData);
        },
        async dispatchUploadAvatar(formData) {
            await uploadAvatar(formData);
        },
    },
});
