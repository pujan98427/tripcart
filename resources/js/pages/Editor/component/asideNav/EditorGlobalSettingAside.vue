<script lang="ts" setup>
import {  ref } from "vue";
import GlobalSettingSvg from "@/svgs/GlobalSettingSvg.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import ColorSetting from "@/pages/Editor/component/Global/ColorSetting.vue";
import TypographySetting from "@/pages/Editor/component/Global/TypographySetting.vue";
import ButtonSetting from "@/pages/Editor/component/Global/ButtonSetting.vue";
import ScrollToTopSetting from "@/pages/Editor/component/Global/ScrollToTopSetting.vue";

const currentSetting = ref<string>("");
const builderStore = useBuilderStore();
const showSingleSettingTab = ref<boolean>(false);

const switchGlobalSettingsTab = () =>{
    builderStore.openGlobalSettingTab = !builderStore.openGlobalSettingTab;
    builderStore.showPageSettingTab = !builderStore.showPageSettingTab;
}

const showSingleSetting = () => {
    showSingleSettingTab.value = ! showSingleSettingTab.value;
}

const changeeGlobalSettingTab = (tab) => {
    currentSetting.value = tab;
    showSingleSetting();
}
</script>

<template>
    <ul class="space-y-2 px-4 py-6" v-if="!builderStore.openGlobalSettingTab">
            <li class="flex justify-between items-center cursor-pointer" @click="switchGlobalSettingsTab">
                <span class="flex justify-start gap-2 items-center">
                    <GlobalSettingSvg />
                    Global Settings
                </span>
                <span>
                    <ChevronRightSvg />
                </span>
            </li>
    </ul>
    <ul v-if="builderStore.openGlobalSettingTab && !showSingleSettingTab">
        <li class="flex justify-between items-center cursor-pointer p-4" @click="switchGlobalSettingsTab">
                <span class="flex justify-start gap-2 items-center">
                    <GlobalSettingSvg />
                    Global Settings
                </span>
        </li>
        <div class="border-b border-base-30"></div>
        <li class="flex justify-between items-center cursor-pointer p-4" @click="changeeGlobalSettingTab('ColorSetting')">Colors</li>
        <div class="border-b border-base-30"></div>
        <li class="flex justify-between items-center cursor-pointer p-4" @click="changeeGlobalSettingTab('TypographySetting')">Typography</li>
        <div class="border-b border-base-30"></div>
        <li class="flex justify-between items-center cursor-pointer p-4" @click="changeeGlobalSettingTab('ButtonSettiing')">Button</li>
        <div class="border-b border-base-30"></div>
        <li class="flex justify-between items-center cursor-pointer p-4" @click="changeeGlobalSettingTab('ScrollToTopSetting')">Scroll To Top</li>
        <div class="border-b border-base-30"></div>
    </ul>
    <div v-if="showSingleSettingTab">
        <div v-if="currentSetting === 'ColorSetting'">
            <h1 class=" p-4 cursor-pointer flex justify-start" @click="showSingleSetting" ><span class="-rotate-90 inline-block"><ChevronDownSvg /></span>Color Setting</h1>
            <ColorSetting />
        </div> 
        <div v-else-if="currentSetting === 'TypographySetting'">
            <h1 class=" p-4 cursor-pointer flex justify-start" @click="showSingleSetting" ><span class="-rotate-90 inline-block"><ChevronDownSvg /></span>Typography Setting</h1>
            <TypographySetting />
        </div>
        <div v-else-if="currentSetting === 'ButtonSettiing'">
            <h1 class=" p-4 cursor-pointer flex justify-start" @click="showSingleSetting" ><span class="-rotate-90 inline-block"><ChevronDownSvg /></span>Button Setting</h1>
            <ButtonSetting />
        </div>
        <div v-else-if="currentSetting === 'ScrollToTopSetting'">
            <h1 class=" p-4 cursor-pointer flex justify-start" @click="showSingleSetting" ><span class="-rotate-90 inline-block"><ChevronDownSvg /></span>Scroll To Top Setting</h1>
            <ScrollToTopSetting />
        </div>
    </div>
</template>
