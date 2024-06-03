<script setup lang="ts">
import { onMounted, reactive, ref } from "vue";
import TableLoader from "@/components/TableLoader.vue";
import Modal from "@/components/Modal.vue";
import Input from "@/components/Input.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { Quill, QuillEditor } from "@vueup/vue-quill";
import "@vueup/vue-quill/dist/vue-quill.snow.css";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";
import { createToaster } from '@/toast';
import Button from "@/components/Button.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import ValidationError from "@/components/ValidationError.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { getGlobalEmail, removeGlobalEmailImage, saveGlobalEmail } from "@/services/trip";

const toast = createToaster();
interface EmailGlobal {
    image: string;
    footer_note: string;
    previous_image_id: number | string;
    gallery_id: number | string;
}
interface SequenceGlobalError {
    image?: Array<string>;
    footer_note?: Array<string>;
}
const isLoading = ref(false);
const emailGlobal = ref<EmailGlobal>({
    image: "",
    footer_note: "<p>This is an automated email. You are receiving this email because you booked a tour on our website.</p><p>© 2024 TripCart. All rights reserved.</p>",
    previous_image_id: "",
});
const { imageModal, images, toggleImageModal, closeModal, getGalleryImages } =
    useImageModal();
const {
    selectedImage,
    fileInput,
    imageUrls,
    filesArray,
    previewImages,
    removeUploadedImage,
    removeSelectedImage,
    uploadInGallery,
    imageDrop,
} = useGalleryFunctions();
const sequenceGlobalErrors = ref<Array<SequenceGlobalError>>([]);
const clickedImage = ref(null);
const originalImageId = ref(null);
onMounted(async () => {
    getGalleryImages();
    try{
        const response = await getGlobalEmail();
        emailGlobal.value = response.data.data;
        if (response.data.data.image) {
            const imageId = response.data.data.image_id;
            selectedImage.value = {
                id: imageId,
                path: response.data.data.image,
            };
            originalImageId.value = imageId;
        }
    }catch (error) {
        toast.error(error.response.data.message);
    }finally {
        isLoading.value = false;
    }
});
const editorOptions = {
    theme:'snow',
    modules: {
        toolbar: [
            ["bold", "italic", "underline"],
            ["link"],
        ],
    },
};

const storeSequenceGlobal = async ()=>{
    try{
        if (originalImageId.value && originalImageId.value != selectedImage.value?.id) {
            emailGlobal.value.previous_image_id = originalImageId.value ?? "";
        }
        emailGlobal.value.gallery_id = selectedImage.value?.id ?? "";

        const response = await saveGlobalEmail(emailGlobal.value);
        originalImageId.value = response.data.data.image_id;
        toast.success(response.data.message);
    }catch (error) {
        sequenceGlobalErrors.value = error.response.data.errors;
        toast.error(error.response.data.message);
    }
};

const removeUploadedImageEmail = (index): void => {
    removeSelectedImage();
    removeUploadedImage(index);
};

const removeImageFromGallery = async (id): void => {
    if (originalImageId.value && originalImageId.value == id) {
        try{
            const response = await removeGlobalEmailImage({
                image_id: id,
            });
            removeSelectedImage();
            originalImageId.value = null;
            toast.success("Image deleted successfully");
        }catch (error) {
            toast.error("Unable to delete image");
        }
    }
    removeSelectedImage();
};

const removeSelectedImageEmail = (id): void => {
    removeImageFromGallery(id);
};

const uploadInGalleryEmail = (): void => {
        uploadInGallery()
        .then((response) => {
            getGalleryImages();
            galleryDirective.selectedOption = 'library';
            toast.success("Image uploaded successfully");
        })
        .catch((error) => {
            toast.error("Unable to upload images");
        });
};

/**
 * Modal functions
 */

const toggleImageModalEmail = (): void => {
    clickedImage.value = null;
    imageUrls.value = [];
    toggleImageModal();
};


function selectThisImage(image) {
    selectedImage.value = image;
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
 const imageId = ref(null);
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
        toast.success("Image Info updated successfully");
    }catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};

const dropImagesGallery = ($event)=>{
    imageDrop($event);
    uploadInGalleryEmail();
}
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});

function handleTabChange(event) {
    galleryDirective.selectedOption = event.target.value;
}

