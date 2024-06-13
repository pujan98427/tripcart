<script lang="ts" setup>
import { onMounted, ref, watch, onUnmounted } from "vue";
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

const toast = createToaster();
const currentButtonType = ref<string>("normal");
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

const borderRadiusOptions = ref({
    top: {
        type: "top",
        text: "Top",
    },
    right: {
        type: "right",
        text: "Right",
    },
    bottom: {
        type: "bottom",
        text: "Bottom",
    },
    left: {
        type: "left",
        text: "Left",
    },
});

const buttonSettings = ref({
    font_size: {
        type: "range",
        value: 24,
        unit: "px",
    },
    button_type_settings: {
        normal: {
            title: {
                type: "text",
                text: "Normal",
            },
            isActive: {
                type: "boolean",
                value: true,
            },
            text_color: {
                type: "color_picker",
                title: "Text Color",
                color: "#fff",
                showColorPicker: false,
            },
            bg_color: {
                type: "color_picker",
                title: "Backgorund Color",
                color: "#2A85FF",
                showColorPicker: false,
            },
            border_color: {
                type: "color_picker",
                title: "Border Color",
                color: "#2A85FF",
                showColorPicker: false,
            },
            border_radius: {
                type: "input_radius",
                unit: "px",
                title: "Border Radius",
                top: 8,
                right: 8,
                bottom: 8,
                left: 8,
            },
        },
        hover: {
            title: {
                type: "text",
                text: "Hover",
            },
            isActive: {
                type: "boolean",
                value: false,
            },
            text_color: {
                type: "color_picker",
                title: "Text Color",
                color: "#2A85FF",
                showColorPicker: false,
            },
            bg_color: {
                type: "color_picker",
                title: "Background Color",
                color: "#fff",
                showColorPicker: false,
            },
            border_color: {
                type: "color_picker",
                title: "Border Color",
                color: "#2A85FF",
                showColorPicker: false,
            },
            border_radius: {
                type: "input_radius",
                unit: "px",
                title: "Border Radius",
                top: 8,
                right: 8,
                bottom: 8,
                left: 8,
            },
        },
    },
});

const switchButtonType = (index) => {
    buttonSettings.value.button_type_settings[index].isActive.value =
        !buttonSettings.value.button_type_settings[index].isActive.value;
    currentButtonType.value = index;
};

function openSucker(isOpen) {
    console.log(isOpen);
}

const changeColor = (colorVal) => {
    buttonSettings.value.button_type_settings[currentButtonType.value][
        currentColorSetting.value
    ].color = colorVal.hex;
};

