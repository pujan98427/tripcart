import { defineStore } from "pinia";
import { getSeoData } from "../services/seo";

export const useSeoStore = defineStore("seo", {
    state: () => ({
        seoData: [],
    }),
    getters: {

    },
    actions: {
        async dispatchGetSeoData() {
            const response =  await getSeoData();
            this.seoData = response.data.data;
        },
    },
});
