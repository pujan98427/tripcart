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

        batchSize: 5,
        importType: null,
        step: 1,
        importTime: null,

        // Loading
        fetchPostLoading: true,
        fetchPageLoading: false,
        fetchTourLoading: false,
        importing: false,
        disableImportBtn: true,

        postImportedCount: 0,
        pageImportedCount: 0,

        importProgress: 0,
        importErrors: [],
    }),

    getters: {
        getImportProgress() {
            const totalItems = this.postCount + this.pageCount;
            if (totalItems === 0) return 0;

            // Calculate separate progress for posts and pages
            const postsProgress = this.postCount > 0 ? (this.postImportedCount / this.postCount) * 100 : 0;
            const pagesProgress = this.pageCount > 0 ? (this.pageImportedCount / this.pageCount) * 100 : 0;

            // Take the average of both progresses
            const averageProgress = (postsProgress + pagesProgress) / 2;

            return Math.round(Math.min(averageProgress, 100));
        }
    },

    actions: {
        async dispatchFetchPosts() {
            this.fetchPostLoading = true;
            let posts = [];
            const response = await fetch(`${this.websiteUrl}/wp-json/tripcart/v1/posts`);
            posts = await response.json();
            this.allPosts = posts;
            this.postCount = posts.length;
            this.fetchPostLoading = false;
        },

        async dispatchFetchPages() {
            this.fetchPageLoading = true;
            let pages = [];
            const response = await fetch(`${this.websiteUrl}/wp-json/tripcart/v1/pages`);
            pages = await response.json();
            this.allPages = pages;
            this.pageCount = pages.length;
            this.fetchPageLoading = false;

            this.calculatePostPageImportTime();
        },
        async dispatchFetchTours() {
            this.fetchPageLoading = true;
            let pages = [];
            const response = await fetch(`${this.websiteUrl}/wp-json/tripcart/v1/trips`);
            pages = await response.json();
            this.allPages = pages;
            this.pageCount = pages.length;
            this.fetchPageLoading = false;

            this.calculateTourImportTime();
        },

        async calculateTourImportTime() {
            const trips = this.allTours;
            const batchSize = this.batchSize;
            const totalBatches = Math.ceil(trips.length / batchSize);
            const timePerBatch = 0.5; // 0.5 seconds per batch
            const totalTime = totalBatches * timePerBatch;
            this.importTime = totalTime;
        },

        async calculatePostPageImportTime() {
            const posts = this.allPosts;
            const batchSize = this.batchSize;
            const totalBatches = Math.ceil(posts.length / batchSize);
            const timePerBatch = 0.5; // 0.5 seconds per batch
            const totalTime = totalBatches * timePerBatch;
            this.importTime = totalTime;
        },

        async dispatchPostImport() {
            this.importing = true;
            const posts = this.allPosts;
            const batchSize = this.batchSize;

            for (let i = 0; i < posts.length; i += batchSize) {
                const batch = posts.slice(i, i + batchSize);
                try {
                    const response = await importWordpressPosts({
                        posts: batch,
                    });
                    this.postImportedCount += batch.length;

                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {

                }
            }
        },

        async dispatchPageImport() {
            const pages = this.allPages;
            const batchSize = this.batchSize;

            for (let i = 0; i < pages.length; i += batchSize) {
                const batch = pages.slice(i, i + batchSize);
                try {
                    const response = await importWordpressPages({
                        pages: batch,
                    });
                    this.pageImportedCount += batch.length;
                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {
                    this.importing = false;
                }
            }
        },

        async dispatchTourImport() {
            const trips = this.allTours;
            const batchSize = 5;

            for (let i = 0; i < trips.length; i += batchSize) {
                const batch = trips.slice(i, i + batchSize);
                try {
                    const response = await importWordpressTrips({
                        trips: batch,
                    });
                    // importedCount.value += batch.length;

                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {

                }
            }
        }

    }

});
