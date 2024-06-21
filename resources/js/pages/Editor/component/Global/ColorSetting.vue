<script lang="ts" setup>
import { ref, onMounted, onUnmounted } from "vue";
import { ColorPicker } from "vue-color-kit";
import {
    fetchGlobalSettings,
    storeGlobalSettings,
} from "@/services/global_setting/index.ts";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import SaveSettingSvg from "@/svgs/SaveSettingSvg.vue";
import ListLoader from "@/components/ListLoader.vue";

const toast = createToaster();
const currentIndex = ref<string>("");
const isLoading = ref(true);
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
    },
});
const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".selected-color") &&
        !event.target.closest(".color-picker--wrapper")
    ) {
        for (let key in colorSettings.value) {
            colorSettings.value[key].showColorPicker = false;
        }
       
    }
};

onMounted(() => {
    window.addEventListener("click", emitAfterClickOutside, false);
    getSetting();
});
onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});

const emits = defineEmits(["updateColorSettings"]);
const changeColor = (colorVal) => {
    colorSettings.value[currentIndex.value].color = colorVal.hex;
    emits("updateColorSettings", colorSettings.value);
};

const showColorPicker = (index) => {
    colorSettings.value[index].showColorPicker =
        !colorSettings.value[index].showColorPicker;
    if (colorSettings.value[index].showColorPicker) {
        currentIndex.value = index;
    }
};
async function getSetting() {
    try {
        const response = await fetchGlobalSettings();
        colorSettings.value =
        response.data.color_setting ?? colorSettings.value;
    } finally {
        isLoading.value = false;
    }
}
async function saveSetting() {
    try {
        const response = await storeGlobalSettings({
            color_settings: colorSettings.value,
        });
        toast.success("Saved successfully");
    } catch (error) {
        toast.error("Error while saving color setting");
    }
}
</script>
<template>
    <div class="pb-24">
        <ListLoader v-if="isLoading" class="px-6" />
        <div v-else class="relative p-6 [&>*:not(:first-child)]:mt-6">
            <div
                v-for="(setting, index) in colorSettings"
                :key="index"
                class="flex items-center justify-between"
            >
                <label for="brand_color" class="text-sm inline-block">{{
                    setting.title
                }}</label>
                <div class="relative inline-flex">
                    <span
                        :style="`background-color: ${setting.color}`"
                        class="w-[26px] h-[26px] rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                        @click="showColorPicker(index)"
                    >
                    </span>
                    <div
                        v-if="setting.showColorPicker"
                        class="color-picker--wrapper right-0 top-[calc(100%_+_10px)]"
                    >
                        <ColorPicker
                            :color="setting.color"
                            :colors-default="defaultColors"
                            :sucker-area="[]"
                            :sucker-canvas="null"
                            :sucker-hide="!setting.showColorPicker"
                            theme="light"
                            @open-sucker="openSucker"
                            @change-color="changeColor"
                        />
                        <button @click="showColorPicker(index)">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="mx-6 pt-3 pb-9 fixed bg-white min-w-[272px] bottom-0 z-[9999]">
        <Button
            classes="admin flex  gap-2.5 items-center justify-center w-full"
            @click="saveSetting"
        >
            <span>
                <SaveSettingSvg />
            </span>
            Save Settings
        </Button>
    </div>
</template>
