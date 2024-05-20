<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";
import { onMounted, ref, reactive, watch } from "vue";
import CheckBox from "@/components/CheckBox.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import Button from "@/components/Button.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import { createToaster } from "@/toast";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Modal from "@/components/Modal.vue";
import ValidationError from "@/components/ValidationError.vue";
import Heading from "@/components/Header.vue";
import TableLoader from "@/components/TableLoader.vue";
import DeleteModal from "@/components/DeleteModal.vue";

import axios, { AxiosError, AxiosResponse } from "axios";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";

import AddSvg from "@/svgs/AddSvg.vue";
import DownloadSvg from "@/svgs/DownloadSvg.vue";
import SearchField from "@/components/SearchField.vue";
import GridSvg from "@/svgs/GridSvg.vue";
import ListSvg from "@/svgs/ListSvg.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { useDebounceFn } from "@vueuse/core";
const toast = createToaster();
const { imageModal, closeModal, toggleImageModal } = useImageModal();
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
const loading = ref(true);
const ErrorModal = ref(false);
onMounted(() => {
    getGalleryImages();
});

const images = ref<Array<any>>([]);
const imageId = ref(null);

const show_delete_modal = ref(false);
const isAllSelected = ref(false);
const toggleMedia = ref(false);
const checkedGallery = ref([]);

interface formDataInterface {
    id: number | null;
    title: string;
    caption: string;
    path: string;
    alt_text: string;
    height: string;
    width: string;
    size: string;
    created_at: string;
}

interface ValidationErrorsInterface {
    title: Array<string>;
    caption: Array<string>;
    path: Array<string>;
    alt_text: Array<string>;
}

const ImageValidationErrors = ref({});

const ValidationErrors = ref<ValidationErrorsInterface>({
    title: [],
    caption: [],
    path: [],
    alt_text: [],
});

const formData = ref<formDataInterface>({
    id: null,
    title: "",
    caption: "",
    path: "",
    size: "",
    alt_text: "",
    created_at: "",
    height: "",
    width: "",
});

// on click on checkallgallery checkbox select all images input of v model checkedImages

function checkAllGallery() {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedImages.value = images.value.map((image) => image.id);
    } else {
        checkedImages.value = [];
    }
}

const uploadInGalleryIndex = (): void => {
    uploadInGallery()
        .then((response) => {
            toggleMedia.value = false;
            getGalleryImages();
            ImageValidationErrors.value = {};
            toast.success("Image uploaded successfully");
        })
        .catch((error) => {
            ImageValidationErrors.value = error.response.data.errors;
            ErrorModal.value = true;
            if (error.response.status == 422) {
                toast.error("Image size must be less than 2MB");
            } else {
                toast.error("Unable to upload images");
            }
        });
};

const removeUploadedImageIndex = (index): void => {
    removeUploadedImage(index);
    ImageValidationErrors.value = {};
};

const deleteImageFromGallery = (imageId): void => {
    axios
        .delete(`/api/v1/gallery/delete-image/${imageId}`)
        .then((response: AxiosResponse) => {
            getGalleryImages();
            toggleImageModal();
            toast.success("Image deleted successfully");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            ImageValidationErrors.value = error.response.data.errors;
        });
};

const updateImageInfo = (): void => {
    axios
        .put(
            `/api/v1/gallery/update-image-info/${imageId.value}`,
            formData.value,
        )
        .then((response: AxiosResponse) => {
            getGalleryImages();
            toggleImageModal();
            toast.success("Image Info updated successfully");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            ValidationErrors.value = error.response.data.errors;
        });
};

const toggleModalGallery = (image): void => {
    formData.value.title = image.title;
    formData.value.caption = image.caption;
    formData.value.path = image.path;
    formData.value.height = image.height;
    formData.value.width = image.width;
    formData.value.alt_text = image.alt_text;
    formData.value.size = image.size;
    formData.value.created_at = image.created_at;
    imageId.value = image.id;

    toggleImageModal();
    ValidationErrors.value = {
        title: [],
        caption: [],
        alt_text: [],
    };
};

const gallery_search = ref("");

const getGalleryImages = () => {
    axios
        .get("/api/v1/gallery/get-uploaded-images-for-gallery", {
            params: {
                query: gallery_search.value,
            },
        })
        .then((response) => {
            images.value = response.data.data;
        })
        .catch((error) => {
            // @ts-expect-error
            toast.error("Unable to fetch gallery images");
        })
        .finally(() => {
            loading.value = false;
        });
};

const debounceFn = useDebounceFn(() => {
    getGalleryImages();
}, 500);

watch(
    gallery_search,
    () => {
        debounceFn();
    },
    {
        deep: true,
    },
);
/*
    Bulk Delete Action
 */

