<script setup lang="ts">
import ImageIndentLeftSvg from "@/svgs/ImageIndentLeftSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import ClockSvg from "@/svgs/ClockSvg.vue";
import Button from "@/components/Button.vue";
import { useImportStore } from "@/store/import.store";
import { ref } from "vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const importStore = useImportStore();
const emit = defineEmits(["next", "restart", "close-modal"]);

const importData = async () => {
    // emit("next");
    if (importStore.importType.type === "wp-post-page") {
        await importStore.dispatchPostImport();
        // await importStore.dispatchPageImport();
    }
    if (importStore.importType.type === "wp-travel-engine") {
        await importStore.dispatchTourImport();
    }
};
</script>

<template>
    <div class="space-y-4 pb-6 mb-8 border-b border-base-20">
        <template v-if="importStore.importType.type === 'wp-post-page'">
            <div class="rounded border border-base-20 p-4">
                <div class="flex items-center gap-2">
                    <ImageIndentLeftSvg class="h-5 w-5" />
                    <p class="text-base-100 text-base leading-6 flex">
                        <SpinnerSvg1
                            class="mt-1 mr-1"
                            v-if="importStore.fetchPostLoading"
                        />
                        <span v-else class="font-semibold mr-1">{{
                            importStore.postCount
                        }}</span>
                        Posts Found
                    </p>
                </div>
            </div>
            <div class="rounded border border-base-20 p-4">
                <div class="flex items-center gap-2">
                    <FileSvg class="h-5 w-5 text-base-50" />
                    <p class="text-base-100 text-base leading-6 flex">
                        <SpinnerSvg1
                            class="mt-1 mr-1"
                            v-if="importStore.fetchPostLoading"
                        />
                        <span v-else class="font-semibold mr-1">{{
                            importStore.pageCount
                        }}</span>
                        Pages Found
                    </p>
                </div>
            </div>
        </template>
        <template
            v-else-if="importStore.importType.type === 'wp-travel-engine'"
        >
            <div class="rounded border border-base-20 p-4">
                <div class="flex items-center gap-2">
                    <FileSvg class="h-5 w-5 text-base-50" />
                    <p class="text-base-100 text-base leading-6 flex">
                        <SpinnerSvg1
                            class="mt-1 mr-1"
                            v-if="importStore.fetchTourLoading"
                        />
                        <span v-else class="font-semibold mr-1">{{
                            importStore.tourCount
                        }}</span>
                        Tours Found
                    </p>
                </div>
            </div>
        </template>
        <div class="rounded border border-base-20 p-4">
            <div class="flex items-center gap-2">
                <ClockSvg class="h-5 w-5 text-base-50" />
                <p class="text-base-100 text-base leading-6 flex">
                    <SpinnerSvg1
                        class="mt-1 mr-1"
                        v-if="importStore.importTime == null"
                    />
                    <span v-else class="font-semibold mr-1"
                        >~{{ importStore.importTime?.toFixed(1) }}</span
                    >
                    Minutes Estimate Time
                </p>
            </div>
        </div>
        <!-- <p class="" v-if="importStore.fetchError">
            {{ importStore.fetchError }}
        </p> -->
    </div>
    <div class="w-full flex justify-center">
        <Button
            :disabled="importStore.disableImportBtn"
            :loading="importStore.importing"
            class="px-14"
            @click.prevent="importData"
            >Confirm & Start</Button
        >
    </div>
</template>
