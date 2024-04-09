<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";
import { onMounted, ref } from "vue";
import CheckBox from "@/components/CheckBox.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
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
} = useGalleryFunctions();
const loading = ref(true);
const ErrorModal = ref(false);
onMounted(() => {
    getGalleryImages();
});

const images = ref<Array<any>>([]);
const imageId = ref(null);

const show_delete_modal = ref(false);

interface formDataInterface {
    id: number | null;
    title: string;
    caption: string;
}

interface ValidationErrorsInterface {
    title: Array<string>;
    caption: Array<string>;
}

const ImageValidationErrors = ref({});

const ValidationErrors = ref<ValidationErrorsInterface>({
    title: [],
    caption: [],
});

const formData = ref<formDataInterface>({
    id: null,
    title: "",
    caption: "",
});

const uploadInGalleryIndex = (): void => {
    uploadInGallery()
        .then((response) => {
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
    imageId.value = image.id;
    toggleImageModal();
    ValidationErrors.value = {
        title: [],
        caption: [],
    };
};

const getGalleryImages = () => {
    axios
        .get("/api/v1/gallery/get-uploaded-images-for-gallery")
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
/*
    Bulk Delete Action
 */

const checkedImages = ref([]);

const cancelDeleteSelected = () => {
    checkedImages.value = [];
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
    show_delete_modal.value = false;
};

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    if (checkedImages.value.length > 0) {
        deleteSelected();
        checkedImages.value = [];
    }
};

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl text-base-90">Files</h2>
                        <Button class="inline-flex items-center text-sm font-semibold gap-2 py-[11px] px-6 " @click="uploadInGalleryIndex"><span><AddSvg /></span> Upload</Button>
                     
                    </div>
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
                                    @change="previewImages"
                                />

                                <label
                                    for="gallery-upload"
                                    @dragover.prevent="() => {}"
                                    @dragleave.prevent="() => {}"
                                    @drop.prevent="imageDrop($event)"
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
                                <ul class="flex flex-wrap gap-4 mt-4">
                                    <li
                                        v-for="(url, index) in imageUrls"
                                        :key="url"
                                        class="flex-[0_0_165px] h-full w-full p-2 cursor-pointer rounded-xl border border-base-30"
                                    >
                                        <div
                                            class="relative bg-base-20 rounded-lg"
                                        >
                                            <button
                                                type="button"
                                                @click="
                                                    removeUploadedImageIndex(
                                                        index,
                                                    )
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
                            <!-- <span class="text-alert-red text-sm flex items-start mt-4"
                                v-for="(errors, index, position) in ImageValidationErrors" :key="index">
                                <span v-for="error in errors" :key="error">
                                    <span class="inline-block mr-2 align-middle">
                                        <ErrorSvg />
                                    </span>
                                    {{ error }}
                                </span>
                            </span> -->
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
                    <div class="mt-8" v-if="loading">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <ul
                            class="flex flex-wrap gap-4 mt-16"
                            v-if="images.length > 0"
                        >
                            <li
                                v-for="(image, key) in images"
                                :key="key"
                                class="flex-[0_0_165px] h-full w-full p-2 cursor-pointer rounded-xl border border-base-30"
                            >
                                <div class="relative bg-base-20 rounded-lg">
                                    <div
                                        class="absolute -top-[18px] -right-[18px] z-10"
                                    >
                                        <span class="flex items-center">
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    class="hidden simple-checkbox1"
                                                    type="checkbox"
                                                    :id="image.id + '-' + key"
                                                    :value="image.id"
                                                    v-model="checkedImages"
                                                />
                                                <label
                                                    :for="image.id + '-' + key"
                                                    class="rounded-md border bg-white shadow-13 border-base-30 w-6 h-6 cursor-pointer"
                                                ></label>
                                            </span>
                                        </span>
                                    </div>
                                    <div
                                        class="before:content-[''] before:block before:pt-[70%] rounded-lg"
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
                    </template>
                </div>
                <template
                    v-for="(errors, index, position) in ImageValidationErrors"
                >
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
                    v-if="checkedImages.length > 0"
                    :imageIds="checkedImages"
                    @deleteClicked="toggleDeleteModal"
                    @deleteCancelled="cancelDeleteSelected"
                ></MultiDelete>
                <transition enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95">
                <Modal
                    v-if="imageModal"
                    title="Edit Image Detail"
                    :maxHeight="'max-h-auto'"
                    @closeModal="closeModal"
                >
                    <form @submit.prevent="updateImageInfo">
                        <div class="mt-4 border-t border-base-20"></div>
                        <div class="mt-8">
                            <div class="space-y-6">
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[165px] items-center gap-1.5"
                                    >
                                        <label
                                            for="title"
                                            class="text-sm font-semibold text-base-100"
                                            >Alt Text</label
                                        >
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            type="text"
                                            placeholder="Enter Image Alt Text"
                                            class="w-full"
                                            v-model="formData.title"
                                        />
                                        <ValidationError
                                            :errors="ValidationErrors.title"
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[165px] items-center gap-1.5"
                                    >
                                        <label
                                            for="caption"
                                            class="text-sm font-semibold text-base-100"
                                            >Caption</label
                                        >
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            type="text"
                                            placeholder="Enter Image Caption"
                                            class="w-full"
                                            v-model="formData.caption"
                                        />
                                        <ValidationError
                                            :errors="ValidationErrors.caption"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 mt-8">
                                <Button
                                    classes="py-[7px] px-6 inline-flex"
                                    type="submit"
                                    >Save</Button
                                >

                                <ButtonOutline
                                    @click="deleteImageFromGallery(imageId)"
                                    class="py-[7px] px-6"
                                >
                                    Delete
                                </ButtonOutline>
                            </div>
                        </div>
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
