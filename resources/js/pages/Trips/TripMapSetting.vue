<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useTripStore } from "@/store/useTripStore";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import { createToaster } from "@/toast";
import axios, { AxiosError, AxiosResponse } from "axios";
import { storeToRefs } from "pinia";
import { onMounted, ref } from "vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import Modal from "@/components/Modal.vue";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";
import TheSectionHeader from "@/pages/Trips/components/TheSectionHeader.vue";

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
} = useGalleryFunctions();

const toast = createToaster();
const ErrorModal = ref(false);
const tripStore = useTripStore();
const { map } = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;

interface validationErrorInterface {
    title: Array<string>;
    iframe: Array<string>;
    image: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    title: [],
    iframe: [],
    image: [],
});

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

onMounted(() => {
    fetchTripMap();
    getGalleryImages();
});

const createMapSetting = (): void => {
    //if (['', null, undefined].includes(tripSlug)) return toast.error('Please save trip first before saving map');

    const form = new FormData();
    form.append("_method", "PUT");
    form.append("title", map.value.title);
    form.append("iframe", map.value.iframe ?? "");
    form.append("map_type", map.value.map_type);
    form.append("gallery_id", map.value.selectedImage?.id ?? "");

    if (
        map.value.originalImageId &&
        map.value.originalImageId != map.value.selectedImage?.id
    ) {
        form.append("previous_image_id", map.value.originalImageId ?? "");
    }

    axios({
        method: "POST",
        url: `/api/v1/trip/${tripSlug}/update-trip-map`,
        data: form,
        headers: { "Content-Type": "multipart/form-data" },
    })
        .then((response: AxiosResponse) => {
            toast.success("Saved successfully");
            emits("saved", "TripFaqSetting");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationError.value = error.response.data.errors;
        });
};

