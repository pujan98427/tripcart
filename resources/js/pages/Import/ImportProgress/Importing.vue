<script setup lang="ts">
import ImportingContentSvg from "@/svgs/ImportingContentSvg.vue";
import { ExclamationTriangleIcon } from "@heroicons/vue/24/outline";
</script>

<template>
    <div
        class="rounded-xl border border-alert-yellow p-4 bg-[#F790090F] my-4"
    >
        <div class="flex gap-4">
            <ExclamationTriangleIcon class="h-6 w-6 text-alert-yellow" />
            <p class="text-base text-base-100 leading-6">
                <span class="font-semibold">Warning: </span>
                Closing this window may cause the import to fail. Please wait
                until the process is complete.
            </p>
        </div>
    </div>
    <div class="space-y-6">
        <div class="text-center">
            <div class="space-y-1">
                <h3 class="text-base-100 text-xl font-semibold leading-8">
                    Importing Content
                </h3>
                <p class="text-base-70 text-sm font-normal leading-7">
                    Move your content with precision—fast, reliable, and
                    seamless.
                </p>
            </div>
        </div>
        <div class="flex justify-center">
            <ImportingContentSvg />
        </div>
    </div>
</template>