const checkedImages = ref([]);

const cancelDeleteSelected = () => {
    checkedImages.value = [];
    isAllSelected.value = false;
    mediaLayout.bulkSelect = !mediaLayout.bulkSelect;
};

const toggleDeleteModal = (slug: string): void => {
    show_delete_modal.value = !show_delete_modal.value;
};

const deleteSelected = () => {
    axios
        .post("/api/v1/gallery/delete-selected-images", {
            image_ids: checkedImages.value,
        })
        .then(() => {
            getGalleryImages();
            cancelDelete();
            toast.success("Images deleted successfully");
        })
        .catch((error) => {
            toast.error("Unable to delete images");
        });
};

const cancelDelete = (): void => {
    checkedImages.value = [];
    show_delete_modal.value = false;
};

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    isAllSelected.value = false;
    if (checkedImages.value.length > 0) {
        deleteSelected();
        checkedImages.value = [];
    }
};
function deleteThisImageFromGallery(imageId) {
    checkedImages.value = [imageId];
    imageModal.value = false;
    show_delete_modal.value = true;
}
function closeModal2(index) {
    document.body.classList.remove("overflow-hidden");
    removeUploadedImageIndex(index);
    ErrorModal.value = false;
}

function toggleMediaUpload() {
    toggleMedia.value = true;
}
function closeUploadModal() {
    toggleMedia.value = false;
}
interface mediaLayoutInterface {
    grid: boolean;
    list: boolean;
    bulkSelect: boolean;
}
const mediaLayout = reactive<mediaLayoutInterface>({
    grid: true,
    list: false,
    bulkSelect: false,
});
const handleMediaBulk = () => {
    mediaLayout.bulkSelect = !mediaLayout.bulkSelect;
    checkedImages.value = [];
};
/**
 * Copies the URL to the clipboard.
 */
function copyUrl() {
    const copyText = document.getElementById("galleryUrl") as HTMLInputElement;
    copyText.select();
    document.execCommand("copy");
    toast.success("URL Copied");
}

const previewImagesGallery = () => {
    previewImages();
    uploadInGalleryIndex();
};
const handleListLayout = () => {
    cancelDeleteSelected();
    mediaLayout.grid = false;
    mediaLayout.bulkSelect = false;
    mediaLayout.list = true;
};
const handleGridLayout = () => {
    mediaLayout.grid = true;
    mediaLayout.list = false;
};

