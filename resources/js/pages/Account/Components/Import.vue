<script setup lang="ts">
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import { ref } from "vue";

import { useAccountStore } from "@/store/account.store.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import { importWordpressPosts } from "@/services/import";
import { url } from "@vuelidate/validators";
const store = useAccountStore();
const toast = createToaster();
const loading = ref(false);

export type ImportUrl = {
    post_url: [string];
};

const validationErrors = ref<ImportUrl>(<ImportUrl>{});

const successMessage = ref({
    post_url: "",
});
const post_url = ref("");

const enablePostImport = ref(false);
const postImporting = ref(false);
async function checkEndpoint(e) {
    enablePostImport.value = false;
    const url = e.target.value;
    if (!url) {
        return;
    }
    loading.value = true;
    const urlPattern = /^https:\/\/[^\/]+\/[^\/]+\/wp-json\/wp\/v2\/posts/;
    if (!urlPattern.test(url)) {
        validationErrors.value = <ImportUrl>{
            post_url: ["Invalid URL format"],
        };
        loading.value = false;
        return;
    } else {
        validationErrors.value = <ImportUrl>{};
        try {
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            const data = await response.json();
            const postCount = Array.isArray(data) ? data.length : 0;
            if (postCount !== 0) {
                enablePostImport.value = true;
            }
            successMessage.value.post_url = `Successfully fetched ${postCount} posts`;
        } catch (error) {
            validationErrors.value = <ImportUrl>{
                post_url: ["Failed to fetch data from the endpoint"],
            };
            toast.error("Failed to fetch data from the endpoint");
        }
    }
    loading.value = false;
}
async function importPosts() {
    postImporting.value = true;
    try {
        const response = await importWordpressPosts({
            url: post_url.value,
        });
        if (response.data.status === "success") {
            post_url.value = "";
            successMessage.value.post_url = "";
            enablePostImport.value = false;
            toast.success(response.data.message);
        } else {
            toast.error("Failed to import posts");
        }
    } catch (error) {
        toast.error("Failed to import posts");
    } finally {
        postImporting.value = false;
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
                            @click.prevent="importPosts"
                            :disabled="!enablePostImport"
                            :loading="postImporting"
                            class="py-[11px] absolute top-2/4 -translate-y-2/4 right-0 inline-flex gap-2 items-center font-normal text-sm px-6 rounded-l-none"
                        >
                            Import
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
                </div>
            </div>
        </form>
    </div>
</template>
