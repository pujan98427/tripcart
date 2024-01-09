<script setup lang="ts">
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Input from '@/components/Input.vue';
import useGalleryFunctions from '@/composables/useGalleryFunctions.js';
import useImageModal from '@/composables/useImageModal.js';
import {onMounted, ref} from "vue";
import Button from '@/components/Button.vue';
import {createToaster} from '@/toast';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import CrossSvg from '@/svgs/CrossSvg.vue';
import UploadSvg from '@/svgs/UploadSvg.vue';
import EditSvg from "@/svgs/EditSvg.vue";
import Modal from '@/components/Modal.vue';
import ValidationError from '@/components/ValidationError.vue';

import axios, {AxiosError, AxiosResponse} from "axios";

const toast = createToaster();
const {imageModal, closeModal, toggleImageModal} = useImageModal();
const {selectedImage, fileInput, imageUrls, filesArray, previewImages, removeUploadedImage, uploadInGallery} = useGalleryFunctions();

onMounted(() => {
    getGalleryImages();
});

const images = ref<Array<any>>([]);
const imageId = ref(null);

interface formDataInterface{
    title: string;
    caption: string;
}

interface ImageValidationErrorsInterface {
    images: Array<string>;
}

interface ValidationErrorsInterface {
    title: Array<string>;
    caption: Array<string>;
}

const ImageValidationErrors = ref<ImageValidationErrorsInterface>({
    images: [],
});

const ValidationErrors = ref<ValidationErrorsInterface>({
    title: [],
    caption: [],
});

const formData = ref<formDataInterface>({
    title: '',
    caption: '',
});

const uploadInGalleryIndex = (): void => {
    uploadInGallery().then(response => {
        getGalleryImages();
        ImageValidationErrors.value.images = [];
        toast.success('Image uploaded successfully');
    }).catch(error => {
        ImageValidationErrors.value.images = error.response.data.errors
        toast.error('Unable to upload images');
    });
}

const removeUploadedImageIndex = (index): void => {
    removeUploadedImage(index);
    ImageValidationErrors.value.images = [];
}

const deleteImageFromGallery = (imageId): void => {
    axios
        .delete(`/api/v1/gallery/delete-image/${imageId}`)
        .then((response: AxiosResponse) => {
            getGalleryImages();
            toast.success('Image deleted successfully');
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            ImageValidationErrors.value.images = error.response.data.errors;
        });
}

const updateImageInfo = (): void => {
    axios
        .put(`/api/v1/gallery/update-image-info/${imageId.value}`, formData.value)
        .then((response: AxiosResponse) => {
            getGalleryImages();
            toggleImageModal();
            toast.success('Image Info updated successfully');
        })
        .catch((error: AxiosError) => {
            console.log(error.response)
            // @ts-expect-error
            ValidationErrors.value = error.response.data.errors;
            console.log(ValidationErrors.value)
        })
}

const toggleModalGallery = (image): void => {
    formData.value.title = image.title;
    formData.value.caption = image.caption;
    imageId.value = image.id;
    toggleImageModal();
    ValidationErrors.value = {
        title: [],
        caption: [],
    };
}

const getGalleryImages = () => {
    axios
        .get('/api/v1/gallery/get-uploaded-images-for-gallery')
        .then((response) => {
            images.value = response.data.data;
        })
        .catch((error) => {
            // @ts-expect-error
            toast.error("Unable to fetch gallery images");
        });
}

</script>

<template>
    <Layout>
        <main class="flex h-full relative">
            <AsideMenu/>
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end"/>
                <section class="pl-8 relative p-8 overflow-hidden">
                    <div class="max-w-[1200px] ml-auto mr-auto">
                        <div class="bg-white  rounded-lg p-8">
                            <h1>User Images</h1>
                            <form @submit.prevent="uploadInGalleryIndex">
                                <div class="">
                                    <div class="">
                                        <div class="mt-4">
                                            <input
                                                type="file"
                                                name="gallery-upload"
                                                ref="fileInput"
                                                id="gallery-upload"
                                                accept="image/*"
                                                style="display: none;"
                                                multiple
                                                @change="previewImages"
                                            />

                                            <label for="gallery-upload">
                                                <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
                                                    <span class="inline-block text-center text-primary-100">
                                                        <UploadSvg/>
                                                    </span>
                                                    <p class="text-sm mt-3">
                                                        <span class="font-semibold text-primary-100">Click to upload</span>
                                                        or drag and drop
                                                    </p>
                                                    <p class="text-xs mt-1">PNG, JPG, Max upload size 2MB.</p>
                                                </div>
                                            </label>
                                        </div>

                                        <div class="grid tablet-md:grid-cols-4 mt-4 gap-2">
                                            <div v-for="(url,index) in imageUrls" :key="url" class="w-[82px] h-[82px] mx-auto relative w-full">
                                                <img class="rounded-full w-full h-full object-cover" :src="url" alt="Preview" width="100" height="100px">
                                                <button
                                                    type="button"
                                                    @click="removeUploadedImageIndex(index)"
                                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                >
                                                    <DeleteSvg/>
                                                </button>
                                            </div>

                                            <span
                                                class="text-alert-red text-sm flex items-start my-2"
                                                v-for="(errors, index, position) in ImageValidationErrors.images" :key="index"
                                            >
                                                <span v-for="error in errors" :key="error">
                                                    <span class="inline-block mr-2 align-middle">
                                                         <ErrorSvg/>
                                                    </span>
                                                     {{ error }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <Button type="submit" classes="py-[7px] px-6 my-2">
                                    Upload Image
                                </Button>
                            </form>
                            <hr>

                            <template v-if="images.length > 0">
                                <div v-for="(image, key) in images" :key="key">
                                    <button @click="deleteImageFromGallery(image.id)">
                                        <CrossSvg/>
                                    </button>
                                    <button @click="toggleModalGallery(image)">
                                        <EditSvg/>
                                    </button>
                                    <label :for="image.id">
                                        <img :src="image.path" :alt="key" height="100px" width="100px"/> <br>
                                    </label>
                                </div>
                            </template>
                        </div>
                    </div>
                </section>

                <Modal
                    v-if="imageModal"
                    title="Edit Image Detail"
                    @closeModal="closeModal"
                >
                    <form @submit.prevent="updateImageInfo">
                        <div class="mt-4 border-t border-base-20"></div>
                        <div class="space-y-4 mt-8">
                            <div class="flex tablet-md:flex-row gap-4">
                                <div class="basis-[165px]  items-center gap-1.5">
                                    <label
                                        for="title"
                                        class="text-sm font-semibold text-base-500"
                                    >Alt Text</label>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        type="text"
                                        placeholder="Enter Image Alt Text"
                                        class="w-full"
                                        v-model="formData.title"
                                    />
                                    <ValidationError :errors="ValidationErrors.title"/>
                                </div>

                                <div class="basis-[165px]  items-center gap-1.5">
                                    <label
                                        for="caption"
                                        class="text-sm font-semibold text-base-500"
                                    >Caption</label>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        type="text"
                                        placeholder="Enter Image Caption"
                                        class="w-full"
                                        v-model="formData.caption"
                                    />
                                    <ValidationError :errors="ValidationErrors.caption"/>
                                </div>
                            </div>

                            <Button classes="py-[7px] px-6 inline-flex mt-8" type="submit">Edit</Button>
                        </div>
                    </form>

                </Modal>
            </div>
        </main>
    </Layout>

</template>

<style scoped>

</style>
