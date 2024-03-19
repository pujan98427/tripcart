<script setup lang="ts">
import {
    DeleteSvg,
    FooterSvg,
    SettingSvg,
} from "../../helpers/editorAsideSvgImporter";
import { useBuilderStore } from "@/store/useBuilderStore.js";
const builderStore = useBuilderStore();
const settingClick = (block)=>{
    builderStore.changeSettingTab(block);
};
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
                v-for="(footerblock, index) in builderStore.footerBlocks"
                class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group"
                :key="footerblock.id"
            >
                <span class="flex items-center gap-2">
                    <FooterSvg/>
                    <a :href="`#${footerblock.id}`">
                        {{ footerblock.name }}
                    </a>
                </span>
                <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2 cursor-pointer">
                    <SettingSvg  class="hover:text-primary-100" @click="settingClick(footerblock)"/>
                </span>
            </li>
        </ul>
    </div>
</template>
