import { importWordpressPages, importWordpressPosts, importWordpressTrips } from "@/services/import";
import { defineStore } from "pinia";

export const useImportStore = defineStore("useImportStore", {
    state: () => ({
        websiteUrl: "",
        allPosts: null,
        postCount: 0,

        allPages: null,
        pageCount: 0,

        allTours: null,
        tourCount: 0,

        importedCount: 0,
        importProgress: 0,
        importErrors: [],
        batchSize: 5,
        importType: null,
        step: 1,
    }),

    getters: {

    },

    actions: {
        async dispatchFetchPosts() {
            let posts = [];
            const response = await fetch(`${this.websiteUrl}/wp-json/tripcart/v1/posts`);
            posts = await response.json();
            this.allPosts = posts;
            this.postCount = posts.length;
        },

        async dispatchFetchPages() {
            let pages = [];
            const response = await fetch(`${this.websiteUrl}/wp-json/tripcart/v1/pages`);
            pages = await response.json();
            this.allPages = pages;
            this.pageCount = pages.length;
        },


        async dispatchPostImport() {
            const posts = this.allPosts;
            const batchSize = this.batchSize; // Define batch size

            for (let i = 0; i < posts.length; i += batchSize) {
                const batch = posts.slice(i, i + batchSize);
                try {
                    const response = await importWordpressPosts({
                        posts: batch,
                    });
                    this.importedCount += batch.length;
                    this.importProgress = Math.round(
                        (this.importedCount / posts.length) * 100,
                    );
                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {
                    if (this.importedCount === posts.length) {
                        alert("All posts imported successfully");
                        // toast.success("All posts imported successfully");
                    } else if (this.importErrors.length > 0) {
                        // toast.error("Some posts failed to import");
                        alert("Some posts failed to import");
                    }
                }
            }
        },

        async dispatchPageImport() {
            const pages = this.allPages;
            // const importedCount = ref(0);
            // const importErrors = ref([]);
            const batchSize = this.batchSize; // Define batch size

            for (let i = 0; i < pages.length; i += batchSize) {
                const batch = pages.slice(i, i + batchSize);
                try {
                    const response = await importWordpressPages({
                        pages: batch,
                    });
                    // importedCount.value += batch.length;
                    // importProgress.value = Math.round(
                    //     (importedCount.value / pages.length) * 100,
                    // );
                } catch (error) {
                    // importErrors.value.push({
                    //     batch,
                    //     error: error.response?.data?.message || "Batch import failed",
                    // });
                } finally {
                    // if (importedCount.value === pages.length) {
                    //     toast.success("All pages imported successfully");
                    // } else if (importErrors.value.length > 0) {
                    //     toast.error("Some pages failed to import");
                    // }
                }
            }
        },

        async dispatchTourImport() {
            const trips = this.allTours;
            // const importedCount = ref(0);
            // const importErrors = ref([]);
            const batchSize = 5; // Define batch size

            for (let i = 0; i < trips.length; i += batchSize) {
                const batch = trips.slice(i, i + batchSize);
                try {
                    const response = await importWordpressTrips({
                        trips: batch,
                    });
                    // importedCount.value += batch.length;
                    // importProgress.value = Math.round(
                    //     (importedCount.value / trips.length) * 100,
                    // );
                } catch (error) {
                    // importErrors.value.push({
                    //     batch,
                    //     error: error.response?.data?.message || "Batch import failed",
                    // });
                } finally {
                    // if (importedCount.value === trips.length) {
                    //     toast.success("All trips imported successfully");
                    // } else if (importErrors.value.length > 0) {
                    //     toast.error("Some trips failed to import");
                    // }
                }
            }
        }

    }

});