const fetchTripMap = (): void => {
    axios
        .get(`/api/v1/trip/${tripSlug}/get-trip-map`)
        .then((response: AxiosResponse) => {
            const res = response.data.data.map;
            if (res !== null) {
                map.value = response.data.data.map;

                if (response.data.data.map.image_id) {
                    const imageId = response.data.data.map.image_id;

                    map.value.selectedImage = {
                        id: imageId,
                        path: response.data.data.map.image,
                    };
                    map.value.originalImageId = imageId;
                }
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
        });
};

/**
 * Image handling
 */

const originalImageId = ref(null);

const removeUploadedImageMap = (index) => {
    removeUploadedImage(index);
    validationError.value.image = [];
};

const removeSelectedImage = () => {
    map.value.selectedImage = null;
};

const uploadInGalleryMap = (): void => {
    uploadInGallery()
        .then((response) => {
            getGalleryImages();
            validationError.value.image = [];
            toast.success("Image uploaded successfully");
        })
        .catch((error) => {
            validationError.value.image = error.response.data.errors;
            ErrorModal.value = true;
            toast.error("Unable to upload images");
        });
};

const removeImageFromGallery = (id) => {
    if (map.value.originalImageId && map.value.originalImageId == id) {
        axios
            .post(`/api/v1/trip/${tripSlug}/delete-map-image`, {
                image_id: id,
                map_id: map.value.id,
            })
            .then((response: AxiosResponse) => {
                removeSelectedImage();
                toast.success("Image deleted successfully");
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error("Unable to delete image");
            });
    }
    removeSelectedImage();
    validationError.value.image = [];
};

/**
 * Modal functions
 */

function toggleImageModalMap() {
    imageUrls.value = [];
    validationError.value.image = [];
    toggleImageModal();
}

function selectThisImage(image) {
    map.value.selectedImage = image;
}

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}
</script>
<template>
    <div class="">
        <form @submit.prevent="createMapSetting">
            <div class="">
                <div class=" ">
                    <the-section-header>Map</the-section-header>
                    <div class="border-b border-base-20 my-4"></div>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                Section Title</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="text"
                                class="w-full"
                                placeholder="Title goes here..."
                                v-model="map.title"
                            />
                            <p class="text-base-50 text-xs mt-1">
                                Enter the section title for the the Map section.
                                The section title will be displayed in the Map
                                Tab.
                            </p>
                            <ValidationError :errors="validationError.title" />
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                        :class="map.map_type == 'image' ? 'opacity-40 ' : ''"
                    >
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <RadioToggle
                                name="map_type"
                                v-model="map.map_type"
                                value="iframe"
                                class="gap-3 font-semibold text-sm"
                                label="Map Iframe"
                            ></RadioToggle>
                        </div>
                        <div class="flex-1">
                            <textarea
                                v-model="map.iframe"
                                :class="
                                    map.map_type == 'image'
                                        ? ' pointer-events-none'
                                        : ''
                                "
                                class="w-full min-h-[100px] border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                                placeholder="Map Iframe goes here..."
                            />
                        </div>
                    </div>
                    <ValidationError :errors="validationError.iframe" />
                    <!-- v-else -->
                    <div
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                        :class="map.map_type == 'iframe' ? 'opacity-40 ' : ''"
                    >
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <RadioToggle
                                class="gap-3"
                                name="map_type"
                                v-model="map.map_type"
                                value="image"
                                label="Map Image"
                            >
                            </RadioToggle>
                        </div>

                        <div class="flex-1">
                            <!-- <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                  <label for="email_address" class="text-sm font-semibold text-base-100"> Map Image</label>
                  <span class="inline-block text-base-50">
              <HelpToolSvg/>
          </span>
              </div> -->

                            <div class="flex-1">
                                <!-- field  -->
                                <div class="">
                                    <div
                                        class="mt-1"
                                        :class="
                                            map.map_type == 'iframe'
                                                ? ' pointer-events-none'
                                                : ''
                                        "
                                    >
                                        <div
                                            class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                            @click="toggleImageModalMap"
                                        >
                                            <span
                                                class="inline-block text-center text-primary-100"
                                            >
                                                <UploadSvg />
                                            </span>
                                            <p class="text-sm">
                                                <span
                                                    class="font-semibold text-primary-100"
                                                    >Open Image Gallery</span
                                                >
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div
                                    v-if="map.selectedImage"
                                    class="w-[82px] h-[58px] group mx-auto relative"
                                >
                                    <img
                                        class="rounded-md w-full h-full object-cover"
                                        :src="map.selectedImage.path"
                                    />
                                    <button
                                        type="button"
                                        @click="
                                            removeImageFromGallery(
                                                map.selectedImage.id,
                                            )
                                        "
                                        class="bg-white absolute group-hover:opacity-100 opacity-0 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                    >
                                        <DeleteSvg />
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-b border-base-20 mt-6"></div>
                <Button classes="py-[7px] px-6 px-6 mt-8" type="submit">
                    Save & Continue
                </Button>
            </div>
        </form>
        <transition enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95">
        <Modal
            v-if="imageModal"
            title="Add image(s) to gallery"
            @closeModal="closeModal"
        >
            <form @submit.prevent="uploadInGalleryMap">
                <div class="">
                    <div class="">
                        <div class="mt-4">
                            <input
                                type="file"
                                name="gallery-upload"
                                ref="fileInput"
                                id="gallery-upload"
                                accept="image/*"
                                style="display: none"
                                multiple
                                @change="previewImages"
                            />

                            <label
                                for="gallery-upload"
                                @dragover.prevent="() => {}"
                                @dragleave.prevent="() => {}"
                                @drop.prevent="imageDrop($event)"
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
                                    class="flex-[0_0_165px] h-full w-full p-2 cursor-pointer rounded-xl border border-base-30"
                                >
                                    <div class="relative bg-base-20 rounded-lg">
                                        <button
                                            type="button"
                                            @click="
                                                removeUploadedImageMap(index)
                                            "
                                            class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                        >
                                            <DeleteSvg />
                                        </button>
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

                <Button
                    type="submit"
                    classes="py-[7px] px-6 mt-6"
                    v-if="imageUrls.length > 0"
                >
                    Upload Image
                </Button>
                <div
                    class="border-t border-base-30 my-10"
                    v-if="imageUrls.length > 0"
                ></div>
            </form>

            <template v-if="images.length > 0">
                <ul class="flex flex-wrap gap-4 mt-8">
                    <li
                        v-for="(image, index) in images"
                        :key="image"
                        class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30"
                    >
                        <div
                            class="relative bg-base-20 rounded-lg cursor-pointer"
                            @click="selectThisImage(image)"
                        >
                            <div
                                class="absolute -top-[18px] -right-[18px] z-10"
                            >
                                <span class="flex items-center">
                                    <span class="inline-flex items-center">
                                        <!-- <input type="checkbox" :id="image.id" class="hidden simple-checkbox1"  :value="image"
                                            :checked="Array.isArray(itinerariesList[selectedItineraryIndex].selectedImages) && itinerariesList[selectedItineraryIndex].selectedImages.map(img => img.id).includes(image.id)"
                                            @change="updateSelectedImages(image, selectedItineraryIndex)" /> -->
                                        <input
                                            type="radio"
                                            :id="image.id"
                                            :value="image"
                                            v-model="map.selectedImage"
                                            class="openInput hidden simple-checkbox1"
                                        />

                                        <label
                                            :for="image.id"
                                            class="rounded-md border bg-white shadow-13 border-base-30 w-6 h-6 cursor-pointer"
                                        ></label>
                                    </span>
                                </span>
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
                                            :alt="key"
                                            class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
                <!-- <ul class="flex flex-wrap gap-4 mt-4 ">
            <li v-for="(image, key) in images" :key="key" class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30">
                <div class="absolute top-0 left-0 p-4">
                    <input type="radio" :id="image.id" :value="image" v-model="map.selectedImage" class="openInput"/>
                </div>
                <label :for="image.id">
                    <img :src="image.path" :alt="key" class=" w-full rounded-lg h-full object-cover"/>
                </label>
            </li>
        </ul> -->
            </template>
        </Modal>
        </transition>
        <template v-for="(errors, index, position) in validationError.image">
            <transition enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95">
            <Modal
                v-if="ErrorModal"
                title=""
                @closeModal="closeModal2"
                :maxHeight="'max-h-auto'"
                :max-width="'max-w-[444px]'"
            >
                <div class="text-center">
                    <span
                        class="inline-block p-2.5 rounded-full text-red-500 bg-red-200 pulse-alert shadow-[0_0_8px_8px_#fee2e2]"
                    >
                        <DeleteAlertSvg />
                    </span>
                    <ul class="mt-6 space-y-3 inline-block">
                        <li class="" v-for="error in errors" :key="error">
                            <span class="border-b font-medium border-alert-red">
                                -{{ error }}</span
                            >
                        </li>
                    </ul>
                </div>
            </Modal>
            </transition>
        </template>
    </div>
</template>
<style scoped>
.pulse-primary {
    -webkit-animation: pulse-shadow-primary 1.5s infinite;
}

@keyframes pulse-shadow-primary {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }

    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #f3fafa;
    }

    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #e9f5f5;
    }
}

.pulse-alert {
    -webkit-animation: pulse-shadow-alert 1.5s infinite;
}

@keyframes pulse-shadow-alert {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }

    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #fef2f2;
    }

    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #fee2e2;
    }
}
</style>
