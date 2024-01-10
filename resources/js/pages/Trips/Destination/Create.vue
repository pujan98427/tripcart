<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Editor from '@/components/Editor.vue';
import Header from '@/components/Header.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import UploadSvg from '@/svgs/UploadSvg.vue';
import LinkSvg from '@/svgs/LinkSvg.vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import {createToaster} from '@/toast';
import axios, {AxiosError, AxiosResponse} from 'axios';
import {debounce} from 'lodash';
import {onMounted, ref, watch} from 'vue';
import {useRoute, useRouter} from 'vue-router';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import Modal from '@/components/Modal.vue';
import ErrorSvg from "@/svgs/EmailErrorSvg.vue";
import useImageModal from '@/composables/useImageModal.js';
import useGalleryFunctions from '@/composables/useGalleryFunctions.js';
import {useAuthStore} from '@/store/useAuthStore.js';

const authStore = useAuthStore();
const {imageModal, images, toggleImageModal, closeModal, getGalleryImages} = useImageModal();
const {selectedImage, fileInput, imageUrls, filesArray, previewImages, removeUploadedImage, removeSelectedImage, uploadInGallery} = useGalleryFunctions();

const toast = createToaster();
const route = useRoute();
const router = useRouter();
const parentDestinations = ref<Array<any>>([]);
const parentDestinationsList = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const isDestinationDraft = ref(false);
const redirectUrl = import.meta.env.VITE_HOSTING_DOMAIN.slice(8);
const domain = authStore.user.domain;

interface FormDataInterface {
    name: string;
    is_active: boolean;
    slug: string;
    parent_id?: string | number | null;
    description: string;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    is_active: Array<string>;
    description: Array<string>;
    slug: Array<string>;
    images: Array<string>;
}

const formData = ref<FormDataInterface>({
    name: '',
    is_active: true,
    slug: '',
    parent_id: '',
    description: '',
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    is_active: [],
    description: [],
    slug: [],
    images: [],
});

