<script lang="ts" setup>
import { onMounted, onUnmounted, reactive, ref } from "vue";
import {
    AddInsideCircleSvg,
    BodySvg,
    Accordion,
    ChevronDownSvg,
    CopySvg,
    EditSvg,
    DeleteSvg,
    DropdownCard,
    DragSvg,
    EyeOffSvg,
    FooterSvg,
    HelpToolSvg,
    HeaderSvg,
    ToolTip,
    HorizontalDotSvg,
    SettingSvg,
    UploadSvg,
} from "../../helpers/editorAsideSvgImporter";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import EditorHeaderAside from "./EditorHeaderAside.vue";
import EditorGlobalSettingAside from "./EditorGlobalSettingAside.vue";
import EditorContentAside from "./EditorContentAside.vue";
import EditorFooterAside from "./EditorFooterAside.vue";
import IconList from "@/components/IconList.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ColorPicker } from "vue-color-kit";
import "vue-color-kit/dist/vue-color-kit.css";
import Modal from "@/components/Modal.vue";
import { getSelectedTools } from "@/editorjs/editorTools.ts";
import { getAllTools } from "@/editorjs/editorTools.ts";
import { createToaster } from "@/toast";
import {
    getAllTrips,
    getAllDestinations,
    getAllActivities,
    getAllNavigations,
    getAllPosts,
    getAllReviewPlatforms,
} from "@/services/editor";
import SeoSettingAside from "@/pages/Editor/component/asideNav/SeoSettingAside.vue";
import IframeEditor from "@/components/IframeEditor.vue";

//image derivatives
const imageId = ref(null);
const toast = createToaster();
const showRepeater = ref(false);
const secondaryImage = ref(false);
const imageIndex = ref(0);
const repeatorImage = ref(false);
const repeatorIndex = ref(0);
const builderStore = useBuilderStore();
const showColorPicker = ref(false);
const initialSiteEmailAlter = ref(false);
const initialSitePhoneAlter = ref(false);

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

function colorPicker(block_name) {
    showColorPicker.value = block_name;
}

function openSucker(isOpen) {
    console.log(isOpen);
}

const handleToggle = (blockType) => {
    document.body.style.overflow = "hidden";
    builderStore.blockType = blockType;
    builderStore.openPredefineBlock();
};

const expandDropdown = ref();

const selectedOption = ref("layout");
const tripsData = ref([]);
const postsData = ref([]);
const reviewPlatforms = ref([]);
const clickedImage = ref(null);
const destinationsData = ref([]);
const activitiesData = ref([]);
const navigationData = ref([]);

function handleTabChange(event) {
    selectedOption.value = event.target.value;
}

let spacing = ref(20);
const googleFonts = [
    { value: "Roboto", text: "Roboto" },
    { value: "Open Sans", text: "Open Sans" },
    { value: "Lato", text: "Lato" },
    { value: "Montserrat", text: "Montserrat" },
    { value: "Poppins", text: "Poppins" },
    { value: "Nunito", text: "Nunito" },
];
const fontWeights = [
    { value: "normal", text: "Normal" },
    { value: "bold", text: "Bold" },
    { value: "lighter", text: "Lighter" },
    { value: "bolder", text: "Bolder" },
];
const fontStyles = [
    { value: "normal", text: "Normal" },
    { value: "italic", text: "Italic" },
    { value: "oblique", text: "Oblique" },
];

onMounted(() => {
    builderStore.fetchBlocks();
    getTrips();
    getDestinations();
    getActivities();
    getReviewPlatforms();
    getPosts();
    getNavigations();
});

const getTrips = async (): void => {
    try {
        const response = await getAllTrips();
        if (response) {
            tripsData.value = response.data.data.trips;
            tripsData.value.forEach((trip) => {
                if(trip.duration_value_day){
                    const pluralizedDuration = trip.duration_value_day > 1 ? 's' : '';
                    trip.formattedLabel = `${trip.label} (${trip.duration_value_day} ${trip.duration_type}${pluralizedDuration})`;
                } else{
                    trip.formattedLabel = trip.label;
                }
            });
        }
    } catch (error) {
        console.log(error);
    }
};
const getReviewPlatforms = async (): void => {
    try {
        const response = await getAllReviewPlatforms();
        if (response) {
            reviewPlatforms.value = response.data.platforms;
        }
    } catch (error) {
        console.log(error);
    }
};
const getPosts = async (): void => {
    try {
        const response = await getAllPosts();
        if (response) {
            postsData.value = response.data.data.posts;
        }
    } catch (error) {
        console.log(error);
    }
};
const getDestinations = async (): void => {
    try {
        const response = await getAllDestinations();
        if (response) {
            destinationsData.value = response.data.data.destinations;
        }
    } catch (error) {
        console.log(error);
    }
};
const getActivities = async (): void => {
    try {
        const response = await getAllActivities();
        if (response) {
            activitiesData.value = response.data.data.activities;
        }
    } catch (error) {
        console.log(error);
    }
};

