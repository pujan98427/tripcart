<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Editor from '@/components/Editor.vue';
import Header from '@/components/Header.vue';
import Input from '@/components/Input.vue';
import Modal from '@/components/Modal.vue';
import ValidationError from '@/components/ValidationError.vue';
import useGalleryFunctions from '@/composables/useGalleryFunctions.js';
import useImageModal from '@/composables/useImageModal.js';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import UploadSvg from '@/svgs/UploadSvg.vue';
import LinkSvg from '@/svgs/LinkSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { debounce } from 'lodash';
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useAuthStore } from '@/store/useAuthStore.js';

const authStore = useAuthStore();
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
} = useGalleryFunctions();

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const slug = ref(null);
const seoData = ref<Array<any>>([]);
const loaded = ref(false);
const redirectUrl = import.meta.env.VITE_HOSTING_DOMAIN.slice(8);
const domain = authStore.user.domain;
const btnText = ref("Create");

interface FormDataInterface {
    name: string;
    slug: string;
    is_active: boolean;
    description: object;
    gallery_id: string;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    slug: Array<string>;
    is_active: Array<string>;
    description: Array<string>;
    images: Array<string>;
}

const formData = ref<FormDataInterface>({
    name: '',
    slug: '',
    is_active: true,
    description: '',
    gallery_id: '',
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    slug: [],
    is_active: [],
    description: [],
    images: [],
});

onMounted(() => {
    slug.value = route.params.slug;
    fetchSeo();
    getGalleryImages();
    if (typeof slug.value != 'undefined') {
        fetchActivity(slug.value);
        btnText.value = "Update";
    } else {
        loaded.value = true;
    }
});

const generateSlug = (name) => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^a-z0-9-]/g, '');
};

watch(
    () => formData.value.name,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchActivity = (slug: string): void => {
    loaded.value = false;
    axios
        .get(`/api/v1/trip/activities/${slug}`)
        .then((response: AxiosResponse) => {
            console.log(response.data);
            formData.value = response.data.data.activity;
            loaded.value = true;
            if (response.data.data.activity.image_id) {
                const imageId = response.data.data.activity.image_id;
                selectedImage.value = {
                    id: imageId,
                    path: response.data.data.activity.image,
                };
                originalImageId.value = imageId;
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error('Unable to fetch data');
            console.log(error);
        });
};

const createActivity = (): void => {
    formData.value.description = JSON.stringify(formData.value.description);
    formData.value.gallery_id = selectedImage.value?.id ?? '';
    axios
        .post('/api/v1/trip/activities', { ...formData.value })
        .then((response: AxiosResponse) => {
            toast.success('Created successfully');
            router.push({ name: 'activity' });
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                // @ts-expect-error
                validationErrors.value = error.response.data.errors;
            }
        });
};

const updateActivity = (): void => {
    formData.value.description = JSON.stringify(formData.value.description);
    formData.value.gallery_id = selectedImage.value?.id ?? '';
    if (
        originalImageId.value &&
        originalImageId.value != selectedImage.value?.id
    ) {
        formData.value.previous_image_id = originalImageId.value ?? '';
    }
    axios
        .put(`/api/v1/trip/activities/${slug.value}`, { ...formData.value })
        .then((response: AxiosResponse) => {
            router.push({ name: 'activity' });
            toast.success('Updated successfully');
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        });
};

const fetchSeo = (): void => {
    axios
        .get('/api/v1/get-seo')
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        });
};
const saveNote = (note) => {
    formData.value.description = note;
};

const getFormName = () => {
    if (typeof route.params.slug != 'undefined') {
        updateActivity();
    } else {
        createActivity();
    }
};

/**
 * Activity image handling
 */

const originalImageId = ref(null);

const removeUploadedImageActivity = (index): void => {
    removeSelectedImage();
    removeUploadedImage(index);
    validationErrors.value.images = [];
};

const removeImageFromGallery = (id): void => {
    if (originalImageId.value && originalImageId.value == id) {
        axios
            .post(`/api/v1/trip/delete-activity-image`, {
                image_id: id,
                slug: slug.value,
            })
            .then((response: AxiosResponse) => {
                removeSelectedImage();
                originalImageId.value = '';
                toast.success('Image deleted successfully');
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error('Unable to delete image');
            });
    }
    removeSelectedImage();
    validationErrors.value.images = [];
};

const removeSelectedImageActivity = (id): void => {
    if (typeof route.params.slug != 'undefined') {
        removeImageFromGallery(id);
    } else {
        removeSelectedImage();
    }
};

