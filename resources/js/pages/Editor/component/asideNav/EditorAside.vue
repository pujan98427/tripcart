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
import CheckBox from "@/components/CheckBox.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import EditorHeaderAside from "./EditorHeaderAside.vue";
import EditorContentAside from "./EditorContentAside.vue";
import EditorFooterAside from "./EditorFooterAside.vue";
import IconList from "@/components/IconList.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ColorPicker } from "vue-color-kit";
import "vue-color-kit/dist/vue-color-kit.css";
import axios, { AxiosError, AxiosResponse } from "axios";
import ValidationError from "@/components/ValidationError.vue";
import Modal from "@/components/Modal.vue";
import { createToaster } from "@/toast";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";

//image derivatives
const { imageModal, images, toggleImageModal, closeModal, getGalleryImages } =
    useImageModal();
const {
    selectedImage,
    fileInput,
    imageUrls,
    filesArray,
    previewImages,
    removeUploadedImage,
    uploadInGallery,
    imageDrop,
    upload_in_progress,
} = useGalleryFunctions();
const imageId = ref(null);
const toast = createToaster();
const showRepeater = ref(false);
const secondaryImage = ref(false);
const repeatorImage = ref(false);
const repeatorIndex = ref(0);
const builderStore = useBuilderStore();
const showColorPicker = ref(false);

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
const tripsData = ref({});
const destinationsData = ref({});
const activitiesData = ref({});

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
    getGalleryImages();
});