const getNavigations = async (): void => {
    try {
        const response = await getAllNavigations();
        if (response.data.data.length) {
            navigationData.value = response.data.data;
        } else {
            navigationData.value = [{ label: "Default", value: "default" }];
        }
    } catch (error) {
        console.log(error);
    }
};
const collapseSetting = () => {
    builderStore.openSettingTab = false;
    builderStore.settingTitle = "";
    builderStore.settings = "";
    emits("scrollAside");
};

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".selected-color") &&
        !event.target.closest(".color-picker--wrapper")
    ) {
        showColorPicker.value = false;
    }
};
onMounted(() => {
    window.addEventListener("click", emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});

const travelColorPicker = (newColor) => {
    builderStore.activeTab.style_settings.forEach((block) => {
        if (block.name == showColorPicker.value) {
            block.value = newColor.hex;
        }
    });
    builderStore.activeTab.layout_settings.forEach((block) => {
        if (block.name == "repeator") {
            block.features.forEach((feature, featureindex) => {
                feature.forEach((field) => {
                    if (
                        field.name + "_" + featureindex ==
                        showColorPicker.value
                    ) {
                        field.value = newColor.hex;
                    }
                });
            });
        }
    });
};
function updateAgeRange(count: number): void {
    const newValue = parseInt(count);
    if (!isNaN(newValue)) {
        builderStore.activeTab.layout_settings.forEach((block) => {
            if (block.type == "slider") {
                block.value = newValue;
            }
        });
    }
}

const snakeToTitle = (option) =>
    option.replace(/^_*(.)|_+(.)/g, (s, c, d) =>
        c ? c.toUpperCase() : " " + d.toUpperCase(),
    );

const showHideRepeater = (feature_block) => {
    if (showRepeater.value == feature_block) {
        showRepeater.value = false;
    } else {
        showRepeater.value = feature_block;
    }
};

const addField = (block_name, blockindex = null, fieldindex = null) => {
    if (fieldindex && blockindex) {
        const featureIndex = builderStore.activeTab.layout_settings[blockindex].fields[fieldindex].features.length;
        builderStore.activeTab.layout_settings[blockindex].fields[
            fieldindex
        ].features.push([
            {
                type: "image_picker",
                name: "brand_logo",
                text: "Recommendation Logo",
                value: null,
                classes: "my-2",
            },
            {
                type: "text",
                name: "brand_name",
                text: "Brand Name",
                value: null,
                classes: "my-2",
            },
            {
                type: "text",
                name: "brand_link",
                text: "Brand Link",
                value: null,
                classes: "my-2",
            },
        ]);
    } else {
        builderStore.activeTab.layout_settings.forEach((block) => {
            if (block.name == "repeator") {
                if (block_name == "Features") {
                    block.features.push([
                        {
                            type: "icon_selector",
                            name: "feature_icon",
                            text: "Icon",
                            value: null,
                            classes: "my-2",
                        },
                        {
                            type: "color_picker",
                            text: "Icon Color",
                            name: "icon_color",
                            value: "#FFAF4E",
                            default: "#FFAF4E",
                            classes: "py-2",
                        },
                        {
                            type: "text",
                            name: "feature_title",
                            text: "Feature Title",
                            value: null,
                            classes: "my-2",
                        },
                        {
                            type: "description",
                            name: "feature_description",
                            text: "Feature Description",
                            value: null,
                            classes: "my-2",
                        },
                    ]);
                } else if (block_name == "Brands") {
                    block.features.push([
                        {
                            type: "image_picker",
                            name: "brand_logo",
                            text: "Logo",
                            value: null,
                            classes: "my-2",
                        },
                        {
                            type: "text",
                            name: "brand_name",
                            text: "Brand Name",
                            value: null,
                            classes: "my-2",
                        },
                        {
                            type: "text",
                            name: "brand_link",
                            text: "Brand Link",
                            value: null,
                            classes: "my-2",
                        },
                    ]);
                } else if (block_name == "Contact Info") {
                    block.features.push([
                        {
                            type: "icon_selector",
                            name: "contact_icon",
                            text: "Icon",
                            value: null,
                            classes: "my-2",
                        },
                        {
                            type: "text",
                            name: "footer_content",
                            text: "Content",
                            value: null,
                            classes: "my-2",
                        },
                        {
                            type: "text",
                            name: "footer_link",
                            text: "Link",
                            value: null,
                            classes: "my-2",
                        },
                    ]);
                } else if (block_name == "FAQs") {
                    const featureIndex = block.features.length;
                    block.features.push([
                        {
                            type: "text",
                            name: "question",
                            text: "Question",
                            value: null,
                            classes: "my-2",
                        },
                        {
                            type: "editor_js",
                            name: `editor_js_${featureIndex}`,
                            tools: ['list', 'header', 'delimiter'], // Specify allowed EditorJS tools (list, header, paragraph, delimiter, etc.) or pass null to enable all available tools
                            reusable_block: true,
                            text: "Answer",
                            value: null,
                            classes: "my-2",
                        }
                    ]);
                } else {
                    console.log('No matching condition for block_name:', block_name);
                }
            }
        });
    }
};

const deleteFeature = (index, blockindex = null, fieldindex = null) => {
    if (fieldindex && blockindex) {
        builderStore.activeTab.layout_settings[blockindex].fields[
            fieldindex
        ].features.splice(index, 1);
    } else {
        builderStore.activeTab.layout_settings.forEach((block) => {
            if (block.name == "repeator") {
                block.features.splice(index, 1);
            }
        });
    }
};

const repeaterLabel = (block_name, feature) => {
    if (block_name == "Features") {
        return feature[2].value ? feature[2].value : "Feature";
    } else if (block_name == "Brands") {
        return feature[1].value ? feature[1].value : "Brand";
    } else if (block_name == "FAQs") {
        return feature[0].value ? feature[0].value : "FAQ";
    } else if (block_name == "Contact Info") {
        return feature[1].value ? feature[1].value : "Info";
    }
}

//image upload logic
interface validationErrorInterface {
    image: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    image: [],
});
function toggleGallery(index = 0) {
    clickedImage.value = null;
    repeatorImage.value = false;
    imageIndex.value = index;
    secondaryImage.value = index == 0 ? false : true;
    validationError.value.image = [];
    emits(
        "openImageGallery",
        repeatorImage,
        imageIndex,
        secondaryImage,
        0,
        0,
        false,
    );
}
function toggleRepeaterGallery(index) {
    clickedImage.value = null;
    repeatorImage.value = true;
    repeatorIndex.value = index;
    validationError.value.image = [];
    emits("openImageGallery", repeatorImage, 0, false, repeatorIndex, 0, false);
}
function toggleFieldsetRepeaterGallery(index, blockindex) {
    clickedImage.value = null;
    repeatorImage.value = true;
    repeatorIndex.value = index;
    validationError.value.image = [];
    emits(
        "openImageGallery",
        repeatorImage,
        0,
        false,
        repeatorIndex,
        blockindex,
        true,
    );
}

const emits = defineEmits([
    "updateColorSettings",
    "updateTypographySettings",
    "updateScrollToTopSettings",
    "openImageGallery",
    "toggleSeoModal",
    "scrollAside",
]);

const updateColorSettings = (colorSetting) => {
    emits("updateColorSettings", colorSetting);
};

const toggleSeoModal = () => {
    emits("toggleSeoModal");
};

const updateTypographySettings = (colorSetting) => {
    emits("updateTypographySettings", colorSetting);
};

const updateScrollToTopSettings = (colorSetting) => {
    emits("updateScrollToTopSettings", colorSetting);
};

function removeImage(block) {
    block.options.image.value = null;
}

function checkAndUpdateContact(formValue, formField) {
    if (builderStore.activeTab.block_type == "header") {
        const blockLength = builderStore.userBlockLayouts.length;
        if (
            formField == "site_email" &&
            (builderStore.userBlockLayouts[blockLength - 2].layout_settings[4]
                .features[1][1].value == "email@company.com" ||
                initialSiteEmailAlter.value)
        ) {
            initialSiteEmailAlter.value = true;
            builderStore.userBlockLayouts[
                blockLength - 2
            ].layout_settings[4].features[1][1].value = formValue;
            builderStore.userBlockLayouts[
                blockLength - 2
            ].layout_settings[4].features[1][2].value = "mailto:" + formValue;
        } else if (
            formField == "site_phone" &&
            (builderStore.userBlockLayouts[blockLength - 2].layout_settings[4]
                .features[0][1].value == "(+12) 123 456 7890" ||
                initialSitePhoneAlter.value)
        ) {
            initialSitePhoneAlter.value = true;
            builderStore.userBlockLayouts[
                blockLength - 2
            ].layout_settings[4].features[0][1].value = formValue;
            builderStore.userBlockLayouts[
                blockLength - 2
            ].layout_settings[4].features[0][2].value = "tel:" + formValue;
        }
    }
}

const checkValidation = (block,max) => {
    if (Number(max) < Number(block.value)) {
        block.value = max;
        setTimeout(() => {
            const event = new Event('input', { bubbles: true });
            document.querySelector(`input[value="${block.value}"]`)?.dispatchEvent(event);
        }, 0);
    }
}

const saveNote = (name, note, featureIndex = null) => {    
    // Handle regular block fields (non-repeater)
    builderStore.activeTab.layout_settings.forEach((block) => {
        if (block.name == name) {
            block.value = note;
        }
        
        // Handle repeater fields
        if (block.name == "repeator" && featureIndex !== null) {
            block.features.forEach((feature, index) => {
                if (index === featureIndex) {
                    feature.forEach((field) => {
                        if (field.name === name || field.name === `editor_js_${featureIndex}`) {
                            field.value = note;
                        }
                    });
                }
            });
        }
        
        // Handle field_group repeater fields  
        if (block.type == "field_group") {
            block.fields.forEach((field) => {
                if (field.type == "repeater" && featureIndex !== null) {
                    field.features.forEach((feature, index) => {
                        if (index === featureIndex) {
                            feature.forEach((fieldset) => {
                                if (fieldset.name === name) {
                                    fieldset.value = note;
                                }
                            });
                        }
                    });
                }
            });
        }
    });
}

</script>

