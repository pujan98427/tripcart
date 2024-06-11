<script lang="ts" setup>
import { onMounted, ref, watch,onUnmounted } from "vue";
import { ColorPicker } from "vue-color-kit";
import {
    fetchGlobalSettings,
    storeGlobalSettings,
} from "@/services/global_setting";
import { createToaster } from "@/toast";
import Input from "@/components/Input.vue";
import Slider from "@vueform/slider";
import SaveSettingSvg from "@/svgs/SaveSettingSvg.vue";
import Button from "@/components/Button.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
const toast = createToaster();
const currentColorSetting = ref<string>("");
const dimensionUnits = ref({
    px: {
        type: "px",
        text: "PX",
    },
    em: {
        type: "em",
        text: "EM",
    },
    rem: {
        type: "rem",
        text: "REM",
    },
});
const scrollToTopSettings = ref({
    enable_scroll_to_top: {
        type: "toggle",
        text: "Enable Scroll To Top",
        value: true,
    },
    bg_color: {
        type: "color_picker",
        text: "Background Color",
        color: "#2A85FF",
        showColorPicker: false,
    },
    size: {
        type: "slider",
        text: "Size",
        value: 20,
        unit: "px",
    },
    right_offset: {
        type: "slider",
        text: "Right Offset",
        value: 40,
        unit: "px",
    },
    bottom_offset: {
        type: "slider",
        text: "Bottom Offset",
        value: 20,
        unit: "px",
    },
});

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".selected-color") &&
        !event.target.closest(".color-picker--wrapper")
    ) {
        for (let key in scrollToTopSettings.value) {
            scrollToTopSettings.value[key].showColorPicker = false;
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

const emits = defineEmits(["updateScrollToTopSettings"]);
watch(scrollToTopSettings, (updatedData) => {
    if (updatedData) {
        emits("updateScrollToTopSettings", scrollToTopSettings.value);
    }
}, { deep: true });
async function getSetting() {
    try {
        const response = await fetchGlobalSettings();
        scrollToTopSettings.value =
            response.data.scroll_to_top_setting ?? scrollToTopSettings.value;
    } catch (error) {}
}
async function saveSetting() {
    try {
        const response = await storeGlobalSettings({
            scroll_to_top_settings: scrollToTopSettings.value,
        });
        toast.success("Saved successfully");
    } catch (error) {
        toast.error("Error while saving scroll to top setting");
    }
}
// Color picker related methods
function openSucker(isOpen) {
    console.log(isOpen);
}
const changeColor = (colorVal) => {
    scrollToTopSettings.value[currentColorSetting.value].color = colorVal.hex;
};
const showColorPicker = (index) => {
    scrollToTopSettings.value[index].showColorPicker =
        !scrollToTopSettings.value[index].showColorPicker;
    if (scrollToTopSettings.value[index].showColorPicker) {
        currentColorSetting.value = index;
    }
};
const defaultColors = [
    "#96C7FD",
    "#F3A8B3",
    "#E0A3EC",
    "#8EE2E7",
    "#8BE0B4",
    "#CFDE82",
    "#EEE28E",
    "#F6C780",
    "#FFA381",
    "#DBB898",
    "#DE8282",
    "#A97AF4",
    "#A68656",
    "#4CB469",
    "#C98496",
    "#C7C7C7",
];
</script>
<template>
    <div class="pb-24">
        <template v-for="(setting, index) in scrollToTopSettings" :key="index">
            <!--                    Slider settings  -->
            <div v-if="setting.type === 'slider'" class="px-6 mt-6">
                <div class="flex justify-between items-center gap">
                    <label class="text-sm">{{ setting.text }}</label>
                    <div
                        class="flex justify-between items-center gap-2 text-sm"
                    >
                        <div v-for="(unit, index1) in dimensionUnits">
                            <Input
                                :id="index + unit.type"
                                v-model="setting.unit"
                                type="radio"
                                class="text-center hidden"
                                :value="unit.type"
                                name="border_radius_unit"
                            />
                            <label
                                :for="index + unit.type"
                                class="rounded text-xs cursor-pointer"
                                :class="
                                    setting.unit === unit.type
                                        ? 'text-blue-400'
                                        : ''
                                "
                                >{{ unit.text }}</label
                            >
                        </div>
                    </div>
                </div>
                <div class="flex-1 flex gap-4 items-center mt-4">
                    <Slider
                        v-model="setting.value"
                        :tooltips="false"
                        :min="3"
                        :max="100"
                        :step="1"
                    ></Slider>
                    <div
                        v-numericOnly
                        class="text-primary-100 openInput inline-flex justify-center items-center min-w-[40px] text-xs px-1 py-1.5 rounded-lg shadow-1 border border-primary-100 whitespace-nowrap focus:font-medium"
                        contenteditable="true"
                    >
                        {{ setting.value }}
                    </div>
                </div>
            </div>
            <!--                Color picker settings -->
            <div
                v-if="setting.type === 'color_picker'"
                class="relative px-6 border-b border-base-30 py-6"
            >
                <div
                    v-if="setting.type === 'color_picker'"
                    class="flex justify-between items-center"
                >
                    <label class="rounded text-sm cursor-pointer">{{
                        setting.text
                    }}</label>
                    <span
                        :style="`background-color: ${setting.color}`"
                        class="w-[26px] h-[26px] rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                        @click="showColorPicker(index)"
                    >
                    </span>
                </div>
                <div
                    v-if="
                        setting.type === 'color_picker' &&
                        setting.showColorPicker
                    "
                    class="color-picker--wrapper right-0 top-[calc(100%_+_10px)] absolute"
                >
                    <ColorPicker
                        :color="setting.color"
                        :colors-default="defaultColors"
                        :sucker-area="[]"
                        :sucker-canvas="null"
                        :sucker-hide="
                            setting.type !== 'color_picker' &&
                            !setting.showColorPicker
                        "
                        theme="light"
                        @open-sucker="openSucker"
                        @change-color="changeColor"
                    />
                    <button class="admin" @click="showColorPicker(index)">
                        Close
                    </button>
                </div>
            </div>
            <!--                Toggle settings -->
            <div
                v-if="setting.type === 'toggle'"
                class="px-6 py-6 border-b border-base-30"
            >
                <div class="flex justify-between items-center">
                    <label class="rounded text-sm cursor-pointer">{{
                        setting.text
                    }}</label>
                    <SwitchToggle v-model="setting.value" />
                </div>
            </div>
        </template>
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
