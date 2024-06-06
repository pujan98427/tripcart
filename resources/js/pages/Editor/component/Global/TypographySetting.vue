<script lang="ts" setup>
import { onMounted, ref, watch } from "vue";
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
import FontSelector from "@/components/FontSelector.vue";

const toast = createToaster();

const currentHeadingType = ref<string>("h1");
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

const typographySettings = ref({
    base_font: {
        title: {
            type: "text",
            value: "Base Font",
        },
        font_family: {
            type: "select",
            text: "Font Family",
            value: "Inter, sans-serif",
        },
        font_size: {
            type: "slider",
            text: "Font Size",
            unit: "px",
            value: 18,
        },
    },
    heading_font: {
        title: {
            type: "text",
            value: "Heading Font",
        },
        font_family: {
            type: "select",
            text: "Font Family",
            value: "Inter, sans-serif",
        },
        font: {
            type: "text",
            text: "Font Size",
            unit: "px",
        },
        heading_type: {
            h1: {
                title: {
                    type: "text",
                    value: "H1",
                    isActive: true,
                },
                font_size: {
                    type: "slider",
                    text: "Font Size",
                    unit: "px",
                    value: 18,
                },
            },
            h2: {
                title: {
                    type: "text",
                    value: "H2",
                    isActive: false,
                },
                font_size: {
                    type: "slider",
                    text: "Font Size",
                    unit: "px",
                    value: 18,
                },
            },
            h3: {
                title: {
                    type: "text",
                    value: "H3",
                    isActive: false,
                },
                font_size: {
                    type: "slider",
                    text: "Font Size",
                    unit: "px",
                    value: 18,
                },
            },
            h4: {
                title: {
                    type: "text",
                    value: "H4",
                    isActive: false,
                },
                font_size: {
                    type: "slider",
                    text: "Font Size",
                    unit: "px",
                    value: 18,
                },
            },
            h5: {
                title: {
                    type: "text",
                    value: "H5",
                    isActive: false,
                },
                font_size: {
                    type: "slider",
                    text: "Font Size",
                    unit: "px",
                    value: 18,
                },
            },
            h6: {
                title: {
                    type: "text",
                    value: "H6",
                    isActive: false,
                },
                font_size: {
                    type: "slider",
                    text: "Font Size",
                    unit: "px",
                    value: 18,
                },
            },
        },
    },
});

const switchHeadingType = (index) => {
    typographySettings.value.heading_font.heading_type[index].title.isActive =
        !typographySettings.value.heading_font.heading_type[index].title
            .isActive;
    currentHeadingType.value = index;
};

onMounted(() => {
    getSetting();
});

const emits = defineEmits(["updateTypographySettings"]);

watch(typographySettings, (updatedData) => {
    if (updatedData) {
        console.log("single");
        emits("updateTypographySettings", typographySettings.value);
    }
});

async function getSetting() {
    try {
        const response = await fetchGlobalSettings();
        typographySettings.value =
            response.data.typography_setting ?? typographySettings.value;
        typographySettings.value["heading_font"]["heading_type"][
            "h1"
        ].title.isActive = true; // making the h1 heading type setting active in default
    } catch (error) {}
}

async function saveSetting() {
    try {
        const response = await storeGlobalSettings({
            typography_settings: typographySettings.value,
        });
        toast.success("Saved successfully");
    } catch (error) {
        toast.error("Error while saving typography setting");
    }
}
</script>

<template>
    <div class="relative pb-24">
        <template
            v-for="(setting, parentKey) in typographySettings"
            :key="parentKey"
        >
            <label class="text-sm block p-6 font-semibold">{{
                setting.title.value
            }}</label>
            <div v-for="(subSetting, key) in setting" :key="key">
                <div v-if="subSetting.type === 'select'" class="px-6">
                    <label class="text-sm block mb-4">{{
                        subSetting.text
                    }}</label>
                    <FontSelector v-model="subSetting.value" />
                </div>
                <!--                    Slider setting   -->
                <div
                    v-if="subSetting.type === 'slider'"
                    class="px-6 mt-4 pb-6 border-b border-base-300"
                >
                    <div class="flex justify-between items-center gap">
                        <label class="text-sm">{{ subSetting.text }}</label>
                        <div
                            class="flex justify-between items-center gap-2 text-sm"
                        >
                            <div v-for="(unit, index) in dimensionUnits">
                                <Input
                                    :id="'size' + unit.type"
                                    v-model="subSetting.unit"
                                    type="radio"
                                    class="text-center hidden"
                                    :value="unit.type"
                                    name="border_radius_unit"
                                />
                                <label
                                    :for="'size' + unit.type"
                                    class="rounded text-xs cursor-pointer"
                                    :class="
                                        subSetting.unit === unit.type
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
                            v-model="subSetting.value"
                            :tooltips="false"
                            :min="3"
                            :max="100"
                            :step="1"
                        ></Slider>
                        <div
                            v-numericOnly
                            class="text-primary-100 openInput inline-flex justify-center items-center min-w-[40px] text-xs px-1 py-1.5 rounded-lg shadow-1 border border-primary-100 whitespace-nowrap focus:font-medium"
                            contenteditable="false"
                        >
                            {{ subSetting.value }}
                        </div>
                    </div>
                </div>
            </div>
            <!--                For heading options -->
            <div class="px-6">
                <div
                    v-if="parentKey === 'heading_font'"
                    class="flex justify-between items-center gap mt-6"
                >
                    <label class="text-sm">{{ setting.font.text }}</label>
                    <div
                        class="flex justify-between items-center gap-2 text-sm"
                    >
                        <div v-for="(unit, index) in dimensionUnits">
                            <Input
                                :id="'heading-size' + unit.type"
                                v-model="setting.font.unit"
                                type="radio"
                                class="text-center hidden"
                                :value="unit.type"
                                name="border_radius_unit"
                            />
                            <label
                                :for="'heading-size' + unit.type"
                                class="rounded text-xs cursor-pointer"
                                :class="
                                    setting.font.unit === unit.type
                                        ? 'text-blue-400'
                                        : ''
                                "
                                >{{ unit.text }}</label
                            >
                        </div>
                    </div>
                </div>

                <fieldset
                    v-if="parentKey === 'heading_font'"
                    class="mt-6 p-1 rounded-lg flex items-center bg-[#F1F1F1] space-x-1"
                >
                    <span
                        v-for="(type, index) in setting.heading_type"
                        :key="index"
                        class="block flex-1"
                    >
                        <span>
                            <input
                                :id="type.title.value"
                                v-model="type.title.isActive"
                                name="button_type"
                                :value="type.title.value"
                                class="hidden peer"
                                type="radio"
                                :checked="index == currentHeadingType"
                            />
                            <label
                                :for="index"
                                class="gap-2 p-1.5 inline-block rounded-md cursor-pointer text-base-100 text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out"
                                @click="switchHeadingType(index)"
                            >
                                {{ type.title.value }}
                            </label>
                        </span>
                    </span>
                </fieldset>
                <div v-for="(heading, key) in setting.heading_type" :key="key">
                    <div v-if="key == currentHeadingType">
                        <!--                   Heading slider setting   -->
                        <div
                            v-if="heading.font_size.type === 'slider'"
                            class="mt-4 mb-6"
                        >
                            <div class="flex-1 flex gap-4 items-center mt-4">
                                <Slider
                                    v-model="heading.font_size.value"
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
                                    {{ heading.font_size.value }}
                                </div>
                            </div>
                        </div>
                    </div>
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
