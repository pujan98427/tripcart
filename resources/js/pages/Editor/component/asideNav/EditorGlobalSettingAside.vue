<script lang="ts" setup>
import { ref } from "vue";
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

const switchGlobalSettingsTab = () => {
    builderStore.openGlobalSettingTab = !builderStore.openGlobalSettingTab;
    builderStore.showSeoSettingTab = !builderStore.showSeoSettingTab;
    builderStore.showPageSettingTab = !builderStore.showPageSettingTab;
};
const emits = defineEmits([
    "updateColorSettings",
    "updateTypographySettings",
    "updateButtonSettings",
    "updateScrollToTopSettings",
]);

const updateColorSettings = (colorSetting) => {
    emits("updateColorSettings", colorSetting);
};

const updateTypographySettings = (colorSetting) => {
    emits("updateTypographySettings", colorSetting);
};

const updateButtonSettings = (colorSetting) => {
    emits("updateButtonSettings", colorSetting);
};

const updateScrollToTopSettings = (colorSetting) => {
    emits("updateScrollToTopSettings", colorSetting);
};

const showSingleSetting = () => {
    showSingleSettingTab.value = !showSingleSettingTab.value;
};

const changeeGlobalSettingTab = (tab) => {
    currentSetting.value = tab;
    showSingleSetting();
};
</script>

<template>
    <ul
        v-if="!builderStore.openGlobalSettingTab"
        class="space-y-2 border-b border-base-30"
    >
        <li
            class="flex group justify-between text-sm font-medium gap-2 items-center cursor-pointer px-6 py-3.5 bg-base-10 hover:bg-[#F1F1F1]"
            @click="switchGlobalSettingsTab"
        >
            <span class="w-5 relative">
                <span class="">
                    <GlobalSettingSvg />
                </span>
            </span>
            <span class="w-full">Global Settings</span>
            <span class="text-base-50 w-5">
                <ChevronRightSvg />
            </span>
        </li>
    </ul>
    <ul v-if="builderStore.openGlobalSettingTab && !showSingleSettingTab">
        <li
            class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 bg-base-10 hover:bg-[#F1F1F1]"
            @click="switchGlobalSettingsTab"
        >
            <span class="inline-block rotate-180">
                <ChevronRightSvg />
            </span>
            <span
                class="ml-3 pl-3 border-l border-base-30 w-full inline-flex items-center"
            >
                <span class="pr-2">
                    <GlobalSettingSvg />
                </span>
                Global Settings</span
            >
        </li>
        <div class="border-b border-base-30"></div>
        <li
            class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 hover:bg-[#F1F1F1]"
            @click="changeeGlobalSettingTab('ColorSetting')"
        >
            <span class="w-5 h-5">
                <PaletteSvg />
            </span>

            <span class="pl-2 w-full">Colors</span>
            <span class="text-base-50 w-5">
                <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div>
        <li
            class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 hover:bg-[#F1F1F1]"
            @click="changeeGlobalSettingTab('TypographySetting')"
        >
            <span class="w-5 h-5">
                <TypographySvg />
            </span>

            <span class="pl-2 w-full">Typography</span>
            <span class="text-base-50 w-5">
                <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div>
        <!-- <li
            class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 hover:bg-[#F1F1F1]"
            @click="changeeGlobalSettingTab('ButtonSetting')"
        >
            <span class="w-5 h-5">
                <ButtonSettingSvg />
            </span>

            <span class="pl-2 w-full">Button</span>
            <span class="text-base-50 w-5">
                <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div> -->
        <li
            class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 hover:bg-[#F1F1F1]"
            @click="changeeGlobalSettingTab('ScrollToTopSetting')"
        >
            <span class="w-5 h-5">
                <AlignTopArrowSvg />
            </span>

            <span class="pl-2 w-full">Scroll To Top </span>
            <span class="text-base-50 w-5">
                <ChevronRightSvg />
            </span>
        </li>
        <div class="border-b border-base-30"></div>
    </ul>
    <template v-if="showSingleSettingTab">
        <template v-if="currentSetting === 'ColorSetting'">
            <li
                class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 bg-base-10 hover:bg-[#F1F1F1]"
                @click="showSingleSetting"
            >
                <span class="inline-block rotate-180">
                    <ChevronRightSvg />
                </span>
                <span
                    class="ml-3 pl-3 border-l border-base-30 w-full inline-flex items-center"
                >
                    <span class="pr-2">
                        <PaletteSvg />
                    </span>
                    Color Settings</span
                >
            </li>
            <div class="border-b border-base-30"></div>
            <ColorSetting @updateColorSettings="updateColorSettings" />
        </template>
        <template v-else-if="currentSetting === 'TypographySetting'">
            <li
                class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 bg-base-10 hover:bg-[#F1F1F1]"
                @click="showSingleSetting"
            >
                <span class="inline-block rotate-180">
                    <ChevronRightSvg />
                </span>
                <span
                    class="ml-3 pl-3 border-l border-base-30 w-full inline-flex items-center"
                >
                    <span class="pr-2">
                        <TypographySvg />
                    </span>
                    Typography Settings</span
                >
            </li>
            <div class="border-b border-base-30"></div>
            <TypographySetting
                @updateTypographySettings="updateTypographySettings"
            />
        </template>
        <!-- <template v-else-if="currentSetting === 'ButtonSetting'">
            <li
                class="flex justify-between items-center py-3 px-6 bg-base-10 border-b border-base-30 cursor-pointer"
                @click="showSingleSetting"
            >
                <span class="inline-block rotate-180">
                    <ChevronRightSvg />
                </span>
                <span
                    class="ml-3 pl-3 border-l border-base-30 w-full inline-flex items-center"
                >
                    <span class="pr-2">
                        <ButtonSettingSvg />
                    </span>
                    Button Setting</span
                >
            </li>
            <ButtonSetting @updateButtonSettings="updateButtonSettings" />
        </template> -->
        <template v-else-if="currentSetting === 'ScrollToTopSetting'">
            <li
                class="flex justify-between items-center cursor-pointer py-3 px-6 bg-base-10 border-b border-base-30 cursor-pointer"
                @click="showSingleSetting"
            >
                <span class="inline-block rotate-180">
                    <ChevronRightSvg />
                </span>
                <span
                    class="ml-3 pl-3 border-l border-base-30 w-full inline-flex items-center"
                >
                    <span class="pr-2">
                        <AlignTopArrowSvg />
                    </span>
                    Scroll To Top Settings</span
                >
            </li>
            <ScrollToTopSetting
                @updateScrollToTopSettings="updateScrollToTopSettings"
            />
        </template>
    </template>
</template>
