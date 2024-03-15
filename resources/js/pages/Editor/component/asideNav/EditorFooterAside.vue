<script setup lang="ts">
import {
    DeleteSvg,
    FooterSvg,
    SettingSvg,
} from "../../helpers/editorAsideSvgImporter";
import { useBuilderStore } from "@/store/useBuilderStore.js";
const builderStore = useBuilderStore();
</script>

<template>
    <div class="pt-6">
        <div class="flex items-center justify-between text-sm px-6">
            <span class="font-semibold"> Footer </span>
            <span class="text-base-50">
                <SettingSvg />
            </span>
        </div>
        <ul class="space-y-2 px-4 py-6">
            <li
                class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group"
            >
                <span class="flex items-center gap-2">
                    <FooterSvg />
                    Top Header
                </span>
                <span
                    class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2"
                >
                    <DeleteSvg
                        class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100 group-hover:visible"
                    />
                    <SettingSvg />
                </span>
            </li>
            <li
                class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group"
            >
                <span class="flex items-center gap-2">
                    <FooterSvg />
                    Info Footer
                </span>
                <span
                    class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2"
                >
                    <DeleteSvg
                        class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100 group-hover:visible"
                    />
                    <SettingSvg />
                </span>
            </li>
        </ul>
    </div>
    
</template>
