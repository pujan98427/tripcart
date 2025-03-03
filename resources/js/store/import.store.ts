import { fetchData, fetchTourData, importWordpressPages, importWordpressPosts, importWordpressTrips } from "@/services/import";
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

        batchSize: 2,
        importType: null,
        step: 1,
        importTime: null,

        // Loading
        fetchPostLoading: false,
        fetchPageLoading: false,
        fetchTourLoading: false,
        importing: false,
        disableImportBtn: true,
        importSuccess: false,

        postImportedCount: 0,
        pageImportedCount: 0,
        tourImportCount: 0,

        importProgress: 0,
        importErrors: [],
        fetchError: null,
    }),

    getters: {
        getImportProgress() {
            if (this.importType.type === 'wp-post-page') {
                const totalItems = this.postCount + this.pageCount;
                if (totalItems === 0) return 0;

                // Calculate separate progress for posts and pages
                const postsProgress = this.postCount > 0 ? (this.postImportedCount / this.postCount) * 100 : 0;
                const pagesProgress = this.pageCount > 0 ? (this.pageImportedCount / this.pageCount) * 100 : 0;

                // Take the average of both progresses
                const averageProgress = (postsProgress + pagesProgress) / 2;
                return Math.round(Math.min(averageProgress, 100));
            } else if (this.importType.type === 'wp-travel-engine') {
                const totalItems = this.tourCount;
                if (totalItems === 0) return 0;

                // Calculate separate progress for posts and pages
                const toursProgress = this.tourCount > 0 ? (this.tourImportCount / this.tourCount) * 100 : 0;

                return Math.round(Math.min(toursProgress, 100));
            }
        }
    },

    actions: {
        async dispatchFetchPosts() {
            this.fetchPostLoading = true;
            let posts = [];
            const response = await fetchData({
                websiteUrl: `${this.websiteUrl}/wp-json/tripcart/v1/posts?nocache`,
            });
            posts = response.data.data;
            this.allPosts = posts;
            this.postCount = posts.length;
            this.fetchPostLoading = false;
        },

        async dispatchFetchPages() {
            this.fetchPageLoading = true;
            let pages = [];
            // const response = await fetch(`${this.websiteUrl}/wp-json/tripcart/v1/pages`);
            const response = await fetchData({
                websiteUrl: `${this.websiteUrl}/wp-json/tripcart/v1/pages?nocache`,
            });
            pages = response.data.data;
            this.allPages = pages;
            this.pageCount = pages.length;
            this.fetchPageLoading = false;

            this.calculatePostPageImportTime();
        },

        async dispatchFetchTours() {
            this.fetchTourLoading = true;
            let tours = [];
            const response = await fetchTourData({
                websiteUrl: `${this.websiteUrl}/wp-json/tripcart/v1/all-trips?nocache`,
            });
            tours = await response.data.data;
            this.allTours = tours;
            this.tourCount = tours.length;
            this.fetchTourLoading = false;

            this.calculateTourImportTime();
        },

        async calculateTourImportTime() {
            const trips = this.allTours;
            const batchSize = this.batchSize;
            const totalBatches = Math.ceil(trips.length / batchSize);
            const timePerBatch = 0.4;
            const totalTime = totalBatches * timePerBatch;
            this.importTime = totalTime;
        },

        async calculatePostPageImportTime() {
            const posts = this.allPosts;
            const pages = this.allPages;
            const batchSize = this.batchSize;
            const totalPostBatches = Math.ceil(posts.length / batchSize);
            const totalPageBatches = Math.ceil(pages.length / batchSize);
            const totalBatches = totalPostBatches + totalPageBatches;
            const timePerBatch = 0.4;
            const totalTime = totalBatches * timePerBatch;
            this.importTime = totalTime;
        },

        async dispatchPostImport() {
            this.importing = true;
            const posts = this.allPosts;
            const batchSize = this.batchSize;

            for (let i = 0; i < posts.length; i += batchSize) {
                const batch = posts.slice(i, i + batchSize);
                const startTime = performance.now();
                try {
                    const response = await importWordpressPosts({
                        posts: batch,
                    });

                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {
                    const endTime = performance.now();
                    const timeTaken = endTime - startTime;
                    this.postImportedCount += batch.length;
                    console.log(`Batch ${i / batchSize + 1} took ${timeTaken} ms`);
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
                    this.postImportedCount += batch.length;
                    this.importing = false;
                }
            }
            this.importSuccess = true;
        },

        async dispatchTourImport() {
            // const trips = this.allTours;
            const trips = [
                {
                    "title": "12 Days Everest Base Camp Trek",
                    "slug": "12-days-everest-base-camp-trek",
                    "excerpt": "",
                    "meta_title": "Everest Base Camp Trek | Itinerary and cost for 2025 and 2026",
                    "meta_description": "\"Plan your Everest Base Camp Trek for 2025 and 2026 with detailed itineraries, lowest costs, Best Time, and expert tips. Start planning today with us!\"",
                    "meta": {
                        "tour_duration": {},
                        "gallery": [
                            "https://greatadventuretreks.com/wp-content/uploads/2024/12/everest-base-camp-trek-cover.webp",
                            "https://greatadventuretreks.com/wp-content/uploads/2024/12/everest-base-camp-trek-cover.webp"
                        ],
                        "prices": [],
                        "age_range": null,
                        "destination": [],
                        "activities": [],
                        "overview": {},
                        "highlights": {},
                        "itinerary": {},
                        "includes_excludes": {},
                        "infos": {},
                        "map": {
                            "section_title": "Everest Base Camp Trekking Route Map",
                            "map_image": "https://greatadventuretreks.com/wp-content/uploads/2023/09/everest-base-camp-12-days.webp",
                            "iframe": ""
                        },
                        "faq": {},
                        "extra_services": [],
                        "accommodation": {}
                    }
                }
            ];
            const batchSize = this.batchSize;

            for (let i = 0; i < trips.length; i += batchSize) {
                const batch = trips.slice(i, i + batchSize);
                try {
                    const response = await importWordpressTrips({
                        trips: batch,
                    });
                } catch (error) {
                    this.importErrors.push({
                        batch,
                        error: error.response?.data?.message || "Batch import failed",
                    });
                } finally {
                    this.tourImportCount += batch.length;
                }
            }
            this.importSuccess = true;
        },

        async clearData() {
            this.allPosts = null;
            this.allPages = null;
            this.allTours = null;
            this.postCount = 0;
            this.pageCount = 0;
            this.tourCount = 0;
            this.postImportedCount = 0;
            this.pageImportedCount = 0;
            this.tourImportCount = 0;
            this.importProgress = 0;
            this.importErrors = [];
            this.importTime = null;
            this.importing = false;
            this.disableImportBtn = true;
            this.fetchPostLoading = false;
            this.fetchPageLoading = false;
            this.fetchTourLoading = false;
        }
    }
});