const dropImagesGallery = ($event) => {
    imageDrop($event);
    uploadInGalleryIndex();
};
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h2 class="text-3xl text-base-90">Files</h2>
                        <div class="">
                            <Button
                                class="inline-flex items-center text-sm font-semibold gap-2 py-[11px] px-6"
                                @click="toggleMediaUpload"
                            >
                                <span><AddSvg /></span>
                                Upload
                            </Button>
                        </div>
                    </div>

                    <div class="border-b border-base-30 mt-6 mb-4"></div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <SearchField
                                class="lg:!w-[320px]"
                                v-model="gallery_search"
                            />
                        </div>
                        <div class="flex items-center gap-3">
                            <ButtonOutline
                                class="w-11 h-11 flex items-center justify-center !bg-white hover:!text-primary-100"
                                :class="
                                    mediaLayout.list
                                        ? 'text-primary-100 border-primary-100 '
                                        : ''
                                "
                                @click="handleListLayout"
                            >
                                <ListSvg />
                            </ButtonOutline>
                            <ButtonOutline
                                class="w-11 h-11 flex items-center justify-center !bg-white hover:!text-primary-100"
                                :class="
                                    mediaLayout.grid
                                        ? 'text-primary-100 border-primary-100 '
                                        : ''
                                "
                                @click="handleGridLayout"
                            >
                                <GridSvg />
                            </ButtonOutline>
                            <ButtonOutline
                                v-if="mediaLayout.grid"
                                class="py-[11px] px-5 text-sm min-w-[124px] !inline-block"
                                :class="
                                    mediaLayout.bulkSelect
                                        ? 'bg-primary-100 border-primary-100 text-white'
                                        : ''
                                "
                                @click="handleMediaBulk"
                            >
                                Bulk Select</ButtonOutline
                            >
                        </div>
                    </div>
                    <div class="mt-8" v-if="loading">
                        <TableLoader />
                    </div>

                    <template v-else>
                        <!-- list layout -->
                        <div
                            class="text-left bg-white mt-6 border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
                            v-if="mediaLayout.list"
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                        >
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                    id="checkAllGallery"
                                                    @click="checkAllGallery"
                                                    v-model="isAllSelected"
                                                />
                                                <label
                                                    for="checkAllGallery"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                            <span
                                                class="align-middle inline-flex items-center gap-1"
                                                >Title
                                                <span
                                                    class="inline-block transition-all"
                                                >
                                                    <ArrowDownSvg />
                                                </span>
                                            </span>
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                        >
                                            Date Added
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs text-center"
                                        >
                                            Size
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-xs"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template v-for="(image, key) in images">
                                        <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                            >
                                                <span
                                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            :id="
                                                                image.id +
                                                                '-' +
                                                                key
                                                            "
                                                            :value="image.id"
                                                            v-model="
                                                                checkedImages
                                                            "
                                                        />
                                                        <label
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                            :for="
                                                                image.id +
                                                                '-' +
                                                                key
                                                            "
                                                        ></label>
                                                    </span>
                                                </span>
                                                <span
                                                    class="align-middle pl-8 inline-block mr-3"
                                                >
                                                    <img
                                                        :src="image.path"
                                                        :alt="key"
                                                        class="w-10 h-10 rounded-full"
                                                    />

                                                    <!-- <PlaceholderSvg

                                                        class="w-10 h-10 rounded-lg"
                                                    /> -->
                                                </span>

                                                <span
                                                    class="align-middle inline-block overflow-hidden"
                                                >
                                                    <span
                                                        @click="
                                                            toggleModalGallery(
                                                                image,
                                                            )
                                                        "
                                                        class="line-clamp-1 hover:text-primary-100 cursor-pointer"
                                                    >
                                                        {{ image.title }}
                                                    </span>
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <span class="whitespace-nowrap">
                                                    {{ image.created_at }}
                                                </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]"
                                            >
                                                {{ image.size }}
                                            </td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap"
                                            >
                                                <span class="space-x-4">
                                                    <span
                                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                        @click="
                                                            toggleModalGallery(
                                                                image,
                                                            )
                                                        "
                                                    >
                                                        <EditSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </span>
                                                    <span
                                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                    >
                                                        <a
                                                            :href="image.path"
                                                            download="image.jpg"
                                                        >
                                                            <DownloadSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Download
                                                            </span>
                                                        </a>
                                                    </span>
                                                    <a
                                                        :href="image.path"
                                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                        target="_blank"
                                                    >
                                                        <PreviewSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Preview
                                                        </span>
                                                    </a>

                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        @click="
                                                            deleteThisImageFromGallery(
                                                                image.id,
                                                            )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <!-- //grid layout -->
                        <div class="" v-if="mediaLayout.grid">
                            <ul
                                class="flex flex-wrap gap-4 mt-6"
                                v-if="images.length > 0"
                            >
                                <li
                                    v-for="(image, key) in images"
                                    :key="key"
                                    class="flex-[1_0_calc(100%_/_7)] max-w-[165px] h-full w-full cursor-pointer rounded-xl"
                                >
                                    <div class="relative rounded-lg">
                                        <div
                                            v-if="mediaLayout.bulkSelect"
                                            class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                        >
                                            <input
                                                class="hidden peer"
                                                type="checkbox"
                                                :id="image.id + '-' + key"
                                                :value="image.id"
                                                v-model="checkedImages"
                                            />
                                            <label
                                                :for="image.id + '-' + key"
                                                class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                            ></label>
                                        </div>
                                        <div
                                            class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                            :class="
                                                mediaLayout.bulkSelect
                                                    ? 'pointer-events-none opacity-50'
                                                    : ''
                                            "
                                            @click="toggleModalGallery(image)"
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
                        </div>
                    </template>
                </div>
                <template
                    v-for="(errors, index, position) in ImageValidationErrors"
                >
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
                            class="!z-[999999]"
                            title=""
                            @closeModal="closeModal2(index)"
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
                                    <li
                                        class=""
                                        v-for="error in errors"
                                        :key="error"
                                    >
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

                <DeleteModal
                    v-if="show_delete_modal"
                    @confirmDelete="confirmDelete"
                    @cancelDelete="cancelDelete"
                />

                <MultiDelete
                    v-if="checkedImages.length > 1"
                    class="z-[9999]"
                    :imageIds="checkedImages"
                    @deleteClicked="toggleDeleteModal"
                    @deleteCancelled="cancelDeleteSelected"
                ></MultiDelete>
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
                        title="Edit File"
                        :maxHeight="''"
                        :maxWidth="'max-w-[1063px]'"
                        @closeModal="closeModal"
                    >
                        <div class="my-4 border-t border-base-20"></div>
                        <div class="flex gap-5">
                            <div class="flex-1 h-full">
                                <figure class="">
                                    <img
                                        :src="formData.path"
                                        alt=""
                                        class="rounded-lg max-h-[630px] mx-auto"
                                    />
                                </figure>
                                <fieldset class="mt-6 flex items-center gap-4">
                                    <label
                                        class="basis-[59px] font-medium text-sm whitespace-nowrap"
                                        >File URL:</label
                                    >
                                    <Input
                                        type="url"
                                        id="galleryUrl"
                                        readonly
                                        v-model="formData.path"
                                        class="text-sm text-base-50 bg-base-20 flex-1"
                                    />
                                    <ButtonOutlinePrimary
                                        class="py-[7px] px-6 whitespace-nowrap"
                                        @click="copyUrl"
                                    >
                                        Copy URL
                                    </ButtonOutlinePrimary>
                                </fieldset>
                                <div class="my-6 border-base-30 border-b"></div>
                                <div class="text-center">
                                    <a
                                        :href="formData.path"
                                        download="image.jpg"
                                        class="underline-offset-4 text-sm hover:underline-offset-[6px] underline text-base-100 hover:text-base-100/90"
                                    >
                                        Download file
                                    </a>
                                    <button
                                        @click="
                                            deleteThisImageFromGallery(imageId)
                                        "
                                        class="underline-offset-4 text-sm hover:underline-offset-[6px] underline text-alert-red hover:text-alert-red-100/90 ml-4 pl-4 border-l border-base-30"
                                    >
                                        Delete permanently
                                    </button>
                                </div>
                            </div>
                            <div
                                class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6"
                            >
                                <h4 class="text-lg text-base-90">Details</h4>
                                <div class="my-4 border-base-30 border-b"></div>
                                <div class="space-y-3">
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >File name:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{ formData.title }}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >File size:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{ formData.size }}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >Uploaded on:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{ formData.created_at }}</strong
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
                                                formData.width &&
                                                formData.height
                                            "
                                        >
                                            {{ formData.width }} x
                                            {{ formData.height }}</strong
                                        >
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
                                                    v-model="formData.title"
                                                />
                                                <ValidationError
                                                    :errors="
                                                        ValidationErrors.title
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
                                                    v-model="formData.alt_text"
                                                />
                                                <ValidationError
                                                    :errors="
                                                        ValidationErrors.alt_text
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
                                                    v-model="formData.caption"
                                                    cols="50"
                                                    placeholder="Enter Image Caption"
                                                    v-autoResize
                                                ></textarea>
                                                <ValidationError
                                                    :errors="
                                                        ValidationErrors.caption
                                                    "
                                                />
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
                        </div>
                    </Modal>
                </transition>
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <Modal
                        v-if="toggleMedia"
                        title="Upload Your Media"
                        :maxHeight="'max-h-auto'"
                        @closeModal="closeUploadModal"
                    >
                        <form @submit.prevent="uploadInGalleryIndex">
                            <div class="">
                                <div class="mt-8">
                                    <input
                                        type="file"
                                        name="gallery-upload"
                                        ref="fileInput"
                                        id="gallery-upload"
                                        accept="image/*"
                                        style="display: none"
                                        multiple
                                        @change="previewImagesGallery"
                                    />

                                    <label
                                        for="gallery-upload"
                                        @dragover.prevent="() => {}"
                                        @dragleave.prevent="() => {}"
                                        @drop.prevent="
                                            dropImagesGallery($event)
                                        "
                                    >
                                        <div
                                            class="rounded-lg py-6 py-14 cursor-pointer text-center border border-base-30 w-full"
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
                                    <ul class="mt-4 space-y-6">
                                        <li
                                            v-for="(url, index) in imageUrls"
                                            :key="url"
                                            class=" "
                                        >
                                            <div
                                                class="relative flex items-center gap-16"
                                            >
                                                <div
                                                    class="flex items-center gap-4"
                                                >
                                                    <figure class="w-8 h-8">
                                                        <img
                                                            :src="url"
                                                            alt="Preview"
                                                            class="rounded-full w-full h-full object-cover text-sm"
                                                        />
                                                    </figure>
                                                    <h3>
                                                        {{
                                                            filesArray[index]
                                                                .name
                                                        }}
                                                    </h3>
                                                </div>
                                                <div
                                                    v-if="upload_in_progress"
                                                    class="h-2 flex-1 w-full bg-primary-100 rounded-lg"
                                                ></div>
                                            </div>
                                        </li>
                                    </ul>
                                </template>
                            </div>
                            <!-- <div class="mt-8" v-if="upload_in_progress">
                                <TableLoader />
                            </div> -->
                        </form>
                    </Modal>
                </transition>
            </section>
        </main>
    </layout>

    <!-- <Layout>
        <main class="flex h-full relative">
            <AsideMenu />
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end" />
                <section class="pl-8 relative p-8 overflow-hidden">
                    <div class="max-w-[1200px] ml-auto mr-auto">

                    </div>
                </section>

            </div>
        </main>
    </Layout> -->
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
