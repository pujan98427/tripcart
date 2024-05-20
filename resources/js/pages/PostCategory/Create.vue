<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Editor from "@/components/Editor.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { createToaster } from "@/toast";
import axios, { AxiosError, AxiosResponse } from "axios";
import { debounce } from "lodash";
import { onMounted, ref, watch, reactive } from "vue";
import { useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Modal from "@/components/Modal.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import useImageModal from "@/composables/useImageModal.js";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import { useAuthStore } from "@/store/useAuthStore.js";
import CrossSvg from "@/svgs/CrossSvg.vue";
const ErrorModal = ref(false);
const imageId = ref(null);
const clickedImage = ref(null);
const authStore = useAuthStore();
const { imageModal, images, toggleImageModal, closeModal, getGalleryImages } =
    useImageModal();
const {
    selectedImage,
    fileInput,
    imageUrls,
    previewImages,
    removeUploadedImage,
    removeSelectedImage,
    uploadInGallery,
} = useGalleryFunctions();

const toast = createToaster();
const router = useRouter();
const parentPostCategories = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const isDraft = ref(false);

interface FormDataInterface {
    title: string;
    status: boolean;
    slug: string;
    parent_id?: string | number | null;
    description: string;
}

interface ValidationErrorsInterface {
    title: Array<string>;
    status: Array<string>;
    description: Array<string>;
    slug: Array<string>;
    images: Array<string>;
}

const formData = ref<FormDataInterface>({
    title: "",
    status: true,
    slug: "",
    parent_id: "",
    description: "",
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    status: [],
    description: [],
    slug: [],
    images: [],
});

onMounted(() => {
    fetchParentPostCategories();
    fetchSeo();
    getGalleryImages();
});

const generateSlug = (name) => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "");
};

