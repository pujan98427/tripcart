<script setup lang="ts">
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import { ref } from "vue";

import { useAccountStore } from "@/store/account.store";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import { importWordpressPosts } from "@/services/import";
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
const importProgress = ref(0);

async function checkEndpoint(e) {
    importProgress.value = 0;
    successMessage.value.post_url = "";
    enablePostImport.value = false;
    buttonLabel.value = "Fetching...";
    const target = e.target as HTMLInputElement;
    const url = target.value;
    if (!url) {
        return;
    }
    loading.value = true;
    const urlPattern = /\/wp-json\/wp\/v2\/posts\/?.*$/;
    if (!urlPattern.test(url)) {
        validationErrors.value = <ImportUrl>{
            post_url: ["Invalid URL format"],
        };
        loading.value = false;
        return;
    } else {
        validationErrors.value = <ImportUrl>{};
        try {
            let allPosts = [];
            let page = 1;
            let totalPages = 1;
            let postCount = 0;

            do {
                const response = await fetch(
                    `${url}?per_page=100&page=${page}`,
                );
                if (!response.ok) break;

                const posts = await response.json();
                allPosts = allPosts.concat(posts);

                totalPages = parseInt(
                    response.headers.get("X-WP-TotalPages"),
                    10,
                );
                postCount = parseInt(response.headers.get("X-WP-Total"));

                page++;
            } while (page <= totalPages);

            if (postCount !== 0) {
                enablePostImport.value = true;
                successMessage.value.post_url = `Successfully fetched ${postCount} posts`;
            }

            totalPostsData.value = allPosts;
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
}

async function importPosts() {
    loading.value = true;
    enablePostImport.value = false;
    buttonLabel.value = "Importing...";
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
    loading.value = false;
    enablePostImport.value = true;
    buttonLabel.value = "Import";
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
                            @click.prevent="importPosts"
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
            </div>
        </form>
    </div>
</template>