onMounted(() => {
    fetchParentDestinations();
    fetchSeo();
    getGalleryImages();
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

const fetchParentDestinations = () => {
    axios
        .get('/api/v1/trip/get-parent-destinations')
        .then((response: AxiosResponse) => {
            parentDestinations.value = response.data.data.destinations;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};
const createDestination = (): void => {
    const form = new FormData();
    form.append('name', formData.value.name);
    form.append('slug', formData.value.slug);
    form.append('description', JSON.stringify(formData.value.description));
    form.append('is_active', isDestinationDraft.value ? '0' : '1');
    form.append('parent_id', formData.value.parent_id.label ?? '');
    form.append('gallery_id', selectedImage.value?.id ?? '');

    axios({
        method: 'POST',
        url: '/api/v1/trip/destinations',
        data: form,
    })
        .then((response: AxiosResponse) => {
            toast.success('Created successfully');
            router.push({name: 'destination'});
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

/**
 * Destination image handling
 */

const uploadInGalleryDestination = (): void => {
    uploadInGallery().then(response => {
        getGalleryImages();
        validationErrors.value.images = [];
        toast.success('Image uploaded successfully');
    }).catch(error => {
        validationErrors.value.images = error.response.data.errors
        toast.error('Unable to upload images');
    });
}

const removeUploadedImageDestination = (index): void => {
    removeUploadedImage(index);
    validationErrors.value.images = [];
};

/**
 * Modal functions
 */
const toggleImageModalDestination = (): void => {
    imageUrls.value = [];
    validationErrors.value.images = [];
    toggleImageModal();
}

const saveNote = (note) => {
    formData.value.description = note;
};

</script>

<template>
    <Layout>
        <Header/>
        <main class="">
            <AsideMenu/>
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="text-left">
                        <form @submit.prevent="createDestination">
                            <div>
                                <input type="text" class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                                       placeholder="Destination Name" v-model="formData.name" autofocus/>
                                <ValidationError :errors="validationErrors.name"/>
                            </div>
                            <div class="border-b border-base-20 pt-4"></div>

                            <div class="flex gap-8 mt-6">
                                <div class="space-y-6 flex-1">
                                    <div class="flex flex-col tablet-md:flex-row gap-4 w-full">
                                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                                            <label for="email_address"
                                                   class="text-sm font-semibold text-base-500">URL</label>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center">
                                                <Input type="url" class="text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                       :value="`https://${domain}.${redirectUrl}/${seoData.destination ??
                                                        ''
                                                        }/`" readonly/>
                                                <Input type="text" class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                                       v-model="formData.slug"/>
                                            </div>

                                            <div>
                                                <ValidationError :errors="validationErrors.slug
                                                    "/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col tablet-md:flex-row gap-4">
                                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-500">
                                                Select Parent
                                            </label>
                                        </div>
                                        <div class="flex items-center gap-1.5 flex-1">
                                            <!-- <select
                                                name="name"
                                                id="name"
                                                v-model="formData.parent_id"
                                                class="w-1/2 border border-base-20 p-3 rounded-lg max-h-11"
                                            >
                                                <option disabled>
                                                    __Select Parent
                                                    Destination__
                                                </option>
                                                <option
                                                    :value="destination.name"
                                                    v-for="(
                                                        destination, index
                                                    ) in parentDestinations"
                                                    :key="index"
                                                    class="py-2"
                                                >
                                                    {{ destination.name }}
                                                </option>
                                            </select> -->
                                            <v-select class="w-full" v-model="formData.parent_id"
                                                      :options="parentDestinations" clearable selectOnTab
                                                      placeholder="Select Parent Destination">
                                            </v-select>
                                        </div>
                                    </div>

                                    <div class="">
                                        <div class=" inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-500">
                                                Description
                                            </label>
                                        </div>
                                        <div class="border-t border-base-20 mt-4 pt-6 min-h-[220]">
                                            <Editor :note="formData.description" class="" @save-note="saveNote"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="max-w-[352px] w-full">
                                    <!-- field  -->
                                    <div class="">
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Featured Image</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg/>
                                            </span>
                                        </div>
                                        <div class="mt-1">
                                            <div
                                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                            >
                                                    <span
                                                        class="inline-block text-center text-primary-100"
                                                    >
                                                        <UploadSvg/>
                                                    </span>
                                                <p class="text-sm">
                                                        <span
                                                            @click="toggleImageModalDestination"
                                                            class="font-semibold text-primary-100"
                                                        >Open Image Gallery</span>
                                                </p>
                                            </div>
                                        </div>

                                        <div
                                            class="grid tablet-md:grid-cols-4 mt-4 gap-2"
                                        >
                                            <div
                                                v-if="selectedImage"
                                                class="w-[82px] h-[82px] mx-auto relative w-full"
                                            >
                                                <img
                                                    class="rounded-full w-full h-full object-cover"
                                                    :src="selectedImage.path"
                                                />
                                                <button
                                                    type="button"
                                                    @click="removeSelectedImage"
                                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                >
                                                    <DeleteSvg/>
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="border-b border-base-20 my-8"></div>

                            <div class="flex gap-4">
                                <Button type="submit" @click="isDestinationDraft = false" class="py-[7px] px-6">
                                    Add
                                </Button>

                                <router-link
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                    :to="{
                                        name: 'destination',
                                    }"
                                >
                                    <ButtonOutline
                                        class="py-[7px] px-6"
                                    >
                                        Cancel
                                    </ButtonOutline>
                                </router-link>

                            </div>
                        </form>

                        <Modal
                            v-if="imageModal"
                            title="Add image(s) to gallery"
                            @closeModal="closeModal"
                        >
                            <form @submit.prevent="uploadInGalleryDestination">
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

                                        <template v-if="imageUrls.length > 0">
                                            <ul class="flex flex-wrap gap-4 mt-4 ">
                                                <li v-for="(url, index) in imageUrls" :key="url"
                                                    class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30">
                                                    <img class=" w-full rounded-lg h-full object-cover" :src="url" alt="Preview"
                                                         width="172px" height="172px">
                                                    <button type="button" @click="removeUploadedImageDestination(index)"
                                                            class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                                        <DeleteSvg/>
                                                    </button>
                                                </li>

                                            </ul>
                                        </template>

                                        <span
                                            class="text-alert-red text-sm flex items-start my-2"
                                            v-for="(errors, index, position) in validationErrors.images" :key="index"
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

                                <Button type="submit" classes="py-[7px] px-6 my-2">
                                    Upload Image
                                </Button>
                            </form>
                            <hr>

                            <template v-if="images.length > 0">
                                <ul class="flex flex-wrap gap-4 mt-4 ">
                                <div v-for="(image, key) in images" :key="key">
                                    <input type="radio" :id="image.id" :value="image" v-model="selectedImage"/>
                                    <label :for="image.id">
                                        <img :src="image.path" :alt="key" height="100px" width="100px"/>
                                    </label>
                                </div>
                                </ul>
                            </template>

<!--                            <template v-if="imageUrls.length > 0">
                                <ul class="flex flex-wrap gap-4 mt-4 ">
                                    <li v-for="(url, index) in images" :key="key"
                                        class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30">
                                        <img class=" w-full rounded-lg h-full object-cover" :src="url" alt="Preview"
                                             width="172px" height="172px">
                                        <button type="button" @click="removeUploadedImageIndex(index)"
                                                class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                            <DeleteSvg />
                                        </button>
                                    </li>

                                </ul>
                            </template>-->

                        </Modal>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