const getTrips = (): void => {
    axios
        .get("/api/v1/trips/all-trips")
        .then((response: AxiosResponse) => {
            tripsData.value = response.data.data.trips;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            console.log(error);
        });
};
const getDestinations = (): void => {
    axios
        .get("/api/v1/trip/destinations/all-destinations")
        .then((response: AxiosResponse) => {
            destinationsData.value = response.data.data.destinations;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            console.log(error);
        });
};
const getActivities = (): void => {
    axios
        .get("/api/v1/get-trip-activities")
        .then((response: AxiosResponse) => {
            activitiesData.value = response.data.data.activities;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            console.log(error);
        });
};
const collapseSetting = () => {
    builderStore.openSettingTab = false;
    builderStore.settingTitle = "";
    builderStore.settings = "";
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

const addField = (block_name) => {
    builderStore.activeTab.layout_settings.forEach((block) => {
        if (block.name == "repeator") {
            if (block_name == "Features") {
                block.features.push([
                    {
                        type: "image_picker",
                        name: "feature_image",
                        text: "Feature Image",
                        value: null,
                        classes: "my-2",
                    },
                    {
                        type: "icon_selector",
                        name: "feature_icon",
                        text: "Icon",
                        value: null,
                        classes: "my-2",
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
            }   else if (block_name == "Brands") {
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
            }
        }
    });
};

const deleteFeature = (index) => {
    builderStore.activeTab.layout_settings.forEach((block) => {
        if (block.name == "repeator") {
            block.features.splice(index, 1);
        }
    });
};

//image upload logic
interface validationErrorInterface {
    image: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    image: [],
});
function toggleGallery(index = 0) {
    repeatorImage.value = false;
    secondaryImage.value = index == 0 ? false : true;
    imageUrls.value = [];
    validationError.value.image = [];
    toggleImageModal();
}
function toggleRepeaterGallery(index) {
    repeatorImage.value = true;
    repeatorIndex.value = index;
    imageUrls.value = [];
    validationError.value.image = [];
    toggleImageModal();
}
interface galleryFormDataInterface {
    id: number | null;
    title: string;
    caption: string;
    alt_text: string;
    size: string;
    height: string;
    width: string;
    path: string;
    created_at: string;
}
const galleryFormData = ref<galleryFormDataInterface>({
    id: null,
    title: "",
    caption: "",
    alt_text: "",
    height: "",
    width: "",
    size: "",
    path: "",
    created_at: "",
});

const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});

const toggleAttachmentDetail = (image): void => {
    galleryFormData.value.id = image.id;
    galleryFormData.value.title = image.title;
    galleryFormData.value.caption = image.caption;
    galleryFormData.value.path = image.path;
    galleryFormData.value.alt_text = image.alt_text;
    galleryFormData.value.width = image.width;
    galleryFormData.value.height = image.height;
    galleryFormData.value.size = image.size;
    galleryFormData.value.created_at = image.created_at;
    galleryDirective.attachmentDetail = true;
    imageId.value = image.id;
};
const updateImageInfo = (): void => {
    axios
        .put(
            `/api/v1/gallery/update-image-info/${imageId.value}`,
            galleryFormData.value,
        )
        .then((response: AxiosResponse) => {
            getGalleryImages();
            toggleImageModal();
            toast.success("Image Info updated successfully");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        });
};

function handleGalleryTabChange(event) {
    galleryDirective.selectedOption = event.target.value;
}

const previewImagesGallery = () => {
    previewImages();
    uploadInEditor();
};

const dropImagesGallery = ($event) => {
    imageDrop($event);
    uploadInEditor();
};
const uploadInEditor = (): void => {
    uploadInGallery()
        .then((response) => {
            getGalleryImages();
            validationError.value.image = [];
            toast.success("Image uploaded successfully");
            galleryDirective.selectedOption = "library";
        })
        .catch((error) => {
            validationError.value.image = error.response.data.errors;
            toast.error("Unable to upload images");
        });
};
function selectThisImage(image) {
    if (repeatorImage.value == true) {
        builderStore.activeTab.layout_settings[1].features[repeatorIndex.value][0].value = image;
    }else{
        if (secondaryImage.value == true) {
            builderStore.activeTab.layout_settings[1].options.image.value = image;
        } else {
            builderStore.activeTab.layout_settings[0].options.image.value = image;
        }
    }
    imageModal.value = false;
    galleryFormData.value = {
        id: null,
        title: "",
        caption: "",
        alt_text: "",
        height: "",
        width: "",
        size: "",
        path: "",
        created_at: "",
    };
}

function removeImage(block) {
    block.options.image.value = null;
}
</script>

<template>
    <!-- setting -->

    <div v-if="builderStore.openSettingTab" class="">
        <h2 class="text-xl px-6 py-4 inline-flex items-center">
            <button class="-rotate-90 inline-block" @click="collapseSetting">
                <ChevronDownSvg />
            </button>
            <span
                class="border-l border-base-30 pl-3 ml-4 inline-flex items-center leading-[1.3]"
                >{{ builderStore.settingTitle }}</span
            >
        </h2>
        <div class="border-b border-base-20"></div>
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
                    Layout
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
                        v-for="(block, index) in builderStore.layout_settings"
                        :key="index"
                    >
                        <div
                            class="px-6"
                            v-if="block.type == 'selection_option'"
                        >
                            <label class="text-sm inline-block">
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
                                            block.value == index ? true : false
                                        "
                                    />
                                    <label
                                        :for="index"
                                        class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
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
                                        class="text-sm inline-flex items-center gap-2"
                                    >
                                        Select Image
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="max-w-[200px!important]"
                                                :centerMode="true"
                                                >Recommended image size 1920px x
                                                750px</ToolTip
                                            >
                                        </span>
                                    </span>
                                    <div class="mt-4">
                                        <label for="gallery-upload">
                                            <div
                                                class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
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
                                                        >Click to upload</span
                                                    >
                                                    or drag and drop
                                                </p>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="mt-4">
                                        <div
                                            v-if="block.options.image.value"
                                            class="w-[82px] group h-[58px] mx-auto relative"
                                        >
                                            <img
                                                :src="
                                                    block.options.image.value
                                                        .path
                                                "
                                                class="rounded-md w-full h-full object-cover"
                                            />
                                            <button
                                                class="bg-white group-hover:opacity-100 opacity-0 absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                type="button"
                                                @click="removeImage(block)"
                                            >
                                                <DeleteSvg />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                                    <label class="text-sm"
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

                                        <div
                                            class="openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                            contenteditable="true"
                                            v-numeric-only
                                            @input="
                                                updateAgeRange(
                                                    (
                                                        $event.target as HTMLDivElement
                                                    ).textContent,
                                                )
                                            "
                                        >
                                            {{
                                                block.options.image.opacity
                                                    ? block.options.image
                                                          .opacity
                                                    : 0
                                            }}&nbsp; %
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6" v-if="block.value == 'video'">
                                <span class="text-sm inline-block">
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
                            <label class="text-sm inline-block">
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
                        <div class="px-6" v-if="block.type == 'description'">
                            <label class="text-sm inline-block">
                                {{ block.text }}
                            </label>
                            <fieldset class="mt-1.5">
                                <textarea
                                    class="w-full border border-base-30 text-sm placeholder:text-base-40 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                    v-model="block.value"
                                    cols="50"
                                    placeholder="Enter text here"
                                    :name="block.name"
                                    v-autoResize
                                ></textarea>
                            </fieldset>
                        </div>
                        <div class="px-6" v-if="block.type == 'select'">
                            <label class="text-sm inline-block">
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
                                    class="w-full"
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
                                    class="text-sm inline-block py-6"
                                    v-if="block.value == 'custom'"
                                >
                                    Choose Tours
                                </label>
                                <v-select
                                    v-model="block.trips_id"
                                    :options="tripsData"
                                    class="w-full"
                                    clearable
                                    multiple
                                    v-if="block.value == 'custom'"
                                    placeholder="Select tours"
                                    selectOnTab
                                >
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                            </fieldset>
                            <fieldset
                                class="mt-1.5"
                                v-if="block.hasOwnProperty('destinations_id')"
                            >
                                <v-select
                                    v-model="block.destinations_id"
                                    :options="destinationsData"
                                    class="w-full"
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
                                    class="w-full"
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
                        </div>
                        <div
                            class="px-6 flex items-center justify-between"
                            v-if="block.type == 'switch_toggle'"
                        >
                            <div class="inline-flex items-center gap-1">
                                <span class="text-sm inline-block"
                                    >{{ block.text }}
                                </span>
                                <span
                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                >
                                    <HelpToolSvg />
                                    <ToolTip
                                        class="max-w-[200px!important]"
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
                        <div class="px-6 mt-6" v-if="block.type == 'slider'">
                            <span class="text-sm inline-block">
                                {{ block.text }}
                            </span>
                            <div class="flex-1 flex gap-4 items-center mt-2.5">
                                <Slider
                                    :id="index"
                                    v-model="block.value"
                                    :tooltips="false"
                                    :name="block.name"
                                    :min="3"
                                    :max="12"
                                    :step="3"
                                ></Slider>
                                <div
                                    class="text-primary-100 openInput inline-flex justify-center items-center min-w-[40px] text-xs px-1 py-1.5 rounded shadow-1 border border-primary-100 whitespace-nowrap focus:font-medium"
                                    contenteditable="true"
                                    v-numericOnly
                                    @input="
                                        updateAgeRange(
                                            $event.target.textContent > 12
                                                ? 12
                                                : $event.target.textContent,
                                        )
                                    "
                                >
                                    {{ block.value }}
                                </div>
                            </div>
                        </div>
                        <div class="mt-6" v-if="block.type == 'repeater'">
                            <Accordion class="px-6">
                                <template #AccodionTitle>
                                    <strong class="text-sm font-semibold">{{
                                        block.text
                                    }}</strong>
                                </template>

                                <div class="mt-4 space-y-6 px-4 -mx-4">
                                    <div
                                        :class="
                                            showRepeater ==
                                            'feature_' + featureindex
                                                ? 'p-3'
                                                : 'p-2'
                                        "
                                        v-for="(
                                            feature, featureindex
                                        ) in block.features"
                                        :key="featureindex"
                                        class="border border-base-20 rounded-md transition-all ease-in-out"
                                    >
                                        <div class="relative">
                                            <div
                                                class="w-full cursor-pointer"
                                                @click="
                                                    showHideRepeater(
                                                        'feature_' +
                                                            featureindex,
                                                    )
                                                "
                                            >
                                                <label
                                                    class="text-sm font-medium cursor-pointer"
                                                    >{{block.text=='Features' ? (feature[2].value
                                                            ? feature[2].value
                                                            : "Feature") : feature[1].value
                                                            ? feature[1].value
                                                            : "Brand"}}</label
                                                >
                                            </div>
                                            <span
                                                class="absolute top-1 right-0 flex items-center gap-4"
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
                                            </span>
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
                                                    <template v-if="field.type=='image_picker'">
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
                                                                        :centerMode="true"
                                                                        >Recommended image size 187px x
                                                                        187px</ToolTip
                                                                    >
                                                                </span>
                                                            </span>
                                                            <div class="mt-4">
                                                                <label for="gallery-upload">
                                                                    <div
                                                                        class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                                                        @click.prevent="
                                                                            toggleRepeaterGallery(featureindex)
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
                                                                                >Click to upload</span
                                                                            >
                                                                            or drag and drop
                                                                        </p>
                                                                    </div>
                                                                </label>
                                                            </div>
                                                            <div class="mt-4">
                                                                <div
                                                                    v-if="field.value"
                                                                    class="w-[82px] group h-[58px] mx-auto relative"
                                                                >
                                                                    <img
                                                                        :src="
                                                                            field.value
                                                                                .path
                                                                        "
                                                                        class="rounded-md w-full h-full object-cover"
                                                                    />
                                                                    <button
                                                                        class="bg-white group-hover:opacity-100 opacity-0 absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                                        type="button"
                                                                        @click="removeImage(field)"
                                                                    >
                                                                        <DeleteSvg />
                                                                    </button>
                                                                </div>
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
                                                            <IconList
                                                                class="six-cols"
                                                                style="
                                                                    --vs-border-radius: 8px;
                                                                "
                                                                v-model="
                                                                    field.value
                                                                "
                                                            />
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
                                                                class="text-sm inline-block"
                                                            >
                                                                {{ field.text }}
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
                                                            field.type == 'text'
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
                        <div class="px-6" v-if="block.type == 'custom_css'">
                            <label class="text-sm inline-block">
                                {{ block.text }}
                            </label>
                            <fieldset class="mt-1.5">
                                <textarea
                                    class="w-full border border-base-30 text-sm placeholder:text-base-40 rounded shadow-1 py-2.5 px-4 resize-none min-h-[150px] font-mono"
                                    v-model="block.value"
                                    cols="50"
                                    placeholder="Enter css here"
                                    :name="block.name"
                                    v-autoResize
                                ></textarea>
                            </fieldset>
                        </div>
                        <div
                            class="border-base-20"
                            :class="block.classes ? block.classes : ''"
                        ></div>
                    </template>
                </template>
                <div class="flex items-center justify-between text-sm px-6">
                    <span class="font-semibold"> Hero Section </span>
                    <span class="text-base-100 pl-2 relative">
                        <span
                            :class="expandDropdown ? 'bg-[#EFF1F5]' : ''"
                            class="cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1"
                            @click="showDropdown"
                        >
                            <HorizontalDotSvg />
                        </span>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <DropdownCard
                                v-if="expandDropdown"
                                :left="true"
                                :pointedArrow="false"
                                class="min-w-[180px] right-0"
                                @outside="outsideClicked"
                            >
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="#"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <CopySvg /> </span
                                        ><span>Clone</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="change-password"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <EyeOffSvg /> </span
                                        ><span>Hide</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 mt-1">
                                    <router-link
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="change-password"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <DeleteSvg /> </span
                                        ><span>Remove</span>
                                    </router-link>
                                </div>
                            </DropdownCard>
                        </transition>
                    </span>
                </div>
                <Accordion class="px-6 mt-6">
                    <template #AccodionTitle>
                        <strong class="text-sm font-semibold"
                            >Layout Structure</strong
                        >
                    </template>
                    <div class="">
                        <div class="flex items-center mt-4">
                            <span class="flex items-center rounded-2xl">
                                <span
                                    v-for="(i, index) in 3"
                                    class="inline-flex items-center"
                                >
                                    <input
                                        :id="index"
                                        class="hidden peer"
                                        type="checkbox"
                                    />
                                    <label
                                        :for="index"
                                        class="border bg-white hover:border-primary-100 peer-checked:border-primary-100 border-base-30 w-[90px] h-[90px] cursor-pointer"
                                    >
                                        <img
                                            alt=""
                                            src="https://macro.qa/wp-content/uploads/2021/12/default-placeholder-500x500.png"
                                        />
                                    </label>
                                </span>
                            </span>
                        </div>
                    </div>
                </Accordion>
                <div class="border-b border-base-20 my-4"></div>
                <div class="px-6">
                    <span class="text-sm inline-block"> Container width </span>
                    <div
                        class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                    >
                        <span class="block flex-1">
                            <input
                                id="container-width"
                                checked
                                class="hidden peer"
                                name="containerWidth"
                                type="radio"
                                value="Container"
                            />
                            <label
                                class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                for="container-width"
                            >
                                Container
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input
                                id="container-full"
                                class="hidden peer"
                                name="containerWidth"
                                type="radio"
                                value="full"
                            />
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-4 w-full text-center"
                                for="container-full"
                            >
                                Full
                            </label>
                        </span>
                    </div>
                </div>
                <div class="px-6 mt-6 flex items-center justify-between">
                    <div class="inline-flex items-center gap-1">
                        <span class="text-sm inline-block">
                            Show Trip Search
                        </span>
                        <span
                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip class="max-w-[200px!important]"
                                >Enable clear navigation paths for users by
                                setting up and customizing breadcrumb
                                trails</ToolTip
                            >
                        </span>
                    </div>
                    <div class="">
                        <SwitchToggle />
                    </div>
                </div>
                <div class="px-6 mt-6 flex items-center justify-between">
                    <span class="text-sm inline-block"> Color Picker </span>
                    <div class="relative">
                        <span
                            :style="`background-color: ${builderStore.color}`"
                            class="w-5 h-5 rounded-full inline-block selected-color cursor-pointer border border-base-30"
                            @click="colorPicker"
                        >
                        </span>
                        <!-- <div v-if="showColorPicker" class="color-picker--wrapper right-0">
                            <ColorPicker
                                :color="builderStore.color"
                                :colors-default="defaultColors"
                                :sucker-area="[]"
                                :sucker-canvas="null"
                                :sucker-hide="showColorPicker"
                                theme="light"
                                @changeColor="builderStore.travelColorPicker"
                                @openSucker="openSucker"
                            />
                            <button @click="() => (showColorPicker = false)">
                                Close
                            </button>
                        </div> -->
                    </div>
                </div>
                <div class="px-6 mt-6">
                    <span class="text-sm inline-block"> No. of Trips </span>

                    <div class="">
                        <div class="flex-1 flex gap-4 items-center mt-2.5">
                            <Slider
                                id="title-size"
                                v-model="spacing"
                                :tooltips="false"
                            ></Slider>

                            <div
                                class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                contenteditable="true"
                                @input="
                                    updateAgeRange($event.target.textContent)
                                "
                            >
                                {{ spacing }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 mt-6">
                    <span class="text-sm inline-block"> Container height </span>
                    <div
                        class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                    >
                        <span class="block flex-1">
                            <input
                                id="min-height"
                                class="hidden peer"
                                name="containerHeight"
                                type="radio"
                                value="min-height"
                            />
                            <label
                                class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                for="min-height"
                            >
                                Min height
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input
                                id="full-screen"
                                class="hidden peer"
                                name="containerHeight"
                                type="radio"
                                value="full-screen"
                            />
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white whitespace-nowrap transition-all duration-300 ease-in-out px-2 w-full text-center"
                                for="full-screen"
                            >
                                Full screen
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input
                                id="height-auto"
                                checked
                                class="hidden peer"
                                name="containerHeight"
                                type="radio"
                                value="height-auto"
                            />
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-2 w-full text-center"
                                for="height-auto"
                            >
                                Auto
                            </label>
                        </span>
                    </div>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold"
                                >Spacing</strong
                            >
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div class="">
                                <label class="text-sm">Top spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Bottom spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Left spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Right spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Accordion>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold"
                                >Repeater</strong
                            >
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div
                                :class="showRepeater ? 'p-3' : 'p-2'"
                                class="border border-base-20 rounded-md p-2 transition-all ease-in-out"
                            >
                                <div class="flex items-center flex-nowrap">
                                    <span
                                        class="inline-block cursor-pointer text-base-60 hover:text-primary-100"
                                    >
                                        <DragSvg />
                                    </span>
                                    <div class="relative ml-[8px] w-full">
                                        <label class="text-sm font-medium"
                                            >Title</label
                                        >
                                    </div>
                                    <span
                                        class="ml-3.5 flex items-center gap-4"
                                    >
                                        <button
                                            class="inline-block text-base-70 hover:text-primary-100 cursor-pointer"
                                            type="button"
                                            @click="
                                                showRepeater = !showRepeater
                                            "
                                        >
                                            <EditSvg />
                                        </button>
                                        <button
                                            class="inline-block text-base-70 hover:text-alert-red cursor-pointer"
                                            type="button"
                                        >
                                            <DeleteSvg />
                                        </button>
                                    </span>
                                </div>
                                <form
                                    v-if="showRepeater"
                                    class="space-y-4 mt-4"
                                >
                                    <!--  -->
                                    <div class="">
                                        <label
                                            class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                            >Icon</label
                                        >
                                        <IconList
                                            class="six-cols"
                                            style="--vs-border-radius: 8px"
                                        />
                                    </div>
                                    <div class="">
                                        <label
                                            class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                            >Title</label
                                        >
                                        <Input
                                            inputType="text"
                                            placeholder="Enter your title"
                                        />
                                    </div>
                                    <div class="">
                                        <label
                                            class="inline-block text-sm font-semibold text-base-500 mb-1.5"
                                            >Description</label
                                        >
                                        <textarea
                                            class="mt-1.5 w-full border border-base-30 placeholder:text-base-40 text-sm rounded shadow-1 py-2.5 px-4"
                                        ></textarea>
                                    </div>
                                    <div class="mt-6">
                                        <Button class="px-6 py-2">Save</Button>
                                    </div>
                                </form>
                            </div>
                            <div class="">
                                <button
                                    class="flex items-center justify-between text-sm font-normal rounded-lg text-primary-100 hover:text-primary-100/80 group cursor-pointer"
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
            </div>
        </div>
        <div v-if="selectedOption === 'style'">
            <div class="pt-6">
                <template v-if="builderStore.layout_settings">
                    <template
                        v-for="(block, index) in builderStore.style_settings"
                        :key="index"
                    >
                        <div
                            class="px-6"
                            v-if="block.type == 'selection_option'"
                        >
                            <label class="text-sm inline-block">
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
                                            block.value == index ? true : false
                                        "
                                    />
                                    <label
                                        :for="index"
                                        class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                    >
                                        {{ option.text }}
                                    </label>
                                </span>
                            </fieldset>
                        </div>
                        <div class="px-6" v-if="block.type == 'slider'">
                            <label class="text-sm inline-block">
                                {{ block.text }}
                            </label>

                            <fieldset
                                v-for="(option, index) in block.options"
                                :key="index"
                                class="mt-4"
                            >
                                <legend class="text-sm inline-block">
                                    {{ option.text }}
                                </legend>
                                <div class="flex gap-4 items-center mt-2.5">
                                    <Slider
                                        :id="index"
                                        v-model="option.value"
                                        :tooltips="false"
                                        :name="block.name"
                                        class="flex-1"
                                    ></Slider>
                                    <div
                                        class="text-primary-100 openInput inline-flex items-center text-xs py-1.5 px-1.5 min-w-[40px] rounded shadow-1 border border-primary-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ option.value }} px
                                    </div>
                                </div>
                            </fieldset>
                        </div>
                        <div
                            class="px-6 flex items-center justify-between"
                            v-if="block.type == 'color_picker'"
                        >
                            <label class="text-sm inline-block">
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
                                        @click="() => (showColorPicker = false)"
                                    >
                                        Close
                                    </button>
                                </div>
                            </fieldset>
                        </div>
                        <div
                            class="border-base-20"
                            :class="block.classes ? block.classes : ''"
                        ></div>
                    </template>
                </template>
                <div class="flex items-center justify-between text-sm px-6">
                    <span class="font-semibold"> Hero Section </span>
                    <span class="text-base-100 pl-2 relative">
                        <span
                            :class="expandDropdown ? 'bg-[#EFF1F5]' : ''"
                            class="cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1"
                            @click="showDropdown"
                        >
                            <HorizontalDotSvg />
                        </span>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <DropdownCard
                                v-if="expandDropdown"
                                :left="true"
                                :pointedArrow="false"
                                class="min-w-[180px] right-0"
                                @outside="outsideClicked"
                            >
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="#"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <CopySvg /> </span
                                        ><span>Clone</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="change-password"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <EyeOffSvg /> </span
                                        ><span>Hide</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 mt-1">
                                    <router-link
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                        to="change-password"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <DeleteSvg /> </span
                                        ><span>Remove</span>
                                    </router-link>
                                </div>
                            </DropdownCard>
                        </transition>
                    </span>
                </div>
                <div class="mt-6">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold"
                                >Background type
                            </strong>
                        </template>
                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div
                                class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                            >
                                <span class="block flex-1">
                                    <input
                                        id="min-height"
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="min-height"
                                    />
                                    <label
                                        class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                        for="min-height"
                                    >
                                        Image
                                    </label>
                                </span>
                                <span class="block flex-1">
                                    <input
                                        id="full-screen"
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="full-screen"
                                    />
                                    <label
                                        class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white whitespace-nowrap transition-all duration-300 ease-in-out px-2 w-full text-center"
                                        for="full-screen"
                                    >
                                        Color
                                    </label>
                                </span>
                                <span class="block flex-1">
                                    <input
                                        id="height-auto"
                                        checked
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="height-auto"
                                    />
                                    <label
                                        class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-2 w-full text-center"
                                        for="height-auto"
                                    >
                                        Video
                                    </label>
                                </span>
                            </div>
                            <div class="mt-6">
                                <span class="text-sm inline-block">
                                    Select Image
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="max-w-[200px!important]"
                                            :centerMode="true"
                                            >tooltip</ToolTip
                                        >
                                    </span>
                                </span>
                                <div class="mt-4">
                                    <label for="gallery-upload">
                                        <div
                                            class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                            @click="openCustomizerGallery"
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
                                                    >Click to upload</span
                                                >
                                                or drag and drop
                                            </p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Overlay opacity</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                (
                                                    $event.target as HTMLDivElement
                                                ).textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; %
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Accordion>
                </div>
                <div class="border-b border-base-20 mt-4 mb-6"></div>
                <div class="">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold">
                                Heading Properties</strong
                            >
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div class="mt-6">
                                <label class="text-sm inline-block">
                                    Heading
                                </label>
                                <div class="mt-4">
                                    <textarea
                                        v-autoResize
                                        class="w-full border border-base-30 placeholder:text-base-40 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                        placeholder="Heading here"
                                    ></textarea>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Heading type</label>
                                <div
                                    class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                >
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h1"
                                            checked
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h1"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h1"
                                        >
                                            H1
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h2"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h2"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h2"
                                        >
                                            H2
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h3"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h3"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h3"
                                        >
                                            H3
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h4"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h4"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h4"
                                        >
                                            H4
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h5"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h5"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h5"
                                        >
                                            H5
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h6"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h6"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h6"
                                        >
                                            H6
                                        </label>
                                    </span>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Heading alignment</label>
                                <div
                                    class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                >
                                    <span class="block flex-1">
                                        <input
                                            id="heading-alignment-left"
                                            checked
                                            class="hidden peer"
                                            name="headingAlignment"
                                            type="radio"
                                            value="heading-alignment-left"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="heading-alignment-left"
                                        >
                                            Left
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="heading-alignment-center"
                                            class="hidden peer"
                                            name="headingAlignment"
                                            type="radio"
                                            value="heading-alignment-center"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="heading-alignment-center"
                                        >
                                            Center
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="heading-alignment-right"
                                            class="hidden peer"
                                            name="headingAlignment"
                                            type="radio"
                                            value="heading-alignment-right"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="heading-alignment-right"
                                        >
                                            Right
                                        </label>
                                    </span>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Insert link</label>
                                <div class="mt-4">
                                    <Input
                                        placeholder="Paste your link here..."
                                        type="url"
                                    />
                                    <span
                                        class="text-sm block text-base-80 mt-1.5"
                                        >http:// is required for external
                                        links</span
                                    >
                                </div>
                            </div>
                            <div class="mt-4">
                                <CheckBox label="Open this link in a new tab" />
                            </div>
                        </div>
                    </Accordion>
                </div>
                <div class="border-b border-base-20 mt-4 mb-6"></div>
                <div class="">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold">
                                Typography</strong
                            >
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <!-- font family  -->
                            <div class="mt-6 flex items-center justify-between">
                                <label class="text-sm">Family</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5 max-w-[178px]"
                                >
                                    <v-select
                                        :options="googleFonts"
                                        class="w-full"
                                        label="text"
                                        placeholder="Font Family"
                                    ></v-select>
                                </div>
                            </div>

                            <!-- font size -->
                            <div class="">
                                <label class="text-sm">Size</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <!-- line height -->
                            <div class="">
                                <label class="text-sm">Line Height</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <!-- Letter Spacing -->
                            <div class="">
                                <label class="text-sm">Letter Spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>

                            <!-- Font Weight  -->
                            <div class="mt-6 flex items-center justify-between">
                                <label class="text-sm">Font Weight</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5 max-w-[150px]"
                                >
                                    <v-select
                                        :options="fontWeights"
                                        class="w-full"
                                        label="text"
                                        placeholder="Font Weight"
                                    ></v-select>
                                </div>
                            </div>
                            <!-- Font Style-->
                            <div class="mt-6 flex items-center justify-between">
                                <label class="text-sm">Style</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5 max-w-[150px]"
                                >
                                    <v-select
                                        :options="fontStyles"
                                        class="w-full"
                                        label="text"
                                        placeholder="Font Style"
                                    ></v-select>
                                </div>
                            </div>
                            <!-- Text Decoration-->
                            <div class="flex items-center justify-between">
                                <label class="text-sm">Decoration</label>
                                <div
                                    class="p-1 rounded-lg flex items-center bg-base-10 space-x-1 w-full max-w-[178px]"
                                >
                                    <span class="block flex-1">
                                        <input
                                            id="decoration-none"
                                            checked
                                            class="hidden peer"
                                            name="textDecoration"
                                            type="radio"
                                            value="decoration-none"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="decoration-none"
                                        >
                                            Aa
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="decoration-underline"
                                            class="hidden peer"
                                            name="textDecoration"
                                            type="radio"
                                            value="decoration-underline"
                                        />
                                        <label
                                            class="gap-2 py-2 underline inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="decoration-underline "
                                        >
                                            Aa
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="decoration-lineThrough"
                                            class="hidden peer"
                                            name="textDecoration"
                                            type="radio"
                                            value="decoration-decoration-lineThrough"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2 line-through"
                                            for="decoration-decoration-lineThrough "
                                        >
                                            Aa
                                        </label>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </Accordion>
                </div>
                <div class="border-b border-base-20 mt-4 mb-6"></div>
                <div class="">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold">
                                Background Overlay</strong
                            >
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div
                                class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                            >
                                <span class="block flex-1">
                                    <input
                                        id="min-height"
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="min-height"
                                    />
                                    <label
                                        class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                        for="min-height"
                                    >
                                        Image
                                    </label>
                                </span>
                                <span class="block flex-1">
                                    <input
                                        id="full-screen"
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="full-screen"
                                    />
                                    <label
                                        class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white whitespace-nowrap transition-all duration-300 ease-in-out px-2 w-full text-center"
                                        for="full-screen"
                                    >
                                        Color
                                    </label>
                                </span>
                            </div>
                            <div class="mt-6">
                                <span class="text-sm inline-block">
                                    Select Image
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="max-w-[200px!important]"
                                            :centerMode="true"
                                            >tooltip</ToolTip
                                        >
                                    </span>
                                </span>
                                <div class="mt-4">
                                    <label for="gallery-upload">
                                        <div
                                            class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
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
                                                    >Click to upload</span
                                                >
                                                or drag and drop
                                            </p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Overlay opacity</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        class="openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                (
                                                    $event.target as HTMLDivElement
                                                ).textContent,
                                            )
                                        "
                                    >
                                        {{ spacing }}&nbsp; %
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Accordion>
                </div>
            </div>
        </div>
    </div>
    <div v-else class="">
        <h2 class="text-xl px-6 py-4">{{ builderStore.selectedPageName }}</h2>
        <div class="border-b border-base-20"></div>
        <div class="pt-6">
            <EditorHeaderAside />
        </div>
        <div class="border-b border-base-30"></div>
        <div class="pt-6">
            <EditorContentAside />
        </div>
        <div class="border-b border-base-30"></div>
        <div class="pt-6">
            <EditorFooterAside />
        </div>
    </div>
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <Modal
            v-if="imageModal"
            title="Featured Image"
            :max-width="'max-w-screen relative bg-white rounded-2xl'"
            :max-height="'!static pb-24'"
            :fullHeight="true"
            @closeModal="closeModal"
        >
            <div class="flex mt-6">
                <span class="">
                    <input
                        id="galleryLibrary"
                        v-model="galleryDirective.selectedOption"
                        class="hidden peer"
                        name=""
                        type="radio"
                        value="library"
                        @change="handleGalleryTabChange"
                    />
                    <label
                        class="block pb-3.5 cursor-pointer text-sm font-semibold border-b-2 text-base-50 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-1"
                        for="galleryLibrary"
                    >
                        Media Library
                    </label>
                </span>
                <span class="">
                    <input
                        id="galleryUpload"
                        v-model="galleryDirective.selectedOption"
                        class="hidden peer"
                        name=""
                        type="radio"
                        value="upload"
                        @change="handleGalleryTabChange"
                    />
                    <label
                        class="block pb-3.5 cursor-pointer text-sm font-semibold text-base-50 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-6"
                        for="galleryUpload"
                    >
                        Upload Files
                    </label>
                </span>
            </div>
            <div class="border-b border-base-30 mb-6"></div>
            <div class="" v-if="galleryDirective.selectedOption === 'library'">
                <template v-if="images.length > 0">
                    <div class="flex gap-6">
                        <div class="flex-1">
                            <ul class="flex flex-wrap gap-4">
                                <li
                                    v-for="(image, key) in images"
                                    :key="key"
                                    class="h-full w-full cursor-pointer rounded-xl"
                                    :class="
                                        galleryDirective.attachmentDetail &&
                                        imageModal
                                            ? 'flex-[1_0_calc(100%_/_8)] max-w-[calc(100%_/_7)]'
                                            : 'flex-[1_0_calc(100%_/_10)] max-w-[calc(100%_/_10)]'
                                    "
                                >
                                    <div
                                        class="relative rounded-lg"
                                        @click="toggleAttachmentDetail(image)"
                                    >
                                        <div
                                            class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                        >
                                            <input
                                                name="mapImage"
                                                type="radio"
                                                :id="image.id"
                                                :value="image"
                                                v-model="clickedImage"
                                                class="hidden peer"
                                            />
                                            <label
                                                :for="image.id"
                                                class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                                :class="
                                                    clickedImage == image.id
                                                        ? 'border-primary-100 border-[5px] '
                                                        : ''
                                                "
                                            ></label>
                                        </div>
                                        <div
                                            class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                        >
                                            <div
                                                class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                >
                                                    <img
                                                        :src="image.path"
                                                        :alt="index + 'image'"
                                                        class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <div
                                class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6"
                                v-if="
                                    galleryDirective.attachmentDetail &&
                                    imageModal
                                "
                            >
                                <div class="flex items-center justify-between">
                                    <h4 class="text-lg text-base-90">
                                        Details
                                    </h4>
                                    <button
                                        class="text-alert-red hover:opacity-70"
                                        @click="
                                            galleryDirective.attachmentDetail = false
                                        "
                                    >
                                        <CrossSvg />
                                    </button>
                                </div>
                                <div class="my-4 border-base-30 border-b"></div>
                                <div class="space-y-3">
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >File name:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{ galleryFormData.title }}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >File size:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{ galleryFormData.size }}
                                        </strong>
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >Uploaded on:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{
                                                galleryFormData.created_at
                                            }}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >Dimensions:</label
                                        >
                                        <strong
                                            class="flex-1 text-right"
                                            v-if="
                                                galleryFormData.width &&
                                                galleryFormData.height
                                            "
                                        >
                                            {{ galleryFormData.width }}x
                                            {{ galleryFormData.height }}
                                        </strong>
                                    </div>
                                </div>
                                <div class="my-6 border-base-30 border-b"></div>
                                <form @submit.prevent="updateImageInfo">
                                    <div class="">
                                        <div class="space-y-4">
                                            <div class="">
                                                <label
                                                    for="title"
                                                    class="text-sm font-medium text-base-100"
                                                    >File Name</label
                                                >
                                                <Input
                                                    type="text"
                                                    placeholder="Enter Image Alt Text"
                                                    class="w-full mt-1.5"
                                                    v-model="
                                                        galleryFormData.title
                                                    "
                                                />
                                            </div>
                                            <div class="">
                                                <label
                                                    for="title"
                                                    class="text-sm font-medium text-base-100"
                                                    >Alternative Text</label
                                                >
                                                <Input
                                                    type="text"
                                                    placeholder="Enter Image Alt Text"
                                                    class="w-full mt-1.5"
                                                    v-model="
                                                        galleryFormData.alt_text
                                                    "
                                                />
                                            </div>
                                            <div class="">
                                                <label
                                                    for="title"
                                                    class="text-sm font-medium text-base-100"
                                                    >Caption</label
                                                >

                                                <textarea
                                                    class="mt-1.5 w-full border placeholder:text-base-40 border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                                    v-model="
                                                        galleryFormData.caption
                                                    "
                                                    cols="50"
                                                    placeholder="Enter Image Caption"
                                                    v-autoResize
                                                ></textarea>
                                            </div>
                                            <div class="text-right">
                                                <Button
                                                    classes="py-[7px] px-6 inline-flex"
                                                    type="submit"
                                                    >Update</Button
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </transition>
                    </div>
                </template>
            </div>
            <div class="" v-if="galleryDirective.selectedOption === 'upload'">
                <form>
                    <div class="">
                        <div class="">
                            <div class="mt-4">
                                <input
                                    id="gallery-upload"
                                    ref="fileInput"
                                    accept="image/*"
                                    multiple
                                    name="gallery-upload"
                                    style="display: none"
                                    type="file"
                                    @change="previewImagesGallery"
                                />

                                <label
                                    for="gallery-upload"
                                    @drop.prevent="dropImagesGallery($event)"
                                >
                                    <div
                                        class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                    >
                                        <span
                                            class="inline-block text-center text-primary-100"
                                        >
                                            <UploadSvg />
                                        </span>
                                        <p class="text-sm mt-3">
                                            <span
                                                class="font-semibold text-primary-100"
                                                >Click to upload</span
                                            >
                                            or drag and drop
                                        </p>
                                        <p class="text-xs mt-1">
                                            PNG, JPG, Max upload size 2MB.
                                        </p>
                                    </div>
                                </label>
                            </div>
                            <template v-if="imageUrls.length > 0">
                                <ul class="flex flex-wrap gap-4 mt-4">
                                    <li
                                        v-for="(url, index) in imageUrls"
                                        :key="url"
                                        class="flex-[0_0_165px] h-full w-full cursor-pointer rounded-xl"
                                    >
                                        <div class="relative rounded-lg">
                                            <div
                                                class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                                >
                                                    <div
                                                        class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                    >
                                                        <img
                                                            :src="url"
                                                            alt="Preview"
                                                            class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </template>
                        </div>
                    </div>
                </form>
            </div>
            <div
                class="fixed w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16"
                v-if="galleryDirective.selectedOption === 'library'"
            >
                <Button
                    classes="py-[7px] px-6 inline-flex"
                    @click="selectThisImage(galleryFormData)"
                    >Insert
                </Button>
            </div>
        </Modal>
    </transition>
</template>
