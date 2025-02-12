<script setup lang="ts">
import ImageIndentLeftSvg from "@/svgs/ImageIndentLeftSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import ClockSvg from "@/svgs/ClockSvg.vue";
import Button from "@/components/Button.vue";
import { useImportStore } from "@/store/import.store";

const importStore = useImportStore();
const emit = defineEmits(["next"]);

const importData = async () => {
    emit("next");
    importStore.dispatchPostImport();
    importStore.dispatchPageImport();
    // importStore.dispatchTourImport();
};
</script>

<template>
    <div class="space-y-4 pb-6 mb-8 border-b border-base-20">
        <div class="rounded border border-base-20 p-4">
            <div class="flex items-center gap-2">
                <ImageIndentLeftSvg class="h-5 w-5" />
                <p class="text-base-100 text-base leading-6">
                    <span class="font-semibold">{{
                        importStore.postCount
                    }}</span>
                    Posts Found
                </p>
            </div>
        </div>
        <div class="rounded border border-base-20 p-4">
            <div class="flex items-center gap-2">
                <FileSvg class="h-5 w-5 text-base-50" />
                <p class="text-base-100 text-base leading-6">
                    <span class="font-semibold">{{
                        importStore.pageCount
                    }}</span>
                    Pages Found
                </p>
            </div>
        </div>
        <div class="rounded border border-base-20 p-4">
            <div class="flex items-center gap-2">
                <ClockSvg class="h-5 w-5 text-base-50" />
                <p class="text-base-100 text-base leading-6">
                    <span class="font-semibold">30</span>
                    Minutes Estimate Time
                </p>
            </div>
        </div>
    </div>
    <div class="w-full flex justify-center">
        <Button class="px-14" @click.prevent="importData"
            >Confirm & Start</Button
        >
    </div>
</template>
