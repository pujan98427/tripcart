<script setup lang="ts">
import { ref } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import { useImportStore } from "@/store/import.store";

const websiteUrl = ref("");
const importStore = useImportStore();
const props = defineProps({
    loading: {
        type: Boolean,
        default: false,
    },
});
const emit = defineEmits([
    "next",
    "close-modal",
    "check-url",
    "restart",
    "close-modal",
]);
const checkUrl = async () => {
    try {
        emit("next");
        importStore.disableImportBtn = true;
        const trimmedUrl = new URL(websiteUrl.value);
        importStore.websiteUrl = `${trimmedUrl.protocol}//${trimmedUrl.hostname}`;
        if (importStore.importType.type === "wp-post-page") {
            await importStore.dispatchFetchPosts();
            await importStore.dispatchFetchPages();
        }
        if (importStore.importType.type === "wp-travel-engine") {
            await importStore.dispatchFetchTours();
        }
        importStore.disableImportBtn = false;
    } catch (e) {
        // alert("Could not fetch data from the provided URL");
        importStore.disableImportBtn = true;
        importStore.fetchError = "Could not fetch data from the provided URL";
        importStore.postCount = 0;
        importStore.pageCount = 0;
        importStore.tourCount = 0;
        importStore.importTime = 0;
        importStore.fetchPageLoading = false;
        importStore.fetchPostLoading = false;
        importStore.fetchTourLoading = false;
    }
};
</script>

<template>
    <div class="border-b border-base-20 pb-6 mb-8">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[232px] inline-flex items-center gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Website URL
                </label>
            </div>
            <div class="flex-1">
                <Input
                    id="website_url"
                    class="w-full"
                    type="text"
                    v-model="websiteUrl"
                    required
                />
            </div>
        </div>
    </div>
    <div class="flex justify-between">
        <button
            class="flex items-center text-sm font-medium hover:text-primary-100 gap-2 text-base-100 leading-6"
            @click="emit('close-modal')"
        >
            <span class="bg-base-20 rounded-lg p-1.5">
                <ArrowLeftSvg class="w-4 h-4" />
            </span>
            Back
        </button>
        <Button @click="checkUrl" :loading="props.loading">
            Proceed to Next Step
        </Button>
    </div>
</template>
