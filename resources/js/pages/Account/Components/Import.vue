<script setup lang="ts">
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import { ref } from "vue";

import { useAccountStore } from "@/store/account.store";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import {
    importWordpressPosts,
    importWordpressPages,
    importWordpressTrips,
} from "@/services/import";
import { url } from "@vuelidate/validators";

const store = useAccountStore();
const toast = createToaster();
const loading = ref(false);

export interface ImportUrl {
    post_url: string[];
}

const validationErrors = ref<ImportUrl>(<ImportUrl>{});
const successMessage = ref({ post_url: "" });
const post_url = ref("");
const enablePostImport = ref(false);
const buttonLabel = ref("Import");
const totalPostsData = ref([]);
const totalPostsCount = ref(0);

const totalPagesData = ref([]);
const totalPagesCount = ref(0);

const totalTripsData = ref([]);
const totalTripsCount = ref(0);

const importProgress = ref(0);

async function checkEndpoint(e) {
    loading.value = true;

    importProgress.value = 0;
    successMessage.value.post_url = "";
    enablePostImport.value = false;
    buttonLabel.value = "Fetching...";

    const url = post_url.value;
    if (!url) {
        this.loading = false;
        this.buttonLabel = "Import";

        return;
    }
    const trimmedUrl = new URL(url);
    const rootDomain = `${trimmedUrl.protocol}//${trimmedUrl.hostname}`;
    const postEndpoint = `${rootDomain}/wp-json/tripcart/v1/posts`;
    const pageEndpoint = `${rootDomain}/wp-json/tripcart/v1/pages`;
    const tripEndpoint = `${rootDomain}/wp-json/tripcart/v1/trips`;
    try {
        await fetchPosts(postEndpoint);
        await fetchPages(pageEndpoint);
        await fetchTrips(tripEndpoint);
        if (totalPostsCount.value !== 0) {
            successMessage.value.post_url = `Successfully fetched ${totalPostsCount.value} posts, ${totalPagesCount.value} pages and ${totalTripsCount.value} trips`;
        }
        enablePostImport.value = true;
        validationErrors.value = <ImportUrl>{};
    } catch (error) {
        validationErrors.value = <ImportUrl>{
            post_url: ["Failed to fetch data from the endpoint"],
        };
        toast.error("Failed to fetch data from the endpoint");
    } finally {
        loading.value = false;
        buttonLabel.value = "Import";
    }
}

const fetchPosts = async (url) => {
    let posts = [];
    const response = await fetch(`${url}`);
    posts = await response.json();
    totalPostsData.value = posts;
    totalPostsCount.value = posts.length;
};

const fetchPages = async (url) => {
    let pages = [];
    const response = await fetch(`${url}`);
    pages = await response.json();
    totalPagesData.value = pages;
    totalPagesCount.value = pages.length;
};

const fetchTrips = async (url) => {
    let trips = [];
    const response = await fetch(`${url}`);
    trips = await response.json();
    totalTripsData.value = trips;
    totalTripsCount.value = trips.length;
};

const importData = async () => {
    loading.value = true;
    enablePostImport.value = false;
    buttonLabel.value = "Importing...";

    await importPosts();
    await importPages();
    await importTrips();

    loading.value = false;
    enablePostImport.value = true;
    buttonLabel.value = "Import";
};

async function importPosts() {
    const posts = totalPostsData.value;
    const importedCount = ref(0);
    const importErrors = ref([]);
    const batchSize = 5; // Define batch size

    for (let i = 0; i < posts.length; i += batchSize) {
        const batch = posts.slice(i, i + batchSize);
        try {
            const response = await importWordpressPosts({
                posts: batch,
            });
            importedCount.value += batch.length;
            importProgress.value = Math.round(
                (importedCount.value / posts.length) * 100,
            );
        } catch (error) {
            importErrors.value.push({
                batch,
                error: error.response?.data?.message || "Batch import failed",
            });
        } finally {
            if (importedCount.value === posts.length) {
                toast.success("All posts imported successfully");
            } else if (importErrors.value.length > 0) {
                toast.error("Some posts failed to import");
            }
        }
    }
}

async function importPages() {
    const pages = totalPagesData.value;
    const importedCount = ref(0);
    const importErrors = ref([]);
    const batchSize = 5; // Define batch size

    for (let i = 0; i < pages.length; i += batchSize) {
        const batch = pages.slice(i, i + batchSize);
        try {
            const response = await importWordpressPages({
                pages: batch,
            });
            importedCount.value += batch.length;
            importProgress.value = Math.round(
                (importedCount.value / pages.length) * 100,
            );
        } catch (error) {
            importErrors.value.push({
                batch,
                error: error.response?.data?.message || "Batch import failed",
            });
        } finally {
            if (importedCount.value === pages.length) {
                toast.success("All pages imported successfully");
            } else if (importErrors.value.length > 0) {
                toast.error("Some pages failed to import");
            }
        }
    }
}

async function importTrips() {
    const trips = totalTripsData.value;
    const importedCount = ref(0);
    const importErrors = ref([]);
    const batchSize = 5; // Define batch size

    for (let i = 0; i < trips.length; i += batchSize) {
        const batch = trips.slice(i, i + batchSize);
        try {
            const response = await importWordpressTrips({
                trips: batch,
            });
            importedCount.value += batch.length;
            importProgress.value = Math.round(
                (importedCount.value / trips.length) * 100,
            );
        } catch (error) {
            importErrors.value.push({
                batch,
                error: error.response?.data?.message || "Batch import failed",
            });
        } finally {
            if (importedCount.value === trips.length) {
                toast.success("All trips imported successfully");
            } else if (importErrors.value.length > 0) {
                toast.error("Some trips failed to import");
            }
        }
    }
}
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Import</h2>
        <p class="text-base-70 text-sm mt-2">
            If your website does not reflect the changes, please clear the cache
            here. It takes 30-60 seconds to clear the cache
        </p>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6">
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Post</label
                    >
                </div>
                <div class="flex-1">
                    <div class="relative flex items-center">
                        <Input
                            type="text"
                            placeholder="Enter post api endpoint"
                            class="w-full"
                            v-model="post_url"
                            @change.prevent="checkEndpoint"
                        />
                        <Button
                            @click.prevent="importData"
                            :disabled="!enablePostImport"
                            :loading="loading"
                            class="py-[11px] absolute top-2/4 -translate-y-2/4 right-0 inline-flex gap-2 items-center font-normal text-sm px-6 rounded-l-none"
                        >
                            {{ buttonLabel ?? "Import" }}
                        </Button>
                    </div>
                    <ValidationError
                        v-if="validationErrors.post_url"
                        :errors="validationErrors.post_url"
                    />
                    <small
                        v-if="successMessage.post_url"
                        class="mt-2 text-green-600"
                    >
                        {{ successMessage.post_url }}
                    </small>
                    <br />
                    <small v-if="importProgress"
                        >Progress: {{ importProgress }}</small
                    >
                </div>
                <!-- {{ totalPostsData }} -->
            </div>
        </form>
    </div>
</template>
