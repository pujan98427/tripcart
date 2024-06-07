<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useTripStore } from "@/store/useTripStore";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { onMounted,onUnmounted, ref, reactive } from "vue";
import Modal from "@/components/Modal.vue";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";
import CrossSvg from "@/svgs/CrossSvg.vue";
import {useRouter} from "vue-router";
import { checkTripExists, deleteTripMap, getTripMap, updateTripMap } from "@/services/trip";
import { updateImageInfo } from "@/services/gallery";
import { useEventBus } from '@/eventBus';
import { apiResourceStatus } from "@/store/apiResourceStatus";
const apiResource = apiResourceStatus();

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
    upload_in_progress
} = useGalleryFunctions();

const toast = createToaster();
const router = useRouter();
const ErrorModal = ref(false);
const imageId = ref(null);
const clickedImage = ref(null);
const tripStore = useTripStore();
const { generalTrip, map } = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;
const { onEvent } = useEventBus();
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
    onEvent('tripChangeEventHandler', (data) => {
        if(data.component== 'TripMapSetting'){
            createMapSetting({...data,is_toster:true});
        }
      });
});

onUnmounted(() => {
    createMapSetting({is_toster:false});
});
const checkIfTripExists = async (slug = "") => {
    try{
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    }catch (error) {
        console.log(error);
    }
};
const createMapSetting = async (payload:any): void => {
    try{
        if(apiResource.hitStatus('tour-map-update')){        
            return;
        }
        apiResource.keepHit('tour-map-update',{timeout:0,state:true})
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
        let showToast = true;
        let is_updated = false;
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            form.append("is_published", objectKeys.includes('is_published')?payload.is_published:generalTrip.value.is_published);
            is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
        }
        const response = await updateTripMap(tripSlug, form, {headers: { "Content-Type": "multipart/form-data" }});
        if(is_updated){
            emits("saved", "TripFaqSetting");
        }else{
            checkIfTripExists(generalTrip.value.slug);
        }
        if(showToast){            
            toast.success("Saved successfully");
        }
        apiResource.keepHit('tour-map-update',{timeout:500,state:false})
    }catch (error) {
        validationError.value = error.response.data.errors;
        apiResource.keepHit('tour-map-update',{timeout:0,state:false})
    }
};

const fetchTripMap = async (): void => {
    try{
        const response = await getTripMap(tripSlug);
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
    }catch (error) {
        console.log(error);
    }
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
            galleryDirective.selectedOption = 'library';
        })
        .catch((error) => {
            validationError.value.image = error.response.data.errors;
            ErrorModal.value = true;
            toast.error("Unable to upload images");
        });
};

const removeImageFromGallery = async (id) => {
    if (map.value.originalImageId && map.value.originalImageId == id) {
        try{
            const response = await deleteTripMap(tripSlug, {
                image_id: id,
                map_id: map.value.id,
            });
            removeSelectedImage();
            toast.success("Image deleted successfully");
        }catch (error) {
            toast.error("Unable to delete image");
        }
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

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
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
const updateImageInformation = async (): void => {
    try{
        const response = await updateImageInfo(imageId.value, galleryFormData.value);
        getGalleryImages();
        toggleImageModal();
        toast.success("Image Info updated successfully");
    }catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};

function handleTabChange(event) {
    galleryDirective.selectedOption = event.target.value;
}

const previewImagesGallery = ()=>{
    previewImages();
    uploadInGalleryMap();
}

const dropImagesGallery = ($event)=>{
    imageDrop($event);
    uploadInGalleryMap();
}
</script>
<template>
    <div class="">
        <form @submit.prevent="createMapSetting">
            <div class="">
               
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
                                placeholder="Map"
                                v-model="map.title"
                            />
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
                                label="Map iframe"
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
                                class="w-full min-h-[100px] border border-base-30 text-sm rounded-lg shadow-1 py-2.5 px-4"
                                placeholder="Map iframe goes here..."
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
                                            v-if="!map.selectedImage"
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
                                    class="w-full h-[200px] group mx-auto relative"
                                >
                                    <div class="">
                                        <div class="mt-2">
                                            <div
                                                v-if="map.selectedImage"
                                                class="group mx-auto relative h-[198px] rounded-md overflow-hidden"
                                            >
                                                <img
                                                    :src="map.selectedImage.path"
                                                    class="rounded-lg w-full h-full object-cover"
                                                />
                                            </div>
                                            <div
                                                class="mt-4 flex items-center justify-center gap-4"
                                                v-if="map.selectedImage"
                                            >
                                                <Button
                                                    class="py-[7px] px-6"
                                                    @click="toggleImageModalMap"
                                                >
                                                    Replace
                                                </Button>

                                                <button
                                                    class="group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded border text-alert-red border-base-30 font-medium transition-all hover:bg-alert-red hover:text-white hover:border-alert-red py-[7px] px-6"
                                                    type="button"
                                                    @click="
                                                        removeImageFromGallery(
                                                            map.selectedImage.id,
                                                        )
                                                    "
                                                >
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-b border-base-20 mt-6"></div>
                <!-- <Button classes=" mt-8" type="submit">
                    Save & Continue
                </Button> -->
            </div>
        </form>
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
                            @change="handleTabChange"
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
                            @change="handleTabChange"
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
                <div
                    class=""
                    v-if="galleryDirective.selectedOption === 'library'"
                >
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
                                            @click="
                                                toggleAttachmentDetail(image)
                                            "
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
                                                            :alt="
                                                                index + 'image'
                                                            "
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
                                    <div
                                        class="flex items-center justify-between"
                                    >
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
                                <form @submit.prevent="updateImageInformation">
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
                                                    class="mt-1.5 w-full border border-base-30 rounded-lg shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                                    v-model="
                                                        galleryFormData.caption
                                                    "
                                                    cols="50"
                                                    placeholder="Enter Image Caption"
                                                    v-autoResize
                                                ></textarea>
                                                <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.caption
                                                            "
                                                        /> -->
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
                <div
                    class=""
                    v-if="galleryDirective.selectedOption === 'upload'"
                >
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

                                    <label for="gallery-upload"  @dragover.prevent="() => {}"
                                    @dragleave.prevent="() => {}"
                                    @drop.prevent="dropImagesGallery($event)">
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
                                                <button
                                                    class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                                    type="button"
                                                    @click="
                                                        removeUploadedImageMap(
                                                            index,
                                                        )
                                                    "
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
                <!-- <div
                    class="fixed w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16"
                    v-if="
                        galleryDirective.selectedOption === 'upload' &&
                        imageUrls.length > 0
                    "
                >
                    <Button
                        classes="py-[7px] px-6 "
                        type="submit"
                        @click="uploadInGalleryMap"
                    >
                        Insert
                    </Button>
                </div> -->
            </Modal>
        </transition>
        <template v-for="(errors, index, position) in validationError.image">
            <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
            >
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
                                <span
                                    class="border-b font-medium border-alert-red"
                                >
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
