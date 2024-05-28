<script lang="ts" setup>
import { ref, reactive, onMounted } from "vue";
import { ColorPicker } from "vue-color-kit";
import { fetchGlobalSettings, storeGlobalSettings} from "@/services/global_setting/index.ts";
import ButtonOutline from "@/components/ButtonOutline.vue";
import axios, { AxiosError, AxiosResponse } from 'axios';
import { createToaster } from '@/toast';

const toast = createToaster();
const currentIndex = ref<string>("");
const defaultColors = [
    "#96c7fd",
    "#f3a8b3",
    "#e0a3ec",
    "#8ee2e7",
    "#8be0b4",
    "#cfde82",
    "#eee28e",
    "#f6c780",
    "#ffa381",
    "#dbb898",
    "#de8282",
    "#a97af4",
    "#a68656",
    "#4cb469",
    "#c98496",
    "#c7c7c7",
];


onMounted(() => {
    getSetting();
})
const colorSettings = ref({
    brand: {
        title: "Brand Color",
        color: "#2A85FF",
        showColorPicker: false,
    },
    heading: {
        title: "Heading(H1-H6)",
        color: "#000000",
        showColorPicker: false,
    },
    body_text: {
        title: "Body Text",
        color: "#000000",
        showColorPicker: false,
    }
});

const changeColor = (colorVal) => {
    colorSettings.value[currentIndex.value].color = colorVal.hex;
}
function openSucker(isOpen) {
    console.log(isOpen);
}

const showColorPicker = (index) => {
    colorSettings.value[index].showColorPicker = !colorSettings.value[index].showColorPicker;
    if(colorSettings.value[index].showColorPicker){
        currentIndex.value = index;
    }
}
async function getSetting(){
    try{
        const response = await fetchGlobalSettings();
        colorSettings.value = response.data.color_setting ?? colorSettings.value;
        toast.success("Fetched Successfully");
    }catch(error){
        toast.error("Unable to fetch color settings");
    }
}
async function saveSetting(){
    try{
        const response = await storeGlobalSettings(colorSettings);
        toast.success("Saved successfully");
    }catch(error){
        toast.error("Error while saving color setting");
    }
}

</script>
<template>
    <div>
        <div class="flex justify-between p-4 items-center" v-for="(setting, index) in colorSettings">
            <label
                    for="brand_color"
                    class="rounded cursor-pointer"
            >{{  setting.title  }}</label>
            <div class="relative">
                <span
                    :style="`background-color: ${setting.color}`"
                    class="w-5 h-5 rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                    @click="showColorPicker(index)"
                >
                </span>
                <div class="color-picker--wrapper right-0 top-[calc(100%_+_10px)] absolute " v-if="setting.showColorPicker">
                    <ColorPicker
                        :color="setting.color"
                        :colors-default="defaultColors"
                        :sucker-area="[]"
                        :sucker-canvas="null"
                        @openSucker="openSucker"
                        :sucker-hide="!setting.showColorPicker"
                        theme="light"
                        @changeColor="
                            changeColor
                        "
                    />
                    <button
                        @click="showColorPicker(index)"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
        <ButtonOutline @click="saveSetting">Save Settings</ButtonOutline>
    </div>
</template>