watch(
    () => formData.value.title,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

watch(
    () => formData.value.slug,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchParentPostCategories = () => {
    axios
        .get("/api/v1/post-category/get-parent-post-categories")
        .then((response: AxiosResponse) => {
            parentPostCategories.value =
                response.data.data.parentPostCategories;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};
const createPostCategory = (): void => {
    const form = new FormData();
    form.append("title", formData.value.title);
    form.append("slug", formData.value.slug);
    form.append("description", JSON.stringify(formData.value.description));
    form.append("status", isDraft.value ? "0" : "1");
    form.append("parent_id", formData.value.parent_id.id ?? "");
    form.append("gallery_id", selectedImage.value?.id ?? "");

    axios({
        method: "POST",
        url: "/api/v1/post-categories",
        data: form,
    })
        .then((response: AxiosResponse) => {
            toast.success("Created successfully");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        });
};

const fetchSeo = (): void => {
    axios
        .get("/api/v1/get-seo")
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {});
};

/**
 * Destination image handling
 */
const originalImageId = ref(null);

const removeImageFromGallery = (id): void => {
    if (originalImageId.value && originalImageId.value == id) {
        axios
            .post(`/api/v1/delete-post-category-image`, {
                image_id: id,
                slug: routeSlug.value,
            })
            .then((response: AxiosResponse) => {
                originalImageId.value = "";
                toast.success("Deleted successfully");
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error("Unable to delete image");
            });
    }
    removeSelectedImage();
    validationErrors.value.images = [];
};

const uploadInGalleryCategory = (): void => {
    uploadInGallery()
        .then((response) => {
            galleryDirective.selectedOption = "library";
            getGalleryImages();
            validationErrors.value.images = [];
            toast.success("Image uploaded successfully");
        })
        .catch((error) => {
            validationErrors.value.images = error.response.data.errors;
            ErrorModal.value = true;
            toast.error("Unable to upload images");
        });
};

const removeUploadedImagePostCategory = (index): void => {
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
};

const saveNote = (note) => {
    formData.value.description = note;
};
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

const updateSlug = (slug) => {
    formData.value.slug = generateSlug(slug);
};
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

function handleTabChange(event) {
    galleryDirective.selectedOption = event.target.value;
}

function closeFeaturedImageModal() {
    validationErrors.value = [];
    clickedImage.value = null;
    galleryDirective.attachmentDetail = false;
    closeModal();
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="text-left">
                        <form @submit.prevent="createPostCategory">
                            <div>
                                <div
                                    class="flex items-center justify-between gap-4"
                                >
                                    <input
                                        v-model="formData.title"
                                        autofocus
                                        class="text-2xl openInput text-base-100 font-medium p-1 w-full"
                                        placeholder="Post Category"
                                        type="text"
                                    />
                                    <button
                                        class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[6px]"
                                        @click.prevent="toggleSeoModal"
                                    >
                                        <span>
                                            <RankSvg />
                                        </span>
                                        SEO
                                    </button>
                                </div>
                                <ValidationError
                                    :errors="validationErrors.title"
                                />
                            </div>
                            <div class="border-b border-base-20 pt-4"></div>
                            <div
                                class="flex items-center justify-between gap-4"
                            >
                                <div class="space-y-6 flex-1">
                                    <div
                                        class="flex flex-col mt-6 tablet-md:flex-row gap-4 w-full"
                                    >
                                        <div
                                            class="basis-[248px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
                                                >URL</label
                                            >
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center">
                                                <Input
                                                    type="url"
                                                    class="text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                    :value="`${
                                                        authStore.user
                                                            .agency_domain
                                                    }/${
                                                        seoData.post_category ??
                                                        ''
                                                    }/`"
                                                    readonly
                                                />
                                                <Input
                                                    type="text"
                                                    class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                                    :value="`${formData.slug}/`"
                                                    @change="
                                                        updateSlug(
                                                            $event.target.value,
                                                        )
                                                    "
                                                />
                                                <a
                                                    class="inline-block text-base-50 hover:text-primary-100 ml-1.5 cursor-pointer"
                                                    :href="`${
                                                        authStore.user
                                                            .agency_domain
                                                    }/${
                                                        seoData.post_category ??
                                                        ''
                                                    }/${formData.slug}/`"
                                                    target="_blank"
                                                >
                                                    <PreviewSvg />
                                                </a>
                                            </div>

                                            <div>
                                                <ValidationError
                                                    :errors="
                                                        validationErrors.slug
                                                    "
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="">
                                        <div
                                            class="flex flex-col tablet-md:flex-row gap-4"
                                            v-if="
                                                parentPostCategories.length > 0
                                            "
                                        >
                                            <div
                                                class="basis-[248px] inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    for="email_address"
                                                    class="text-sm font-semibold text-base-100"
                                                >
                                                    Select Parent
                                                </label>
                                            </div>
                                            <div
                                                class="flex items-center gap-1.5 flex-1"
                                            >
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
                                                    ) in parentPostCategories"
                                                    :key="index"
                                                    class="py-2"
                                                >
                                                    {{ destination.name }}
                                                </option>
                                            </select> -->
                                                <v-select
                                                    class="w-full text-sm"
                                                    v-model="formData.parent_id"
                                                    :options="
                                                        parentPostCategories
                                                    "
                                                    clearable
                                                    selectOnTab
                                                    placeholder="Select Parent Post Category"
                                                >
                                                    <template v-slot:no-options>
                                                        <span></span>
                                                    </template>
                                                </v-select>
                                            </div>
                                        </div>

                                        <div class="">
                                            <div
                                                class="inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    for="email_address"
                                                    class="text-sm font-semibold text-base-100"
                                                >
                                                    Description
                                                </label>
                                            </div>
                                            <div
                                                class="border-t border-base-20 mt-4 pt-6 min-h-[220]"
                                            >
                                                <Editor
                                                    :note="formData.description"
                                                    class=""
                                                    @save-note="saveNote"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="border-b border-base-20 my-8"
                                    ></div>

                                    <div class="flex gap-4">
                                        <Button
                                            type="submit"
                                            @click="isDraft = false"
                                            class="py-[7px] px-6"
                                        >
                                            Add
                                        </Button>

                                        <router-link
                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                            :to="{
                                                name: 'post-category',
                                            }"
                                        >
                                            <ButtonOutline
                                                class="py-[7px] px-6"
                                            >
                                                Cancel
                                            </ButtonOutline>
                                        </router-link>
                                    </div>
                                </div>
                                <div class="max-w-[352px] w-full">
                                    <!-- field  -->
                                    <div class="">
                                        <div
                                            class="inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
                                            >
                                                Featured Image</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="mt-1" v-if="!selectedImage">
                                            <div
                                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                                @click="
                                                    toggleImageModalDestination(
                                                        null,
                                                    )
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
                                                        >Open Image
                                                        Gallery</span
                                                    >
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-2">
                                            <div
                                                v-if="selectedImage"
                                                class="group mx-auto relative max-h-[198px] rounded-md overflow-hidden"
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
                                                    class="py-[7px] px-6"
                                                    @click="
                                                        toggleImageModalDestination(
                                                            null,
                                                        )
                                                    "
                                                >
                                                    Replace
                                                </Button>

                                                <button
                                                    class="group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded border text-alert-red border-base-30 font-medium transition-all hover:bg-alert-red hover:text-white hover:border-alert-red py-[7px] px-6"
                                                    type="button"
                                                    @click="
                                                        removeImageFromGallery(
                                                            selectedImage.id,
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
                                @closeModal="closeFeaturedImageModal"
                            >
                                <div class="flex mt-6">
                                    <span class="">
                                        <input
                                            id="galleryLibrary"
                                            v-model="
                                                galleryDirective.selectedOption
                                            "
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
                                            v-model="
                                                galleryDirective.selectedOption
                                            "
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
                                    v-if="
                                        galleryDirective.selectedOption ===
                                        'library'
                                    "
                                >
                                    <template v-if="images.length > 0">
                                        <div class="flex gap-6">
                                            <div class="flex-1">
                                                <ul
                                                    class="flex flex-wrap gap-4"
                                                >
                                                    <li
                                                        v-for="(
                                                            image, key
                                                        ) in images"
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
                                                                toggleAttachmentDetail(
                                                                    image,
                                                                )
                                                            "
                                                        >
                                                            <div
                                                                class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                                            >
                                                                <input
                                                                    name="destinationImage"
                                                                    :id="
                                                                        image.id
                                                                    "
                                                                    :value="
                                                                        image
                                                                    "
                                                                    v-model="
                                                                        clickedImage
                                                                    "
                                                                    class="peer hidden"
                                                                    type="radio"
                                                                />
                                                                <label
                                                                    :for="
                                                                        image.id
                                                                    "
                                                                    class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                                                    :class="
                                                                        clickedImage ==
                                                                        image.id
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
                                                                            :src="
                                                                                image.path
                                                                            "
                                                                            :alt="
                                                                                index +
                                                                                'image'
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
                                                        <h4
                                                            class="text-lg text-base-90"
                                                        >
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
                                                    <div
                                                        class="my-4 border-base-30 border-b"
                                                    ></div>
                                                    <div class="space-y-3">
                                                        <div
                                                            class="flex text-sm justify-between gap-3"
                                                        >
                                                            <label
                                                                class="basis-[102px]"
                                                                >File
                                                                name:</label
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
                                                            <label
                                                                class="basis-[102px]"
                                                                >File
                                                                size:</label
                                                            >
                                                            <strong
                                                                class="flex-1 text-right"
                                                            >
                                                                {{
                                                                    galleryFormData.size
                                                                }}
                                                            </strong>
                                                        </div>
                                                        <div
                                                            class="flex text-sm justify-between gap-3"
                                                        >
                                                            <label
                                                                class="basis-[102px]"
                                                                >Uploaded
                                                                on:</label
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
                                                            <label
                                                                class="basis-[102px]"
                                                                >Dimensions:</label
                                                            >
                                                            <strong
                                                                class="flex-1 text-right"
                                                                v-if="
                                                                    galleryFormData.width &&
                                                                    galleryFormData.height
                                                                "
                                                            >
                                                                {{
                                                                    galleryFormData.width
                                                                }}x
                                                                {{
                                                                    galleryFormData.height
                                                                }}
                                                            </strong>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="my-6 border-base-30 border-b"
                                                    ></div>
                                                    <form
                                                        @submit.prevent="
                                                            updateImageInfo
                                                        "
                                                    >
                                                        <div class="">
                                                            <div
                                                                class="space-y-4"
                                                            >
                                                                <div class="">
                                                                    <label
                                                                        for="title"
                                                                        class="text-sm font-medium text-base-100"
                                                                        >File
                                                                        Name</label
                                                                    >
                                                                    <Input
                                                                        type="text"
                                                                        placeholder="Enter Image Alt Text"
                                                                        class="w-full mt-1.5"
                                                                        v-model="
                                                                            galleryFormData.title
                                                                        "
                                                                    />
                                                                    <ValidationError
                                                                        :errors="
                                                                            validationErrors.title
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
                                                                    <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.title
                                                            "
                                                        /> -->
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
                                                                <div
                                                                    class="text-right"
                                                                >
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
                                    v-if="
                                        galleryDirective.selectedOption ===
                                        'upload'
                                    "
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
                                                            <p
                                                                class="text-sm mt-3"
                                                            >
                                                                <span
                                                                    class="font-semibold text-primary-100"
                                                                    >Click to
                                                                    upload</span
                                                                >
                                                                or drag and drop
                                                            </p>
                                                            <p
                                                                class="text-xs mt-1"
                                                            >
                                                                PNG, JPG, Max
                                                                upload size 2MB.
                                                            </p>
                                                        </div>
                                                    </label>
                                                </div>
                                                <template
                                                    v-if="imageUrls.length > 0"
                                                >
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
                                                                        removeUploadedImageDestination(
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
                                    class="fixed w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16"
                                    v-if="
                                        galleryDirective.selectedOption ===
                                        'library'
                                    "
                                >
                                    <Button
                                        classes="py-[7px] px-6 inline-flex"
                                        @click="
                                            selectThisImage(galleryFormData)
                                        "
                                        >Insert
                                    </Button>
                                </div>
                                <div
                                    class="fixed w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16"
                                    v-if="
                                        galleryDirective.selectedOption ===
                                            'upload' && imageUrls.length > 0
                                    "
                                >
                                    <Button
                                        classes="py-[7px] px-6 "
                                        type="submit"
                                        @click="uploadInGalleryCategory"
                                    >
                                        Insert
                                    </Button>
                                </div>
                            </Modal>
                        </transition>
                        <template
                            v-for="(
                                errors, index, position
                            ) in validationErrors.images"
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
                        </template>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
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
