import { defineStore } from "pinia";
import { deleteBlogPage, fetchPage, fetchPages, getParentData, storePage, updatePage } from "../services/page";
export const usePageStore = defineStore("page", {
    state: () => ({
        pages: [],
    }),
    getters: {

    },
    actions: {
        dispatchGetPages(payload) {
            return fetchPages(payload);
        },

        dispatchGetPage(slug) {
            return fetchPage(slug);
        },

        dispatchDeletePage(slug) {
            return deleteBlogPage(slug);
        },

        dispatchStorePage(payload) {
            return storePage(payload);
        },
        dispatchUpdatePage(slug, payload) {
            return updatePage(slug, payload);
        },
        dispatchGetParentData(slug) {
            return getParentData(slug);
        },
    },
});