const uploadInGalleryActivity = (): void => {
    uploadInGallery()
        .then((response) => {
            getGalleryImages();
            validationErrors.value.images = [];
            toast.success('Image uploaded successfully');
        })
        .catch((error) => {
            validationErrors.value.images = error.response.data.errors;
            toast.error('Unable to upload images');
        });
};

/**
 * Modal functions
 */

const toggleImageModalActivity = (): void => {
    imageUrls.value = [];
    validationErrors.value.images = [];
    toggleImageModal();
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <form @submit.prevent="getFormName" v-if="loaded">
                        <div>
                            <input type="text" class="text-4xl text-base-100 openInput font-medium p-1 w-full"
                                placeholder="Activity Name" v-model="formData.name" autofocus />
                            <ValidationError :errors="validationErrors.name" />
                        </div>
                        <div class="border-b border-base-20 pt-4"></div>

                        <div class="flex gap-8 mt-6">
                            <div class="space-y-6 flex-1">
                                <div class="flex flex-col tablet-md:flex-row gap-4 w-full">
                                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                                        <label for="email_address" class="text-sm font-semibold text-base-500">URL</label>
                                    </div>
                                    <div class="flex-1">
                                        <div class="flex items-center">
                                            <Input type="url" class="text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                :value="`https://${domain}.${redirectUrl}/${seoData.activity ?? ''
                                                    }/`" readonly />
                                            <Input type="text" class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                                v-model="formData.slug" />
                                            <a class="inline-block text-base-50 hover:text-primary-100 ml-1.5 cursor-pointer"
                                                :href="`https://${domain}.${redirectUrl}/${seoData.activity ?? ''
                                                    }/${formData.slug}`" target="_blank">
                                                <LinkSvg />
                                            </a>
                                        </div>
                                        <ValidationError :errors="validationErrors.slug" />
                                    </div>
                                </div>
                                <div class="max-w-[352px] w-full">
                                    <!-- field  -->
                                    <div class="">
                                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-500">
                                                Description
                                            </label>
                                        </div>
                                    </div>
                                    <div class="border-t border-base-20 mt-4 pt-6">
                                        <Editor :note="formData.description" class="" @save-note="saveNote" />
                                    </div>
                                </div>
                            </div>
                            <div class="max-w-[352px] w-full">
                                <!-- field  -->
                                <div class="">
                                    <div class=" inline-flex items-center gap-1.5">
                                        <label for="email_address" class="text-sm font-semibold text-base-500">
                                            Featured Image</label>
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>
                                    <div class="mt-1">
                                        <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                            @click="toggleImageModalActivity
                                                ">
                                            <span class="inline-block text-center text-primary-100">
                                                <UploadSvg />
                                            </span>
                                            <p class="text-sm">
                                                <span class="font-semibold text-primary-100">Open Image Gallery</span>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="grid tablet-md:grid-cols-4 mt-4 gap-2">
                                        <div v-if="selectedImage" class="w-[82px] h-[82px] mx-auto relative w-full">
                                            <img class="rounded-full w-full h-full object-cover"
                                                :src="selectedImage.path" />
                                            <button type="button" @click="
                                                removeSelectedImageActivity(
                                                    selectedImage.id,
                                                )
                                                "
                                                class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                                <DeleteSvg />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-b border-base-20 my-8"></div>

                        <div class="flex gap-4">
                            <Button type="submit" @click="formData.is_active = true" class="py-[7px] px-6">
                                {{ btnText }}
                            </Button>

                            <router-link
                                class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                :to="{
                                    name: 'activity',
                                }">
                                <ButtonOutline class="py-[7px] px-6">
                                    Cancel
                                </ButtonOutline>
                            </router-link>
                        </div>
                    </form>
                </div>
                <!-- <Modal
                    v-if="imageModal"
                    title="Add image(s) to gallery"
                    @closeModal="closeModal"
                >
                    <form @submit.prevent="uploadInGallery">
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

                                    <label for="gallery-upload">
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
                                    <ul class="flex flex-wrap gap-4 mt-4 ">
                                        <li v-for="(url, index) in imageUrls" :key="url"
                                            class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30">
                                            <img class=" w-full rounded-lg h-full object-cover" :src="url" alt="Preview"
                                                 width="172px" height="172px">
                                            <button type="button" @click="removeUploadedImageActivity(index)"
                                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                                <DeleteSvg/>
                                            </button>
                                        </li>

                                    </ul>
                                </template>

                                    <span
                                        class="text-alert-red text-sm flex items-start my-2"
                                        v-for="(
                                            errors, index, position
                                        ) in validationErrors.images"
                                        :key="index"
                                    >
                                        <span
                                            v-for="error in errors"
                                            :key="error"
                                        >
                                            <span
                                                class="inline-block mr-2 align-middle"
                                            >
                                                <ErrorSvg />
                                            </span>
                                            {{ error }}
                                        </span>
                                    </span>
                                </div>
                            </div>

                        <Button type="submit" classes="py-[7px] px-6 my-2" v-if="imageUrls.length > 0">
                            Upload Image
                        </Button>
                    </form>
                    <hr />

                    <template v-if="images.length > 0">
                        <ul class="flex flex-wrap gap-4 mt-4 ">
                            <li v-for="(image, key) in images" :key="key" class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30">
                                <div class="absolute top-0 left-0 p-4">
                                    <input type="radio" :id="image.id" :value="image" v-model="selectedImage" class="openInput"/>
                                </div>
                                <label :for="image.id">
                                    <img :src="image.path" :alt="key" class=" w-full rounded-lg h-full object-cover"/>
                                </label>
                            </li>
                        </ul>
                    </template>

                </Modal> -->
                <Modal v-if="imageModal" title="Add image(s) to gallery" @closeModal="closeModal">
                    <form @submit.prevent="uploadInGallery">
                        <div class="">
                            <div class="">
                                <div class="mt-4">

                                    <input type="file" name="gallery-upload" ref="fileInput" id="gallery-upload"
                                        accept="image/*" style="display: none;" multiple @change="previewImages" />

                                    <label for="gallery-upload">
                                        <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
                                            <span class="inline-block text-center text-primary-100">
                                                <UploadSvg />
                                            </span>
                                            <p class="text-sm mt-3">
                                                <span class="font-semibold text-primary-100">Click to upload</span>
                                                or drag and drop
                                            </p>
                                            <p class="text-xs mt-1">PNG, JPG, Max upload size 2MB.</p>
                                        </div>
                                    </label>
                                </div>
                                <template v-if="imageUrls.length > 0">
                                    <ul class="flex flex-wrap gap-4 mt-4 ">
                                        <li v-for="(url, index) in imageUrls" :key="url"
                                            class="flex-[0_0_165px] h-full w-full  p-2  cursor-pointer  rounded-xl border border-base-30">
                                            <div class=" relative bg-base-20 rounded-lg">
                                                <button type="button" @click="removeUploadedImageActivity(index)"
                                                    class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90">
                                                    <DeleteSvg />
                                                </button>
                                                <div class=" before:content-[''] before:block before:pt-[100%] rounded-lg">
                                                    <div
                                                        class=" absolute top-0 left-0  bottom-0 right-0 rounded-lg overflow-hidden">

                                                        <div
                                                            class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4">
                                                            <img :src="url" alt="Preview"
                                                                class="absolute top-0 left-0  -translate-x-2/4  -translate-y-2/4   rounded-lg " />

                                                        </div>
                                                    </div>

                                                </div>
                                            </div>

                                        </li>
                                    </ul>
                                </template>
                                <span class="text-alert-red text-sm flex items-start my-2"
                                    v-for="(errors, index, position) in validationErrors.images" :key="index">
                                    <span v-for="error in errors" :key="error">
                                        <span class="inline-block mr-2 align-middle">
                                            <ErrorSvg />
                                        </span>
                                        {{ error }}
                                    </span>
                                </span>

                            </div>
                        </div>

                        <Button type="submit" classes="py-[7px] px-6 mt-6" v-if="imageUrls.length > 0">
                            Upload Image
                        </Button>
                        <div class="border-t border-base-30 my-10" v-if="imageUrls.length > 0"></div>
                    </form>

                    <template v-if="images.length > 0">
                        <ul class="flex flex-wrap gap-4 mt-8 ">
                            <li v-for="(image, index) in images" :key="image"
                                class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30">
                                <div class=" relative bg-base-20 rounded-lg">
                                    <div class="absolute  w-full p-4 z-10 flex items-center justify-between">
                                        <span class="flex items-center">
                                            <span class="inline-flex items-center">

                                                <input type="radio" :id="image.id" :value="image" v-model="selectedImage"
                                                    class="openInput hidden simple-checkbox1" />

                                                <label :for="image.id"
                                                    class="rounded-md border bg-white border-base-20 w-5 h-5 cursor-pointer"></label>
                                            </span>

                                        </span>
                                    </div>
                                    <div class=" before:content-[''] before:block before:pt-[100%] rounded-lg">
                                        <div class=" absolute top-0 left-0  bottom-0 right-0 rounded-lg overflow-hidden">

                                            <div
                                                class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4">
                                                <img :src="image.path" :alt="key"
                                                    class="absolute top-0 left-0  -translate-x-2/4  -translate-y-2/4   rounded-lg " />

                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </li>
                        </ul>


                    </template>

                </Modal>
            </section>
        </main>
    </Layout>
</template>