<template>
    <!-- setting -->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <div v-if="builderStore.openSettingTab" >
            <div class="sticky top-0 bg-white z-[9999] group cursor-pointer"  @click="collapseSetting">
                <h2
                    class="admin text-xl px-6 py-4 inline-flex group items-center"
                >
                    <button
                        class="admin -rotate-90 inline-block group-hover:text-primary-100 hover:text-primary-100 transition-all duration-300 ease-in-out"

                    >
                        <ChevronDownSvg />
                    </button>
                    <span
                        class="border-l border-base-30 pl-3 ml-4 inline-flex items-center leading-[1.3]"
                        >{{ builderStore.settingTitle }}</span
                    >
                </h2>
                <div class="border-b border-base-20"></div>
            </div>
            <div class="flex bg-white">
                <span class="flex-1">
                    <input
                        id="travel-layout"
                        v-model="selectedOption"
                        class="hidden peer"
                        name=""
                        type="radio"
                        value="layout"
                        @change="handleTabChange"
                    />
                    <label
                        class="block gap-2 py-3.5 cursor-pointer text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-500 hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                        for="travel-layout"
                    >
                        Content
                    </label>
                </span>
                <span class="flex-1">
                    <input
                        id="travel-style"
                        v-model="selectedOption"
                        class="hidden peer"
                        name=""
                        type="radio"
                        value="style"
                        @change="handleTabChange"
                    />
                    <label
                        class="block gap-2 py-3.5 cursor-pointer text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-500 hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                        for="travel-style"
                    >
                        Style</label
                    >
                </span>
            </div>
            <div class="border-b border-base-20"></div>
            <div v-if="selectedOption === 'layout'">
                <div class="pt-6">
                    <template v-if="builderStore.layout_settings">
                        <template
                            v-for="(
                                block, index
                            ) in builderStore.layout_settings"
                            :key="index"
                        >
                            <div
                                class="px-6"
                                v-if="block.type == 'selection_option'"
                            >
                                <label class="inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <div
                                    class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                    v-if="Object.keys(block.options).length > 1"
                                >
                                    <span
                                        v-for="(option, index) in block.options"
                                        :key="index"
                                        class="block flex-1"
                                    >
                                        <input
                                            :id="index"
                                            v-model="block.value"
                                            :name="block.name"
                                            :value="index"
                                            class="hidden peer"
                                            type="radio"
                                            :checked="
                                                block.value == index
                                                    ? true
                                                    : false
                                            "
                                        />
                                        <label
                                            :for="index"
                                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                        >
                                            {{ option.text }}
                                        </label>
                                    </span>
                                </div>

                                <div
                                    class="space-y-6 mt-6"
                                    v-if="block.value == 'image'"
                                >
                                    <div class="">
                                        <span
                                            class="inline-flex items-center gap-2"
                                        >
                                            <span class="font-medium text-sm"
                                                >Select Image</span
                                            >
                                            <span
                                                v-if="
                                                    block.options.image
                                                        .show_tooltip
                                                "
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="max-w-[200px!important] !z-[99999]"
                                                    :centerMode="true"
                                                    >{{
                                                        block.options.image
                                                            .tooltip
                                                    }}</ToolTip
                                                >
                                            </span>
                                        </span>
                                        <div class="mt-4">
                                            <label
                                                for="gallery-upload"
                                                v-if="
                                                    !block.options.image.value
                                                "
                                            >
                                                <div
                                                    class="rounded p-4 cursor-pointer text-center border border-base-30 w-full"
                                                    @click.prevent="
                                                        toggleGallery(index)
                                                    "
                                                >
                                                    <span
                                                        class="inline-block text-center text-primary-100"
                                                    >
                                                        <UploadSvg />
                                                    </span>
                                                    <p
                                                        class="text-sm mt-2 max-w-[112px] mx-auto"
                                                    >
                                                        <span
                                                            class="font-semibold text-primary-100"
                                                            >Click to
                                                            upload</span
                                                        >
                                                        or drag and drop
                                                    </p>
                                                </div>
                                            </label>
                                            <div class="mt-2">
                                                <div
                                                    v-if="
                                                        block.options.image
                                                            .value
                                                    "
                                                    class="group mx-auto relative max-h-[198px] rounded-lg overflow-hidden"
                                                >
                                                    <img
                                                        :src="
                                                            block.options.image
                                                                .value.path
                                                        "
                                                        class="rounded-lg object-cover"
                                                        :class="
                                                            block.text ==
                                                            'Site Logo'
                                                                ? ''
                                                                : 'w-full h-full'
                                                        "
                                                    />
                                                </div>
                                                <div
                                                    class="mt-4 flex items-center justify-center gap-4"
                                                    v-if="
                                                        block.options.image
                                                            .value
                                                    "
                                                >
                                                    <Button
                                                        class="py-2.5 px-6"
                                                        @click.prevent="
                                                            toggleGallery(index)
                                                        "
                                                    >
                                                        Replace
                                                    </Button>

                                                    <Button
                                                        :danger="true"
                                                        type="button"
                                                        @click="
                                                            removeImage(block)
                                                        "
                                                    >
                                                        Delete
                                                    </Button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class=""
                                        v-if="block.options.image.allow_opacity"
                                    >
                                        <label class="text-sm font-medium"
                                            >Overlay opacity</label
                                        >
                                        <div
                                            class="flex-1 flex gap-4 items-center mt-2.5"
                                        >
                                            <Slider
                                                id="title-size"
                                                v-model="
                                                    block.options.image.opacity
                                                "
                                                :tooltips="false"
                                            ></Slider>
                                            <div class="relative">
                                                <Input
                                                    v-inputResize
                                                    type="number"
                                                    class="inline-block text-center !appearance-none min-w-[52px] !py-2 !h-auto pl-1 pr-5 text-xs sliderInput"
                                                    v-model="
                                                        block.options.image
                                                            .opacity
                                                    "
                                                />

                                                <span
                                                    class="absolute top-[8px] right-[7px] text-xs"
                                                    >%</span
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6" v-if="block.value == 'video'">
                                    <span
                                        class="text-sm inline-block font-medium"
                                    >
                                        Video Iframe
                                    </span>
                                    <div class="mt-2">
                                        <textarea
                                            class="w-full border text-sm placeholder:text-base-40 border-base-30 rounded small-scroll shadow-1 py-2.5 px-4 resize-none min-h-[80px]"
                                            v-autoResize
                                            cols="50"
                                            placeholder="<iframe></iframe>"
                                            v-model="block.options.video.value"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div class="px-6" v-if="block.type == 'text'">
                                <label class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <fieldset class="mt-1.5">
                                    <Input
                                        v-model="block.value"
                                        placeholder="Enter text here"
                                        type="text"
                                        :name="block.name"
                                    />
                                </fieldset>
                            </div>
                            <div class="px-6" v-if="block.type == 'url'">
                                <label class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <fieldset class="mt-1.5">
                                    <Input
                                        v-model="block.value"
                                        placeholder="Enter text here"
                                        type="url"
                                        :name="block.name"
                                    />
                                </fieldset>
                            </div>
                            <div
                                class="px-6"
                                v-if="block.type == 'description'"
                            >
                                <div class="inline-flex items-center gap-1">
                                    <span
                                        class="text-sm inline-block font-medium"
                                        >{{ block.text }}
                                    </span>
                                    <span
                                        v-if="block.show_tooltip"
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="max-w-[200px!important] !z-[99999]"
                                            :centerMode="true"
                                            >{{ block.tooltip }}</ToolTip
                                        >
                                    </span>
                                </div>
                                <fieldset class="mt-1.5">
                                    <textarea
                                        class="w-full break-word border border-base-30 text-sm placeholder:text-base-40 rounded shadow-1 py-2.5 px-4  min-h-[68px] [field-sizing:content]  "
                                        v-model="block.value"
                                        cols="50"
                                        placeholder="Enter text here"
                                        :name="block.name"
                                    ></textarea>
                                </fieldset>
                            </div>
                            <div class="px-6" v-if="block.type == 'select'">
                                <label class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <fieldset
                                    class="mt-1.5"
                                    v-if="block.options.length > 1"
                                >
                                    <v-select
                                        v-model="block.value"
                                        :options="block.options"
                                        :label="option"
                                        class="w-full text-sm"
                                        clearable
                                        placeholder="Select option"
                                        selectOnTab
                                    >
                                        <template #selected-option="option">
                                            <span>{{
                                                snakeToTitle(option.label)
                                            }}</span>
                                        </template>
                                        <template #option="option">
                                            <span>{{
                                                snakeToTitle(option.label)
                                            }}</span>
                                        </template>
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </fieldset>
                                <fieldset
                                    class="mt-1.5"
                                    v-if="block.hasOwnProperty('trips_id')"
                                >
                                    <label
                                        class="text-sm inline-block py-6 font-medium"
                                        v-if="block.value == 'choose_tours'"
                                    >
                                        Choose Tours
                                    </label>
                                    <v-select
                                        v-model="block.trips_id"
                                        :options="tripsData"
                                        class="w-full text-sm"
                                        label="formattedLabel"
                                        clearable
                                        multiple
                                        v-if="block.value == 'choose_tours'"
                                        placeholder="Select tours"
                                        selectOnTab
                                    >
                                        <template #selected-option="option">
                                            <span>{{
                                                option.label
                                            }}</span>
                                        </template>
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </fieldset>
                                <fieldset
                                    class="mt-1.5"
                                    v-if="
                                        block.hasOwnProperty('destinations_id')
                                    "
                                >
                                    <v-select
                                        v-model="block.destinations_id"
                                        :options="destinationsData"
                                        class="w-full text-sm"
                                        clearable
                                        multiple
                                        v-if="block.value == 'custom'"
                                        placeholder="Select Destinations"
                                        selectOnTab
                                    >
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </fieldset>
                                <fieldset
                                    class="mt-1.5"
                                    v-if="block.hasOwnProperty('activities_id')"
                                >
                                    <v-select
                                        v-model="block.activities_id"
                                        :options="activitiesData"
                                        class="w-full text-sm"
                                        clearable
                                        multiple
                                        v-if="block.value == 'custom'"
                                        placeholder="Select Activities"
                                        selectOnTab
                                    >
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </fieldset>
                                <fieldset
                                    class="mt-1.5"
                                    v-if="block.hasOwnProperty('menu_id')"
                                >
                                    <v-select
                                        v-model="block.menu_id"
                                        :options="navigationData"
                                        class="w-full text-sm"
                                        clearable
                                        v-if="block.value == 'custom'"
                                        placeholder="Select Navigation Menu"
                                        selectOnTab
                                    >
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </fieldset>
                                <fieldset
                                    class="mt-1.5"
                                    v-if="block.hasOwnProperty('posts_id')"
                                >
                                    <label
                                        class="text-sm inline-block py-6 font-medium"
                                        v-if="block.value == 'choose_posts'"
                                    >
                                        Choose Posts
                                    </label>
                                    <v-select
                                        v-model="block.posts_id"
                                        :options="postsData"
                                        class="w-full text-sm"
                                        clearable
                                        multiple
                                        v-if="block.value == 'choose_posts'"
                                        placeholder="Select Posts"
                                        selectOnTab
                                    >
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </fieldset>
                            </div>
                            <div
                                class="px-6 flex items-center justify-between"
                                v-if="block.type == 'switch_toggle'"
                            >
                                <div class="inline-flex items-center gap-1">
                                    <span
                                        class="text-sm inline-block font-medium"
                                        >{{ block.text }}
                                    </span>
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="max-w-[200px!important] !z-[99999]"
                                            :centerMode="true"
                                            >{{ block.description }}</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="">
                                    <SwitchToggle
                                        v-model="block.value"
                                        :name="block.name"
                                    />
                                </div>
                            </div>
                            <div
                                class="px-6 mt-6"
                                v-if="block.type == 'slider'"
                            >
                                <span class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </span>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        :id="index"
                                        v-model="block.value"
                                        :tooltips="false"
                                        :name="block.name"
                                        :min="3"
                                        :max="block.max ? block.max : 12"
                                        :step="block.step ? block.step : 3"
                                    ></Slider>

                                    <div class="relative">
                                        <Input
                                            v-inputResize
                                            type="number"
                                            class="inline-block text-center !appearance-none min-w-[52px] !py-2 !h-auto !px-1 text-xs sliderInput"
                                            v-model="block.value"
                                            :max="block.max ? block.max : 12"
                                            @change="checkValidation(block, (block.max ? Number(block.max) : 12))"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6" v-if="block.type == 'repeater'">
                                <Accordion class="px-6" :is-active="true">
                                    <template #AccodionTitle>
                                        <strong class="text-sm font-semibold">{{
                                            block.text
                                        }}</strong>
                                    </template>

                                    <div class="mt-4 space-y-3 px-6 ">
                                        <div
                                            :class="
                                                showRepeater ==
                                                'feature_' + featureindex
                                                    ? 'p-3 bg-primary-10 border-primary-10'
                                                    : 'p-2 border-base-20'
                                            "
                                            v-for="(
                                                feature, featureindex
                                            ) in block.features"
                                            :key="featureindex"
                                            class="border rounded-lg transition-all ease-in-out"
                                        >
                                            <div class="relative flex items-center w-full">
                                                <div
                                                    class="flex-1 min-w-0 cursor-pointer"
                                                    @click="
                                                        showHideRepeater(
                                                            'feature_' +
                                                                featureindex,
                                                        )
                                                    "
                                                >
                                                    <label
                                                        class="text-sm font-medium cursor-pointer truncate block"
                                                        >{{
                                                            repeaterLabel(block.text, feature)
                                                        }}</label
                                                    >
                                                </div>
                                                <div
                                                    class="flex-shrink-0 flex items-center gap-4 bg-transparent pl-2"
                                                >
                                                    <button
                                                        class="inline-block text-base-70 hover:text-primary-100 cursor-pointer"
                                                        type="button"
                                                        @click="
                                                            showHideRepeater(
                                                                'feature_' +
                                                                    featureindex,
                                                            )
                                                        "
                                                    >
                                                        <EditSvg />
                                                    </button>
                                                    <button
                                                        class="inline-block text-base-70 hover:text-alert-red cursor-pointer"
                                                        @click="
                                                            deleteFeature(
                                                                featureindex,
                                                            )
                                                        "
                                                        type="button"
                                                    >
                                                        <DeleteSvg />
                                                    </button>
                                                </div>
                                            </div>
                                            <form
                                                v-if="
                                                    showRepeater ==
                                                    'feature_' + featureindex
                                                "
                                                class="mt-4"
                                            >
                                                <!--  -->
                                                <fieldset class="space-y-4">
                                                    <template
                                                        v-for="(
                                                            field, index
                                                        ) in feature"
                                                        :key="index"
                                                    >
                                                        <template
                                                            v-if="
                                                                field.type ==
                                                                'image_picker'
                                                            "
                                                        >
                                                            <div class="">
                                                                <span
                                                                    class="text-sm inline-flex items-center gap-2"
                                                                >
                                                                    Select Image
                                                                    <span
                                                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                                    >
                                                                        <HelpToolSvg />
                                                                        <ToolTip
                                                                            class="max-w-[200px!important]"
                                                                            :centerMode="
                                                                                true
                                                                            "
                                                                            >Recommended
                                                                            image
                                                                            size
                                                                            187px
                                                                            x
                                                                            187px</ToolTip
                                                                        >
                                                                    </span>
                                                                </span>
                                                                <div
                                                                    class="mt-2"
                                                                >
                                                                    <div
                                                                        v-if="
                                                                            field.value
                                                                        "
                                                                        class="group mx-auto relative max-h-[198px] rounded-lg overflow-hidden"
                                                                    >
                                                                        <img
                                                                            :src="
                                                                                field
                                                                                    .value
                                                                                    .path
                                                                            "
                                                                            class="rounded-lg w-full h-full object-cover"
                                                                        />
                                                                    </div>
                                                                    <div
                                                                        class="mt-4 flex items-center justify-center gap-4"
                                                                        v-if="
                                                                            field.value
                                                                        "
                                                                    >
                                                                        <Button
                                                                            class="py-2.5 px-6"
                                                                            @click.prevent="
                                                                                toggleRepeaterGallery(
                                                                                    featureindex,
                                                                                )
                                                                            "
                                                                        >
                                                                            Replace
                                                                        </Button>

                                                                        <Button
                                                                            :danger="
                                                                                true
                                                                            "
                                                                            type="button"
                                                                            @click.prevent="
                                                                                field.value =
                                                                                    null
                                                                            "
                                                                        >
                                                                            Delete
                                                                        </Button>
                                                                    </div>
                                                                </div>
                                                                <div
                                                                    class="mt-4"
                                                                    v-if="
                                                                        !field.value
                                                                    "
                                                                >
                                                                    <label
                                                                        for="gallery-upload"
                                                                    >
                                                                        <div
                                                                            class="rounded p-4 cursor-pointer text-center border border-base-30 w-full"
                                                                            @click.prevent="
                                                                                toggleRepeaterGallery(
                                                                                    featureindex,
                                                                                )
                                                                            "
                                                                        >
                                                                            <span
                                                                                class="inline-block text-center text-primary-100"
                                                                            >
                                                                                <UploadSvg />
                                                                            </span>
                                                                            <p
                                                                                class="text-sm mt-2 max-w-[112px] mx-auto"
                                                                            >
                                                                                <span
                                                                                    class="font-semibold text-primary-100"
                                                                                    >Click
                                                                                    to
                                                                                    upload</span
                                                                                >
                                                                                or
                                                                                drag
                                                                                and
                                                                                drop
                                                                            </p>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template
                                                            v-if="
                                                                field.type ==
                                                                'icon_selector'
                                                            "
                                                        >
                                                            <div class="">
                                                                <label
                                                                    class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                                    >{{
                                                                        field.text
                                                                    }}</label
                                                                >
                                                                <fieldset class="bg-white">
                                                                    <IconList
                                                                        class="six-cols text-sm"
                                                                        style="
                                                                            --vs-border-radius: 8px;
                                                                        "
                                                                        v-model="
                                                                            field.value
                                                                        "
                                                                        :showText='false'
                                                                    />
                                                                </fieldset>
                                                            </div>
                                                        </template>
                                                        <template
                                                            v-if="
                                                                field.type ==
                                                                'color_picker'
                                                            "
                                                        >
                                                            <div
                                                                class="flex items-center justify-between"
                                                            >
                                                                <label
                                                                    class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                                >
                                                                    {{
                                                                        field.text
                                                                    }}
                                                                </label>
                                                                <div
                                                                    class="relative inline-flex"
                                                                >
                                                                    <span
                                                                        :style="`background-color: ${field.value}`"
                                                                        class="w-5 h-5 rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                                                                        @click="
                                                                            colorPicker(
                                                                                field.name +
                                                                                    '_' +
                                                                                    featureindex,
                                                                            )
                                                                        "
                                                                    >
                                                                    </span>
                                                                    <div
                                                                        v-if="
                                                                            showColorPicker ==
                                                                            field.name +
                                                                                '_' +
                                                                                featureindex
                                                                        "
                                                                        class="color-picker--wrapper right-0 top-[calc(100%_+_10px)]"
                                                                    >
                                                                        <ColorPicker
                                                                            :color="
                                                                                field.value
                                                                            "
                                                                            :colors-default="
                                                                                defaultColors
                                                                            "
                                                                            :sucker-area="[]"
                                                                            :sucker-canvas="
                                                                                null
                                                                            "
                                                                            theme="light"
                                                                            @changeColor="
                                                                                travelColorPicker
                                                                            "
                                                                            @openSucker="
                                                                                openSucker
                                                                            "
                                                                        />
                                                                        <button
                                                                            @click="
                                                                                () =>
                                                                                    (showColorPicker = false)
                                                                            "
                                                                        >
                                                                            Close
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <template
                                                            v-if="
                                                                field.type ==
                                                                'text'
                                                            "
                                                        >
                                                            <div class="">
                                                                <label
                                                                    class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                                    >{{
                                                                        field.text
                                                                    }}</label
                                                                >
                                                                <Input
                                                                    inputType="text"
                                                                    placeholder="Enter your title"
                                                                    v-model="
                                                                        field.value
                                                                    "
                                                                />
                                                            </div>
                                                        </template>
                                                        <template
                                                            v-if="
                                                                field.type ==
                                                                'description'
                                                            "
                                                        >
                                                            <div class="">
                                                                <label
                                                                    class="inline-block text-sm font-semibold text-base-500 mb-1.5"
                                                                    >{{
                                                                        field.text
                                                                    }}</label
                                                                >
                                                                <textarea
                                                                    class="mt-1.5 w-full border border-base-30 text-sm placeholder:text-base-40 rounded shadow-1 py-2.5 px-4"
                                                                    v-model="
                                                                        field.value
                                                                    "
                                                                    cols="50"
                                                                    placeholder="Enter text here"
                                                                    :name="
                                                                        field.name
                                                                    "
                                                                    v-autoResize
                                                                ></textarea>
                                                            </div>
                                                        </template>
                                                        <template
                                                            v-if="
                                                                field.type ==
                                                                'editor_js'
                                                            "
                                                        >
                                                            <div class="editor-aside-editor-js">
                                                                <label
                                                                    class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                                    >{{
                                                                        field.text
                                                                    }}</label
                                                                >
                                                                <fieldset class="text-sm bg-white border border-base-30 rounded px-2.5 pb-2.5">
                                                                    <IframeEditor
                                                                        :note="field.value"
                                                                        :tools="field.tools ? getSelectedTools(field.tools) : getAllTools(['nestedList'])"
                                                                        :reusable-block="field.reusable_block"
                                                                        @save-note="saveNote(field.name, $event, featureindex)"
                                                                    />
                                                                </fieldset>
                                                            </div>
                                                        </template>
                                                    </template>
                                                </fieldset>
                                            </form>
                                        </div>
                                        <div class="">
                                            <button
                                                class="flex items-center justify-between text-sm font-normal rounded-lg text-primary-100 hover:text-primary-100/80 group cursor-pointer"
                                                @click="addField(block.text)"
                                            >
                                                <span
                                                    class="flex items-center gap-2 group-hover:gap-2.5 transition-all duration-100 ease-in-out"
                                                >
                                                    <AddInsideCircleSvg />
                                                    Add
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </Accordion>
                            </div>
                            <!--title input field: contact information , header button-->
                            <div
                                class="px-6"
                                v-if="block.type == 'field_group'"
                            >
                                <div class="">
                                    <label class="block font-medium">{{
                                        block.text
                                    }}</label>
                                    <div
                                        class="mt-4 space-y-4"
                                        v-for="(
                                            field, fieldindex
                                        ) in block.fields"
                                        :key="fieldindex"
                                    >
                                        <div
                                            class="mt-6"
                                            v-if="field.type == 'repeater'"
                                        >
                                            <Accordion
                                                class=""
                                                :is-active="true"
                                            >
                                                <template #AccodionTitle>
                                                    <strong
                                                        class="text-sm font-semibold"
                                                        >{{
                                                            field.text
                                                        }}</strong
                                                    >
                                                </template>

                                                <div
                                                    class="mt-4 space-y-3 px-4 -mx-4"
                                                >
                                                    <div
                                                        :class="
                                                            showRepeater ==
                                                            'feature_' +
                                                                featureindex
                                                                ? 'p-3 bg-primary-10 border-primary-10'
                                                                : 'p-2 border-base-20'
                                                        "
                                                        v-for="(
                                                            feature,
                                                            featureindex
                                                        ) in field.features"
                                                        :key="featureindex"
                                                        class="border rounded-lg transition-all ease-in-out"
                                                    >
                                                        <div class="relative flex items-center w-full">
                                                            <div
                                                                class="flex-1 min-w-0 cursor-pointer"
                                                                @click="
                                                                    showHideRepeater(
                                                                        'feature_' +
                                                                            featureindex,
                                                                    )
                                                                "
                                                            >
                                                                <label
                                                                    class="text-sm font-medium cursor-pointer truncate block"
                                                                    >{{
                                                                        field.text ==
                                                                        "Features"
                                                                            ? feature[2]
                                                                                  .value
                                                                                ? feature[2]
                                                                                      .value
                                                                                : "Feature"
                                                                            : feature[1]
                                                                                    .value
                                                                              ? feature[1]
                                                                                    .value
                                                                              : "Brand"
                                                                    }}</label
                                                                >
                                                            </div>
                                                            <span
                                                                class="flex-shrink-0 flex items-center gap-4 bg-transparent pl-2"
                                                            >
                                                                <button
                                                                    class="inline-block text-base-70 hover:text-primary-100 cursor-pointer"
                                                                    type="button"
                                                                    @click="
                                                                        showHideRepeater(
                                                                            'feature_' +
                                                                                featureindex,
                                                                        )
                                                                    "
                                                                >
                                                                    <EditSvg />
                                                                </button>
                                                                <button
                                                                    class="inline-block text-base-70 hover:text-alert-red cursor-pointer"
                                                                    @click="
                                                                        deleteFeature(
                                                                            featureindex,
                                                                            index,
                                                                            fieldindex,
                                                                        )
                                                                    "
                                                                    type="button"
                                                                >
                                                                    <DeleteSvg />
                                                                </button>
                                                            </span>
                                                        </div>
                                                        <form
                                                            v-if="
                                                                showRepeater ==
                                                                'feature_' +
                                                                    featureindex
                                                            "
                                                            class="mt-4"
                                                        >
                                                            <fieldset
                                                                class="space-y-4"
                                                            >
                                                                <template
                                                                    v-for="(
                                                                        fieldset,
                                                                        fieldsetindex
                                                                    ) in feature"
                                                                    :key="
                                                                        fieldsetindex
                                                                    "
                                                                >
                                                                    <template
                                                                        v-if="
                                                                            fieldset.type ==
                                                                            'image_picker'
                                                                        "
                                                                    >
                                                                        <div
                                                                            class=""
                                                                        >
                                                                            <span
                                                                                class="text-sm inline-flex items-center gap-2"
                                                                            >
                                                                                Select
                                                                                Image
                                                                                <span
                                                                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                                                >
                                                                                    <HelpToolSvg />
                                                                                    <ToolTip
                                                                                        class="max-w-[200px!important]"
                                                                                        :centerMode="
                                                                                            true
                                                                                        "
                                                                                    >
                                                                                        Recommended
                                                                                        image
                                                                                        size
                                                                                        187px
                                                                                        x
                                                                                        187px
                                                                                    </ToolTip>
                                                                                </span>
                                                                            </span>
                                                                            <div
                                                                                class="mt-2"
                                                                            >
                                                                                <div
                                                                                    v-if="
                                                                                        fieldset.value
                                                                                    "
                                                                                    class="group mx-auto relative max-h-[198px] rounded-lg overflow-hidden"
                                                                                >
                                                                                    <img
                                                                                        :src="
                                                                                            fieldset
                                                                                                .value
                                                                                                .path
                                                                                        "
                                                                                        class="rounded-lg object-cover"
                                                                                        :class="
                                                                                            fieldset.text ==
                                                                                                'Affiliation Logo' ||
                                                                                            fieldset.text ==
                                                                                                'Recommendation Logo'
                                                                                                ? ''
                                                                                                : 'w-full h-full'
                                                                                        "
                                                                                    />
                                                                                </div>
                                                                                <div
                                                                                    class="mt-4 flex items-center justify-center gap-4"
                                                                                    v-if="
                                                                                        fieldset.value
                                                                                    "
                                                                                >
                                                                                    <Button
                                                                                        class="py-2.5 px-6"
                                                                                        @click.prevent="
                                                                                            toggleFieldsetRepeaterGallery(
                                                                                                featureindex,
                                                                                                index,
                                                                                            )
                                                                                        "
                                                                                    >
                                                                                        Replace
                                                                                    </Button>

                                                                                    <Button
                                                                                        :danger="
                                                                                            true
                                                                                        "
                                                                                        type="button"
                                                                                        @click.prevent="
                                                                                            fieldset.value =
                                                                                                null
                                                                                        "
                                                                                    >
                                                                                        Delete
                                                                                    </Button>
                                                                                </div>
                                                                            </div>
                                                                            <div
                                                                                class="mt-4"
                                                                                v-if="
                                                                                    !fieldset.value
                                                                                "
                                                                            >
                                                                                <label
                                                                                    for="gallery-upload"
                                                                                >
                                                                                    <div
                                                                                        class="rounded p-4 cursor-pointer text-center border border-base-30 w-full"
                                                                                        @click.prevent="
                                                                                            toggleFieldsetRepeaterGallery(
                                                                                                featureindex,
                                                                                                index,
                                                                                            )
                                                                                        "
                                                                                    >
                                                                                        <span
                                                                                            class="inline-block text-center text-primary-100"
                                                                                        >
                                                                                            <UploadSvg />
                                                                                        </span>
                                                                                        <p
                                                                                            class="text-sm mt-2 max-w-[112px] mx-auto"
                                                                                        >
                                                                                            <span
                                                                                                class="font-semibold text-primary-100"
                                                                                                >Click
                                                                                                to
                                                                                                upload</span
                                                                                            >
                                                                                            or
                                                                                            drag
                                                                                            and
                                                                                            drop
                                                                                        </p>
                                                                                    </div>
                                                                                </label>
                                                                            </div>
                                                                        </div>
                                                                    </template>
                                                                    <template
                                                                        v-if="
                                                                            fieldset.type ==
                                                                            'icon_selector'
                                                                        "
                                                                    >
                                                                        <div
                                                                            class=""
                                                                        >
                                                                            <label
                                                                                class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                                                >{{
                                                                                    fieldset.text
                                                                                }}</label
                                                                            >
                                                                            <fieldset class="bg-white">
                                                                                <IconList
                                                                                    class="six-cols"
                                                                                    style="
                                                                                        --vs-border-radius: 8px;
                                                                                    "
                                                                                    v-model="
                                                                                        fieldset.value
                                                                                    "
                                                                                      :showText='false'
                                                                                />
                                                                            </fieldset>
                                                                        </div>
                                                                    </template>
                                                                    <template
                                                                        v-if="
                                                                            fieldset.type ==
                                                                            'color_picker'
                                                                        "
                                                                    >
                                                                        <div
                                                                            class="flex items-center justify-between"
                                                                        >
                                                                            <label
                                                                                class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                                            >
                                                                                {{
                                                                                    fieldset.text
                                                                                }}
                                                                            </label>
                                                                            <div
                                                                                class="relative inline-flex"
                                                                            >
                                                                                <span
                                                                                    :style="`background-color: ${fieldset.value}`"
                                                                                    class="w-5 h-5 rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                                                                                    @click="
                                                                                        colorPicker(
                                                                                            fieldset.name +
                                                                                                '_' +
                                                                                                featureindex,
                                                                                        )
                                                                                    "
                                                                                >
                                                                                </span>
                                                                                <div
                                                                                    v-if="
                                                                                        showColorPicker ==
                                                                                        fieldset.name +
                                                                                            '_' +
                                                                                            featureindex
                                                                                    "
                                                                                    class="color-picker--wrapper right-0 top-[calc(100%_+_10px)]"
                                                                                >
                                                                                    <ColorPicker
                                                                                        :color="
                                                                                            fieldset.value
                                                                                        "
                                                                                        :colors-default="
                                                                                            defaultColors
                                                                                        "
                                                                                        :sucker-area="[]"
                                                                                        :sucker-canvas="
                                                                                            null
                                                                                        "
                                                                                        theme="light"
                                                                                        @changeColor="
                                                                                            travelColorPicker
                                                                                        "
                                                                                        @openSucker="
                                                                                            openSucker
                                                                                        "
                                                                                    />
                                                                                    <button
                                                                                        @click="
                                                                                            () =>
                                                                                                (showColorPicker = false)
                                                                                        "
                                                                                    >
                                                                                        Close
                                                                                    </button>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </template>
                                                                    <template
                                                                        v-if="
                                                                            fieldset.type ==
                                                                            'text'
                                                                        "
                                                                    >
                                                                        <div
                                                                            class=""
                                                                        >
                                                                            <label
                                                                                class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                                                >{{
                                                                                    fieldset.text
                                                                                }}</label
                                                                            >
                                                                            <Input
                                                                                inputType="text"
                                                                                placeholder="Enter your title"
                                                                                v-model="
                                                                                    fieldset.value
                                                                                "
                                                                            />
                                                                        </div>
                                                                    </template>
                                                                    <template
                                                                        v-if="
                                                                            fieldset.type ==
                                                                            'description'
                                                                        "
                                                                    >
                                                                        <div
                                                                            class=""
                                                                        >
                                                                            <label
                                                                                class="inline-block text-sm font-semibold text-base-500 mb-1.5"
                                                                                >{{
                                                                                    fieldset.text
                                                                                }}</label
                                                                            >
                                                                            <textarea
                                                                                class="mt-1.5 w-full border border-base-30 text-sm placeholder:text-base-40 rounded shadow-1 py-2.5 px-4"
                                                                                v-model="
                                                                                    fieldset.value
                                                                                "
                                                                                cols="50"
                                                                                placeholder="Enter text here"
                                                                                :name="
                                                                                    fieldset.name
                                                                                "
                                                                                v-autoResize
                                                                            ></textarea>
                                                                        </div>
                                                                    </template>
                                                                    <template
                                                                        v-if="
                                                                            fieldset.type ==
                                                                            'editor_js'
                                                                        "
                                                                    >
                                                                        <div class="editor-aside-editor-js">
                                                                            <label class="text-sm inline-block font-medium">
                                                                                {{ fieldset.text }}
                                                                            </label>
                                                                            <fieldset class="mt-1.5 text-sm">
                                                                                <IframeEditor
                                                                                    :note="fieldset.value"
                                                                                    :tools="fieldset.tools ? getSelectedTools(fieldset.tools) : getAllTools(['nestedList'])"
                                                                                    :reusable-block="fieldset.reusable_block"
                                                                                    @save-note="saveNote(fieldset.name, $event, featureindex)"
                                                                                />
                                                                            </fieldset>
                                                                        </div>
                                                                    </template>
                                                                </template>
                                                            </fieldset>
                                                        </form>
                                                    </div>
                                                    <div class="">
                                                        <button
                                                            class="flex items-center justify-between text-sm font-normal rounded-lg text-primary-100 hover:text-primary-100/80 group cursor-pointer"
                                                            @click="
                                                                addField(
                                                                    field.text,
                                                                    index,
                                                                    fieldindex,
                                                                )
                                                            "
                                                        >
                                                            <span
                                                                class="flex items-center gap-2 group-hover:gap-2.5 transition-all duration-100 ease-in-out"
                                                            >
                                                                <AddInsideCircleSvg />
                                                                Add
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </Accordion>
                                        </div>
                                        <div
                                            class="flex items-center justify-between"
                                            v-if="field.type == 'switch_toggle'"
                                        >
                                            <div
                                                class="inline-flex items-center gap-1"
                                            >
                                                <span
                                                    class="text-sm inline-block font-medium"
                                                    >{{ field.text }}
                                                </span>
                                                <span
                                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                >
                                                    <HelpToolSvg />
                                                    <ToolTip
                                                        class="max-w-[200px!important] !z-[99999]"
                                                        :centerMode="true"
                                                        >{{
                                                            field.description
                                                        }}</ToolTip
                                                    >
                                                </span>
                                            </div>
                                            <div class="">
                                                <SwitchToggle
                                                    v-model="field.value"
                                                    :name="field.name"
                                                />
                                            </div>
                                        </div>
                                        <div
                                            class=""
                                            v-if="field.type == 'text'"
                                        >
                                            <label
                                                class="text-sm block font-medium"
                                            >
                                                {{ field.text }}
                                            </label>
                                            <fieldset class="mt-1.5">
                                                <Input
                                                    v-model="field.value"
                                                    placeholder="Enter text here"
                                                    type="text"
                                                    @change="
                                                        checkAndUpdateContact(
                                                            field.value,
                                                            field.name,
                                                        )
                                                    "
                                                    :name="field.name"
                                                />
                                            </fieldset>
                                        </div>
                                        <div
                                            class=""
                                            v-if="field.type == 'url'"
                                        >
                                            <template v-if="block.fields[fieldindex-1].type=='switch_toggle' && block.fields[fieldindex-1].name=='show_link_logo' && ! block.fields[fieldindex-1].value">
                                                
                                            </template>
                                            <template v-else>
                                                <label
                                                    class="text-sm block font-medium"
                                                >
                                                    {{ field.text }}
                                                </label>
                                                <fieldset class="mt-1.5">
                                                    <Input
                                                        v-model="field.value"
                                                        placeholder="Enter text here"
                                                        type="url"
                                                        :name="field.name"
                                                    />
                                                </fieldset>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- social_network -->
                            <div
                                class="px-6"
                                v-if="block.type == 'social_network'"
                            >
                                <div class="">
                                    <label class="block font-medium">{{
                                        block.text
                                    }}</label>
                                    <fieldset class="mt-1.5">
                                        <v-select
                                            v-model="block.value"
                                            :options="block.options"
                                            class="w-full text-sm"
                                            clearable
                                            multiple
                                            placeholder="Select option"
                                            selectOnTab
                                        >
                                            <template #selected-option="option">
                                                <span>{{
                                                    snakeToTitle(option.label)
                                                }}</span>
                                            </template>
                                            <template #option="option">
                                                <span>{{
                                                    snakeToTitle(option.label)
                                                }}</span>
                                            </template>
                                            <template v-slot:no-options>
                                                <span></span>
                                            </template>
                                        </v-select>
                                    </fieldset>
                                    <template
                                        v-for="(
                                            site_url, urlindex
                                        ) in block.url"
                                        :key="urlindex"
                                    >
                                        <div
                                            class="mt-1.5"
                                            v-if="
                                                block.value.includes(urlindex)
                                            "
                                        >
                                            <label
                                                class="text-sm inline-block font-medium"
                                            >
                                                {{ site_url.text }}
                                            </label>
                                            <fieldset class="mt-1.5">
                                                <Input
                                                    v-model="site_url.value"
                                                    placeholder="Enter link"
                                                    type="url"
                                                    :name="site_url.name"
                                                />
                                            </fieldset>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            <div
                                class="px-6"
                                v-if="block.type == 'review_platforms'"
                            >
                                <div class="">
                                    <label class="block font-medium">{{
                                        block.text
                                    }}</label>
                                    <fieldset class="mt-1.5">
                                        <v-select
                                            v-model="block.value"
                                            :options="reviewPlatforms"
                                            class="w-full text-sm"
                                            clearable
                                            multiple
                                            placeholder="Select option"
                                            selectOnTab
                                        >
                                            <template #selected-option="option">
                                                <span>{{
                                                    snakeToTitle(option.label)
                                                }}</span>
                                            </template>
                                            <template #option="option">
                                                <span>{{
                                                    snakeToTitle(option.label)
                                                }}</span>
                                            </template>
                                            <template v-slot:no-options>
                                                <span></span>
                                            </template>
                                        </v-select>
                                    </fieldset>
                                </div>
                            </div>
                            <template v-if="block.type == 'editor_js'">
                                <div class="px-6 editor-aside-editor-js">
                                    <label class="text-sm inline-block font-medium">
                                        {{ block.text }}
                                    </label>
                                    <fieldset class="mt-1.5 text-sm">
                                        <IframeEditor 
                                            :note="block.value" 
                                            :tools="block.tools ? getSelectedTools(block.tools) : getAllTools(['nestedList'])"
                                            :reusable-block="block.reusable_block"
                                            @save-note="saveNote(block.name, $event)"
                                        />
                                    </fieldset>
                                </div>
                            </template>
                            <div
                                class="border-base-20"
                                :class="block.classes ? block.classes : ''"
                            ></div>
                        </template>
                    </template>
                </div>
            </div>
            <div v-if="selectedOption === 'style'">
                <div class="pt-6">
                    <template v-if="builderStore.layout_settings">
                        <template
                            v-for="(
                                block, index
                            ) in builderStore.style_settings"
                            :key="index"
                        >
                            <div
                                class="px-6"
                                v-if="block.type == 'selection_option'"
                            >
                                <label class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <fieldset
                                    class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                >
                                    <span
                                        v-for="(option, index) in block.options"
                                        :key="index"
                                        class="block flex-1"
                                    >
                                        <input
                                            :id="index"
                                            v-model="block.value"
                                            :name="block.name"
                                            :value="index"
                                            class="hidden peer"
                                            type="radio"
                                            :checked="
                                                block.value == index
                                                    ? true
                                                    : false
                                            "
                                        />
                                        <label
                                            :for="index"
                                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                        >
                                            {{ option.text }}
                                        </label>
                                    </span>
                                </fieldset>
                            </div>
                            <div class="px-6" v-if="block.type == 'slider'">
                                <p class="font-medium">
                                    {{ block.text }}
                                </p>

                                <fieldset
                                    v-for="(option, index) in block.options"
                                    :key="index"
                                    class="mt-4"
                                >
                                    <legend
                                        class="text-sm inline-block font-medium"
                                    >
                                        {{ option.text }}
                                    </legend>
                                    <div class="flex gap-4 items-center mt-2.5">
                                        <Slider
                                            :id="index"
                                            v-model="option.value"
                                            :tooltips="false"
                                            :name="block.name"
                                            class="flex-1"
                                            :max="option.max ? Number(option.max) : 100"
                                            :min="option.min ? Number(option.min) : 0"
                                        ></Slider>

                                        <div class="relative">
                                            <Input
                                                v-inputResize
                                                type="number"
                                                class="inline-block text-center !appearance-none min-w-[52px] !py-2 !h-auto pl-1 pr-5 text-xs sliderInput"
                                                v-model="option.value"
                                                :max="option.max ? Number(option.max) : 100"
                                                @change="checkValidation(option, (option.max ? Number(option.max) : 100))"
                                            />

                                            <span
                                                class="absolute top-[8px] right-[7px] text-xs"
                                                >px</span
                                            >
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="px-6" v-if="block.type == 'select'">
                                <label class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <fieldset
                                    class="mt-1.5"
                                    v-if="block.options.length > 1"
                                >
                                    <v-select
                                        v-model="block.value"
                                        :options="block.options"
                                        :label="option"
                                        class="w-full text-sm"
                                        clearable
                                        placeholder="Select option"
                                        selectOnTab
                                    >
                                        <template #selected-option="option">
                                            <span>{{
                                                snakeToTitle(option.label)
                                            }}</span>
                                        </template>
                                        <template #option="option">
                                            <span>{{
                                                snakeToTitle(option.label)
                                            }}</span>
                                        </template>
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </fieldset>
                            </div>
                            <div
                                class="px-6 flex items-center justify-between"
                                v-if="block.type == 'color_picker' && block.text !=='Main Bar Text'"
                            >
                                <label class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <fieldset class="relative inline-flex">
                                    <span
                                        :style="`background-color: ${block.value}`"
                                        class="w-5 h-5 rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                                        @click="colorPicker(block.name)"
                                    >
                                    </span>
                                    <div
                                        v-if="showColorPicker == block.name"
                                        class="color-picker--wrapper right-0 top-[calc(100%_+_10px)]"
                                    >
                                        <ColorPicker
                                            :color="block.value"
                                            :colors-default="defaultColors"
                                            :sucker-area="[]"
                                            :sucker-canvas="null"
                                            :sucker-hide="showColorPicker"
                                            theme="light"
                                            @changeColor="travelColorPicker"
                                            @openSucker="openSucker"
                                        />
                                        <button
                                            @click="
                                                () => (showColorPicker = false)
                                            "
                                        >
                                            Close
                                        </button>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="px-6" v-if="block.type == 'custom_css'">
                                <label class="text-sm inline-block font-medium">
                                    {{ block.text }}
                                </label>
                                <fieldset class="mt-1.5">
                                    <textarea
                                        class="w-full border border-base-30 text-sm placeholder:text-base-40 rounded shadow-1 py-2.5 px-4 resize-none min-h-[150px] font-mono"
                                        v-model="block.value"
                                        cols="50"
                                        placeholder="Add CSS here"
                                        :name="block.name"
                                        v-autoResize
                                    ></textarea>
                                </fieldset>
                            </div>
                            <div
                                class="border-base-20"
                                v-if="block.text !=='Main Bar Text'"
                                :class="block.classes ? block.classes : ''"
                            ></div>
                        </template>
                    </template>
                </div>
            </div>
        </div>
        <div v-else >
            <div class="" v-if="builderStore.showGlobalSettingTab">
                <EditorGlobalSettingAside
                    @updateColorSettings="updateColorSettings"
                    @updateTypographySettings="updateTypographySettings"
                    @updateScrollToTopSettings="updateScrollToTopSettings"
                />
            </div>
            <div v-if="builderStore.showSeoSettingTab">
                <SeoSettingAside @toggleSeoModal="toggleSeoModal" />
            </div>
            <div v-if="builderStore.showPageSettingTab">
                <div class="">
                    <EditorHeaderAside />
                </div>
                <div class="border-b border-base-30"></div>
                <div class="pt-6">
                    <EditorContentAside />
                </div>
                <div class="border-b border-base-30"></div>
                <div class="">
                    <EditorFooterAside />
                </div>
            </div>
        </div>
    </transition>
</template>
<style scoped>
.sliderInput::-webkit-outer-spin-button,
.sliderInput::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
</style>
<style>
.editor-aside-editor-js .ce-popover__container{
    --popover-left: 10px !important;
}
.editor-aside-editor-js .codex-editor__redactor{
    padding-bottom: 20px !important;
}
.editor-aside-editor-js .codex-editor--narrow .codex-editor__redactor{
    margin-right: 0 !important;
}
.editor-aside-editor-js .ce-toolbar__actions.ce-toolbar__actions--opened {
    background-color: #fff;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
</style>