function closeFeaturedImageModal(){
    clickedImage.value = null;
    galleryDirective.attachmentDetail = false;
    closeModal();
}
const previewImagesGallery = () => {
    previewImages();
    uploadInGalleryEmail();
};
</script>
<template>
    <div  v-if="isLoading" class="mt-8">
        <TableLoader />
    </div>
    <div v-else class="flex gap-5 mt-6">
        <div class="flex-1 space-y-6 pb-24">
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="header_image"
                    >
                        Header Image</label
                    >
                    <span
                        class="inline-block group text-base-50 relative"
                    >
                        <HelpToolSvg />
                        <ToolTip
                            class="max-w-[200px!important]"
                            :centerMode="true"
                        >Recommended image size is 526x150px.</ToolTip
                        >
                    </span>
                </div>
                <div class="max-w-[352px] w-full">
                    <div class="">
                        <div class="mt-1" v-if="!selectedImage">
                            <div
                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                @click="
                                    toggleImageModalEmail()
                                "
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
                        <div class="mt-2">
                            <div
                                v-if="selectedImage"
                                class="group mx-auto relative max-h-[198px] rounded-lg overflow-hidden"
                            >
                                <img
                                    :src="selectedImage.path"
                                    class="rounded-lg w-full h-full object-cover"
                                />
                            </div>
                            <div
                                class="mt-4 flex items-center justify-center gap-4"
                                v-if="selectedImage"
                            >
                                <Button
                                    class="py-2.5 px-6"
                                    @click="
                                        toggleImageModalEmail()
                                    "
                                >
                                    Replace
                                </Button>

                                <Button
                                    :danger="true"
                                    type="button"
                                    @click="
                                        removeSelectedImageEmail(
                                            selectedImage.id,
                                        )
                                    "
                                >
                                    Delete
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="footer_note"
                    >
                        Footer Text</label
                    >
                </div>
                <div class="flex-1">
                    <QuillEditor
                        id="editorquill"
                        theme="snow"
                        :options="editorOptions"
                        content-type="html"
                        style="min-height: 100px;font-size:14px !important;     font-family: inherit;"
                        v-model:content="
                            emailGlobal.footer_note
                        "
                    />
                    <ValidationError :errors="sequenceGlobalErrors.footer_note??[]" />
                </div>
            </div>
            <!-- field -->
            <Button class="py-2 px-6 mt-6" @click="storeSequenceGlobal">Save</Button>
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
                            @closeModal="closeFeaturedImageModal"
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
                                                    class="  h-full w-full cursor-pointer rounded-xl"
                                                    :class="galleryDirective.attachmentDetail && imageModal ? 'flex-[1_0_calc(100%_/_8)] max-w-[calc(100%_/_7)]' : 'flex-[1_0_calc(100%_/_10)] max-w-[calc(100%_/_10)]'"
                                                >
                                                    <div
                                                        class="relative  rounded-lg"
                                                        @click="
                                                            toggleAttachmentDetail(
                                                                image,
                                                            )
                                                        "
                                                    >
                                                        <div
                                                            class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                                        >
                                                            <input
                                                                :id="image.id"
                                                                name="activityImage"
                                                                :value="image"
                                                                v-model="clickedImage"
                                                                class="peer hidden"
                                                                type="radio"
                                                            />
                                                            <label
                                                                :for="image.id"
                                                                class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                                                :class="clickedImage == image.id ?'border-primary-100 border-[5px] ':''"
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
                                                                        :src="
                                                                            image.path
                                                                        "
                                                                        :alt="key"
                                                                        class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                                    />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <transition enter-active-class="transition ease-out duration-100"
                                            enter-from-class="transform opacity-0 scale-95"
                                            enter-to-class="transform opacity-100 scale-100"
                                            leave-active-class="transition ease-in duration-75"
                                            leave-from-class="transform opacity-100 scale-100"
                                            leave-to-class="transform opacity-0 scale-95">
                                        <div
                                            class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6"
                                            v-if="galleryDirective.attachmentDetail && imageModal"
                                        >
                                        <div class="flex items-center justify-between">
                                            <h4 class="text-lg text-base-90">
                                                Details
                                            </h4>
                                            <button class="text-alert-red hover:opacity-70 "
                                            @click="galleryDirective.attachmentDetail = false"
                                                >
                                                <CrossSvg />
                                            </button>
                                        </div>
                                            <div
                                                class="my-4 border-base-30 border-b"
                                            ></div>
                                            <div class="space-y-3">
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[102px]"
                                                        >File name:</label
                                                    >
                                                    <strong
                                                        class="flex-1 text-right"
                                                    >
                                                        {{
                                                            galleryFormData.title
                                                        }}</strong
                                                    >
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[102px]"
                                                        >File size:</label
                                                    >
                                                    <strong
                                                        class="flex-1 text-right"
                                                    >
                                                        {{ galleryFormData.size }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[102px]"
                                                        >Uploaded on:</label
                                                    >
                                                    <strong
                                                        class="flex-1 text-right"
                                                    >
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
                                            <div
                                                class="my-6 border-base-30 border-b"
                                            ></div>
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
                                                                >Alternative
                                                                Text</label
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
                                                                class="mt-1.5 w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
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
                            <div
                                class=""
                                v-if="galleryDirective.selectedOption === 'upload'"
                            >
                                <form >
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

                                                <label for="gallery-upload"
                                                @dragover.prevent="() => {}"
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
                                                                >Click to
                                                                upload</span
                                                            >
                                                            or drag and drop
                                                        </p>
                                                        <p class="text-xs mt-1">
                                                            PNG, JPG, Max upload
                                                            size 2MB.
                                                        </p>
                                                    </div>
                                                </label>
                                            </div>
                                            <template v-if="imageUrls.length > 0">
                                                <ul
                                                    class="flex flex-wrap gap-4 mt-4"
                                                >
                                                    <li
                                                        v-for="(
                                                            url, index
                                                        ) in imageUrls"
                                                        :key="url"
                                                        class="flex-[0_0_165px] h-full w-full cursor-pointer rounded-xl"
                                                    >
                                                        <div
                                                            class="relative rounded-lg"
                                                        >
                                                            <button
                                                                class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                                                type="button"
                                                                @click="
                                                                    removeUploadedImageEmail(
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
                                                                            :src="
                                                                                url
                                                                            "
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
                                            class="fixed  w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right  border-t border-base-30 pr-16"
                            v-if="galleryDirective.selectedOption === 'library'">
                                <Button
                                        classes="py-[7px] px-6 inline-flex"
                                        :disabled="!clickedImage"
                                        @click="
                                            selectThisImage(
                                                galleryFormData
                                            )
                                        "
                                        >Insert
                                </Button>
                            </div>
                        </Modal>
        </transition>
</template>
