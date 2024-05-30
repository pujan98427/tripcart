<script lang="ts" setup>
import {  ref } from "vue";
import GlobalSettingSvg from "@/svgs/GlobalSettingSvg.vue";
import PaletteSvg from "@/svgs/PaletteSvg.vue";
import TypographySvg from "@/svgs/TypographySvg.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import ColorSetting from "@/pages/Editor/component/Global/ColorSetting.vue";
import TypographySetting from "@/pages/Editor/component/Global/TypographySetting.vue";
import ButtonSetting from "@/pages/Editor/component/Global/ButtonSetting.vue";
import ScrollToTopSetting from "@/pages/Editor/component/Global/ScrollToTopSetting.vue";
import ButtonSettingSvg from "@/svgs/ButtonSettingSvg.vue";
import AlignTopArrowSvg from "@/svgs/AlignTopArrowSvg.vue";

const currentSetting = ref<string>("");
const builderStore = useBuilderStore();
const showSingleSettingTab = ref<boolean>(false);

const switchGlobalSettingsTab = () =>{
    builderStore.openGlobalSettingTab = !builderStore.openGlobalSettingTab;
    builderStore.showPageSettingTab = !builderStore.showPageSettingTab;
};

const showSingleSetting = () => {
    showSingleSettingTab.value = ! showSingleSettingTab.value;
};

const changeeGlobalSettingTab = (tab) => {
    currentSetting.value = tab;
    showSingleSetting();
};
</script>

<template>
    <ul v-if="!builderStore.openGlobalSettingTab" class="space-y-2 px-6 py-3 border-b border-base-30">
            <li class="flex justify-between items-center cursor-pointer" @click="switchGlobalSettingsTab">
                <span class="grid place-items-center w-4 relative">
                    <span
                        class="grid transition-all duration-100 opacity-100 absolute"
                    >
                      <GlobalSettingSvg />
                    </span>
                </span>
                <span class="pl-6 w-full py-2">Global Settings</span>
                <span>
                    <ChevronRightSvg />
                </span>
            </li>
    </ul>
    <ul v-if="builderStore.openGlobalSettingTab && !showSingleSettingTab">
        <li class="flex justify-between items-center cursor-pointer py-4 px-6" @click="switchGlobalSettingsTab">
            <span class="inline-block rotate-180">
                        <ChevronRightSvg />
            </span>
            <span class="ml-3 pl-3 border-l border-base-30 w-full  inline-flex items-center">
                 <span
                     class="pr-2"
                 >
                  <GlobalSettingSvg />
                </span>
                Global Settings</span>
        </li>
        <div class="border-b border-base-30"></div>
        <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6" @click="changeeGlobalSettingTab('ColorSetting')">
            <span class="grid place-items-center w-4 relative">
                <span
                    class="w-5 h-5 grid transition-all duration-100 opacity-100 absolute"
                >
                  <PaletteSvg />
                </span>
            </span>
            <span class="pl-6 w-full">Colors</span>
            <span>
                    <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div>
        <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6" @click="changeeGlobalSettingTab('TypographySetting')">
            <span class="grid place-items-center w-4 relative">
                <span
                    class="w-5 h-5 grid transition-all duration-100 opacity-100 absolute"
                >
                  <TypographySvg />
                </span>
            </span>
            <span class="pl-6 w-full">Typography</span>
            <span>
                    <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div>
        <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6" @click="changeeGlobalSettingTab('ButtonSetting')">
            <span class="grid place-items-center w-4 relative">
                <span
                    class="w-5 h-5 grid transition-all duration-100 opacity-100 absolute"
                >
                  <ButtonSettingSvg />
                </span>
            </span>
            <span class="pl-6 w-full">Button</span>
            <span>
                    <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div>
        <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6" @click="changeeGlobalSettingTab('ScrollToTopSetting')">
            <span class="grid place-items-center w-4 relative">
                <span
                    class="w-5 h-5 grid transition-all duration-100 opacity-100 absolute"
                >
                  <AlignTopArrowSvg />
                </span>
            </span>
            <span class="pl-6 w-full">Scroll To top</span>
            <span>
                    <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div>
    </ul>
    <div v-if="showSingleSettingTab">
        <div v-if="currentSetting === 'ColorSetting'">
            <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6 border-b border-base-30 cursor-pointer" @click="showSingleSetting">
                <span class="inline-block rotate-180">
                        <ChevronRightSvg />
                </span>
                <span class="ml-3 pl-3 border-l border-base-30 w-full  inline-flex items-center">
                     <span
                         class="pr-2"
                     >
                  <PaletteSvg />
                </span>
                Color Setting</span>
            </li>
            <ColorSetting />
        </div>
        <div v-else-if="currentSetting === 'TypographySetting'">
            <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6 border-b border-base-30 cursor-pointer" @click="showSingleSetting">
                <span class="inline-block rotate-180">
                        <ChevronRightSvg />
                </span>
                <span class="ml-3 pl-3 border-l border-base-30 w-full  inline-flex items-center">
                     <span
                         class="pr-2"
                     >
                  <TypographySvg />
                </span>
                Typography Setting</span>
            </li>
            <TypographySetting />
        </div>
        <div v-else-if="currentSetting === 'ButtonSetting'">
            <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6 border-b border-base-30 cursor-pointer" @click="showSingleSetting">
                <span class="inline-block rotate-180">
                        <ChevronRightSvg />
                </span>
                <span class="ml-3 pl-3 border-l border-base-30 w-full  inline-flex items-center">
                     <span
                         class="pr-2"
                     >
                  <ButtonSettingSvg />
                </span>
                Button Setting</span>
            </li>
            <ButtonSetting />
        </div>
        <div v-else-if="currentSetting === 'ScrollToTopSetting'">
            <li class="flex items-center justify-between text-sm hover:bg-[#F1F1F1] group relative py-4 px-6 border-b border-base-30 cursor-pointer" @click="showSingleSetting">
                <span class="inline-block rotate-180">
                        <ChevronRightSvg />
                </span>
                <span class="ml-3 pl-3 border-l border-base-30 w-full  inline-flex items-center">
                     <span
                         class="pr-2"
                     >
                  <AlignTopArrowSvg />
                </span>
                Scroll To Top Setting</span>
            </li>
            <ScrollToTopSetting />
        </div>
    </div>
</template>