const showColorPicker = (index) => {
    buttonSettings.value.button_type_settings[currentButtonType.value][
        index
    ].showColorPicker =
        !buttonSettings.value.button_type_settings[currentButtonType.value][
            index
        ].showColorPicker;
    if (
        buttonSettings.value.button_type_settings[currentButtonType.value][
            index
        ].showColorPicker
    ) {
        currentColorSetting.value = index;
    }
};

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

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".selected-color") &&
        !event.target.closest(".color-picker--wrapper")
    ) {
        for (let buttonType in buttonSettings.value.button_type_settings) {
            for (let setting in buttonSettings.value.button_type_settings[
                buttonType
            ]) {
                if (
                    buttonSettings.value.button_type_settings[buttonType][
                        setting
                    ].type === "color_picker"
                ) {
                    buttonSettings.value.button_type_settings[buttonType][
                        setting
                    ].showColorPicker = false;
                }
            }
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
onMounted(() => {
    getSetting();
});

const emits = defineEmits(["updateButtonSettings"]);

watch(buttonSettings, (updatedData) => {
    if (updatedData) {
        emits("updateButtonSettings", buttonSettings.value);
    }
});

async function getSetting() {
    try {
        const response = await fetchGlobalSettings();
        buttonSettings.value =
            response.data.button_setting ?? buttonSettings.value;
        buttonSettings.value.button_type_settings.normal.isActive.value = true; // making the normal button type setting active in default
    } catch (error) {}
}

async function saveSetting() {
    try {
        const response = await storeGlobalSettings({
            button_settings: buttonSettings.value,
        });
        toast.success("Saved successfully");
    } catch (error) {
        toast.error("Error while saving button setting");
    }
}
</script>

<template>
    <div class="pb-24">
        <div class="p-6">
            <label class="text-sm inline-block font-bold mb-4"
                >Button Properties</label
            >

            <div class="flex justify-between items-center gap">
                <label class="text-sm font-medium">Font Size</label>
                <div
                    class="flex justify-between items-center gap-2 text-sm mt-4"
                >
                    <div v-for="(unit, index) in dimensionUnits">
                        <Input
                            :id="'font-size' + unit.type"
                            v-model="buttonSettings.font_size.unit"
                            type="radio"
                            class="text-center hidden"
                            :value="unit.type"
                            name="border_radius_unit"
                        />
                        <label
                            :for="'font-size' + unit.type"
                            class="rounded text-xs cursor-pointer"
                            :class="
                                buttonSettings.font_size.unit === unit.type
                                    ? 'text-blue-400'
                                    : ''
                            "
                            >{{ unit.text }}</label
                        >
                    </div>
                </div>
            </div>
            <div class="flex-1 flex gap-4 items-center my-4">
                <Slider
                    v-model="buttonSettings.font_size.value"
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
                    {{ buttonSettings.font_size.value }}
                </div>
            </div>

            <fieldset
                class="mt-6 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
            >
                <span
                    v-for="(type, index) in buttonSettings.button_type_settings"
                    :key="index"
                    class="block flex-1"
                >
                    <span v-if="type.title.type === 'text'">
                        <input
                            :id="type.title.text"
                            v-model="type.isActive.value"
                            name="button_type"
                            :value="type.title.text"
                            class="hidden peer"
                            type="radio"
                            :checked="index === currentButtonType"
                        />
                        <label
                            :for="index"
                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                            @click="switchButtonType(index)"
                        >
                            {{ type.title.text }}
                        </label>
                    </span>
                </span>
            </fieldset>

            <div
                v-for="(typeSetting, index) in buttonSettings
                    .button_type_settings[currentButtonType]"
                class="relative my-6"
            >
                <div
                    v-if="typeSetting.type === 'color_picker'"
                    class="flex justify-between items-center my-4"
                >
                    <label
                        for="brand_color"
                        class="rounded text-sm cursor-pointer"
                        >{{ typeSetting.title }}</label
                    >

                    <span
                        :style="`background-color: ${typeSetting.color}`"
                        class="w-[26px] h-[26px] rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                        @click="showColorPicker(index)"
                    >
                    </span>
                </div>
                <div
                    v-if="
                        typeSetting.type === 'color_picker' &&
                        typeSetting.showColorPicker
                    "
                    class="color-picker--wrapper right-0 top-[calc(100%_+_10px)] absolute"
                >
                    <ColorPicker
                        :color="typeSetting.color"
                        :colors-default="defaultColors"
                        :sucker-area="[]"
                        :sucker-canvas="null"
                        :sucker-hide="
                            typeSetting.type !== 'color_picker' &&
                            !typeSetting.showColorPicker
                        "
                        theme="light"
                        @open-sucker="openSucker"
                        @change-color="changeColor"
                    />
                    <button class="admin" @click="showColorPicker(index)">
                        Close
                    </button>
                </div>

                <div v-if="typeSetting.type === 'input_radius'">
                    <div class="flex justify-between items-center mt-6">
                        <label
                            for="border_radius"
                            class="rounded cursor-pointer text-sm"
                            >{{ typeSetting.title }}</label
                        >

                        <div
                            class="flex justify-between items-center gap-2 text-sm"
                        >
                            <div v-for="(unit, index) in dimensionUnits">
                                <Input
                                    :id="'border-radius' + unit.type"
                                    v-model="typeSetting.unit"
                                    type="radio"
                                    class="text-center hidden"
                                    name="border_radius_unit"
                                    :value="unit.type"
                                />
                                <label
                                    :for="'border-radius' + unit.type"
                                    class="rounded text-xs cursor-pointer"
                                    :class="
                                        typeSetting.unit === unit.type
                                            ? 'text-blue-400'
                                            : ''
                                    "
                                    >{{ unit.text }}</label
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-around items-center mt-4 gap-2">
                        <div
                            class="w-[62px] block text-center gap-1 text-base-300 text-xs"
                            v-for="(option, index1) in borderRadiusOptions"
                        >
                            <Input
                                v-model="typeSetting[index1]"
                                type="text"
                                class="text-center border border-blue-300"
                            />
                            <label
                                for="border_radius"
                                class="rounded block mt-1.5 uppercase cursor-pointer"
                                >{{ option.text }}</label
                            >
                        </div>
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
