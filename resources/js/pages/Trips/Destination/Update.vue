<script lang="ts" setup>
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Editor from "@/components/Editor.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import ValidationError from "@/components/ValidationError.vue";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { useAuthStore } from "@/store/useAuthStore.js";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import ErrorSvg from "@/svgs/EmailErrorSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import axios, { AxiosError, AxiosResponse } from "axios";
import { debounce } from "lodash";
import { onMounted, ref, computed, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import LinkSvg from "@/svgs/LinkSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import EyeOffSvg from "@/svgs/EyeOffSvg.vue";
import TableLoader from "@/components/TableLoader.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import CheckBox from "@/components/CheckBox.vue";
import RankSvg from "@/svgs/RankSvg.vue";

const ErrorModal = ref(false);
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
const routeSlug = ref(null);
const parentDestinations = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const loaded = ref(false);
const isDestinationDraft = ref(false);
const redirectUrl = import.meta.env.VITE_HOSTING_DOMAIN.slice(8);
const domain = authStore.user.domain;
const isParentDestination = ref(false);
let seoSelectedImage = ref({
    facebook: null,
    twitter: null,
});
let seoSocialType = ref(null);

interface FormDataInterface {
    id: number;
    name: string;
    slug: string;
    is_active: boolean;
    parent_id?: string | number | null;
    description: object;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    is_active: Array<string>;
    slug: Array<string>;
    description: Array<string>;
    images: Array<string>;
}

const formData = ref<FormDataInterface>({
    id: null,
    name: "",
    slug: "",
    is_active: true,
    parent_id: null,
    description: null,
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    is_active: [],
    slug: [],
    description: [],
    images: [],
});

onMounted(() => {
    routeSlug.value = route.params.slug;
    fetchParentDestinations();
    fetchSingleDestination();
    fetchSeo();
    getGalleryImages();
});

const generateSlug = (name): string => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "");
};

watch(
    () => formData.value.slug,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchParentDestinations = (): void => {
    axios
        .get("/api/v1/trip/get-parent-destinations")
        .then((response: AxiosResponse) => {
            parentDestinations.value = response.data.data.destinations.map(
                (_destination) => _destination.label,
            );
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const fetchSingleDestination = (): void => {
    loaded.value = false;
    axios
        .get(`/api/v1/trip/destinations/${routeSlug.value}`)
        .then((response: AxiosResponse) => {
            loaded.value = true;
            formData.value = response.data.data.destination;
            isParentDestination.value =
                response.data.data.destination.parent_id == null ? true : false;
            if (response.data.data.destination.image_id) {
                const imageId = response.data.data.destination.image_id;
                selectedImage.value = {
                    id: imageId,
                    path: response.data.data.destination.image,
                };
                originalImageId.value = imageId;
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error("Unable to fetch data");
        });
};
const updateDestination = (): void => {
    const form = new FormData();
    form.append("_method", "PUT");
    form.append("name", formData.value.name);
    form.append("slug", formData.value.slug);
    form.append("description", JSON.stringify(formData.value.description));
    form.append("is_active", isDestinationDraft.value ? "0" : "1");
    form.append("parent_id", formData.value.parent_id ?? "");
    form.append("gallery_id", selectedImage.value?.id ?? "");

    if (
        originalImageId.value &&
        originalImageId.value != selectedImage.value?.id
    ) {
        form.append("previous_image_id", originalImageId.value ?? "");
    }

    axios({
        method: "POST",
        url: `/api/v1/trip/destinations/${routeSlug.value}`,
        data: form,
    })
        .then((response: AxiosResponse) => {
            toast.success("Updated successfully");
            router.push({ name: "destination" });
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
            .post(`/api/v1/trip/delete-destination-image`, {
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

const removeUploadedImageDestination = (index): void => {
    removeSelectedImage();
    removeUploadedImage(index);
    validationErrors.value.images = [];
};

const uploadInGalleryDestination = (): void => {
    uploadInGallery()
        .then((response) => {
            getGalleryImages();
            toast.success("Image uploaded successfully");
        })
        .catch((error) => {
            validationErrors.value.images = error.response.data.errors;
            ErrorModal.value = true;
            toast.error("Unable to upload images");
        });
};

/**
 * Modal functions
 */

const toggleImageModalDestination = (socialType): void => {
    seoSocialType = socialType;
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

function selectThisImage(image, socialType = null) {
    seoSocialType = socialType;

    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        selectedImage.value = image;
    }
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

const destinationSeo = ref(false);

function toggleSeoModal() {
    destinationSeo.value = !destinationSeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    destinationSeo.value = false;
    seoSocialType = null;
}

const updateSlug = (slug) => {
    formData.value.slug = generateSlug(slug);
}

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="">
                        <div class="text-right mb-4">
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
                        <form
                            class=""
                            v-if="loaded"
                            @submit.prevent="updateDestination"
                        >
                            <div>
                                <input
                                    v-model="formData.name"
                                    autofocus
                                    class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                                    placeholder="Destination Name"
                                    type="text"
                                />
                                <ValidationError
                                    :errors="validationErrors.name"
                                />
                            </div>
                            <div class="border-b border-base-20 pt-4"></div>
                            <div
                                class="flex flex-col tablet-md:flex-row gap-4 w-full mt-6"
                            >
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                        for="email_address"
                                        >URL</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center">
                                        <Input
                                            :value="`${
                                                authStore.user.agency_domain
                                            }/${seoData.destination ?? ''}/`"
                                            class="text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                            readonly
                                            type="url"
                                        />

                                        <Input
                                            :value="`${formData.slug}/`"
                                            @change="updateSlug($event.target.value)"
                                            class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            type="text"
                                        />
                                        <a
                                            :href="`${
                                                authStore.user.agency_domain
                                            }/${seoData.destination ?? ''}/${
                                                formData.slug
                                            }/`"
                                            class="inline-block text-base-50 hover:text-primary-100 ml-1.5 cursor-pointer"
                                            target="_blank"
                                        >
                                            <LinkSvg />
                                        </a>
                                    </div>
                                    <div>
                                        <ValidationError
                                            :errors="validationErrors.slug"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div class="flex gap-8 mt-6">
                                <div class="space-y-6 flex-1">
                                    <div
                                        v-if="!isParentDestination"
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[248px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="email_address"
                                            >
                                                Select Parent
                                            </label>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <v-select
                                                v-model="formData.parent_id"
                                                :options="parentDestinations"
                                                class="w-full"
                                                clearable
                                                placeholder="Select Parent Destination"
                                                selectOnTab
                                            >
                                                <template v-slot:no-options>
                                                    <span></span>
                                                </template>
                                            </v-select>
                                        </div>
                                    </div>

                                    <div class="">
                                        <div
                                            class="basis-[248px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="email_address"
                                            >
                                                Description
                                            </label>
                                        </div>
                                        <div
                                            class="border-t border-base-20 mt-4 pt-6"
                                        >
                                            <!--                                            <Editor class="" />-->
                                            <Editor
                                                :note="formData.description"
                                                @save-note="saveNote"
                                            />
                                            <!--                                             // TODO: to be updated-->
                                        </div>
                                    </div>
                                </div>
                                <div class="max-w-[352px] w-full">
                                    <div class="">
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="email_address"
                                            >
                                                Featured Image</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div class="mt-1">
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

                                        <div
                                            class="grid tablet-md:grid-cols-4 mt-4 gap-2"
                                        >
                                            <div
                                                v-if="selectedImage"
                                                class="w-[82px] group h-[58px] mx-auto relative"
                                            >
                                                <img
                                                    :src="selectedImage.path"
                                                    class="rounded-md w-full h-full object-cover"
                                                />
                                                <button
                                                    class="bg-white group-hover:opacity-100 opacity-0 absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                    type="button"
                                                    @click="
                                                        removeImageFromGallery(
                                                            selectedImage.id,
                                                        )
                                                    "
                                                >
                                                    <DeleteSvg />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-b border-base-20 my-8"></div>

                            <div class="flex gap-4">
                                <Button
                                    class="py-[7px] px-6"
                                    type="submit"
                                    @click="isDestinationDraft = false"
                                >
                                    Update
                                </Button>

                                <router-link
                                    :to="{
                                        name: 'destination',
                                    }"
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                >
                                    <ButtonOutline class="py-[7px] px-6">
                                        Cancel
                                    </ButtonOutline>
                                </router-link>
                            </div>
                        </form>
                    </div>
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
                        <form @submit.prevent="uploadInGalleryDestination">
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
                                                <p class="text-sm mt-3">
                                                    <span
                                                        class="font-semibold text-primary-100"
                                                        >Click to upload</span
                                                    >
                                                    or drag and drop
                                                </p>
                                                <p class="text-xs mt-1">
                                                    PNG, JPG, Max upload size
                                                    2MB.
                                                </p>
                                            </div>
                                        </label>
                                    </div>
                                    <template v-if="imageUrls.length > 0">
                                        <ul class="flex flex-wrap gap-4 mt-4">
                                            <li
                                                v-for="(
                                                    url, index
                                                ) in imageUrls"
                                                :key="url"
                                                class="flex-[0_0_165px] h-full w-full p-2 cursor-pointer rounded-xl border border-base-30"
                                            >
                                                <div
                                                    class="relative bg-base-20 rounded-lg"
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
                                v-if="imageUrls.length > 0"
                                classes="py-[7px] px-6 mt-6"
                                type="submit"
                            >
                                Upload Image
                            </Button>
                            <div
                                v-if="imageUrls.length > 0"
                                class="border-t border-base-30 my-10"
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
                                        @click="
                                            selectThisImage(
                                                image,
                                                seoSocialType,
                                            )
                                        "
                                    >
                                        <div
                                            class="absolute -top-[18px] -right-[18px] z-10"
                                        >
                                            <span class="flex items-center">
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        v-if="seoSocialType"
                                                        :id="image.id"
                                                        v-model="
                                                            seoSelectedImage[
                                                                seoSocialType
                                                            ]
                                                        "
                                                        :value="image"
                                                        class="openInput hidden simple-checkbox1"
                                                        type="radio"
                                                    />

                                                    <input
                                                        v-else
                                                        :id="image.id"
                                                        v-model="selectedImage"
                                                        :value="image"
                                                        class="openInput hidden simple-checkbox1"
                                                        type="radio"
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
                                                        :alt="'image' + index"
                                                        :src="image.path"
                                                        class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </template>
                    </Modal>
                    </transition>
                    <template
                        v-for="(
                            errors, index, position
                        ) in validationErrors.images"
                    >
                    <transition enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95">
                        <Modal
                            v-if="ErrorModal"
                            :max-width="'max-w-[444px]'"
                            :maxHeight="'max-h-auto'"
                            title=""
                            @closeModal="closeModal2"
                        >
                            <div class="text-center">
                                <span
                                    class="inline-block p-2.5 rounded-full text-red-500 bg-red-200 pulse-alert shadow-[0_0_8px_8px_#fee2e2]"
                                >
                                    <DeleteAlertSvg />
                                </span>
                                <ul class="mt-6 space-y-3 inline-block">
                                    <li
                                        v-for="error in errors"
                                        :key="error"
                                        class=""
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

                    <PageSeoSetting
                        v-if="destinationSeo"
                        :description="formData.description"
                        :page-id="formData.id"
                        :seoSelectedImage="seoSelectedImage"
                        :slug="formData.slug"
                        :title="formData.name"
                        :url="`${
                            authStore.user.agency_domain
                        }/${
                            formData.slug
                        }/`"
                        page-type="destination"
                        style="z-index: 9999"
                        @closeModal="closeSeoModal"
                        @openSeoGallery="toggleImageModalDestination"
                        @removeSeoSelectedImage="removeSeoSelectedImage"
                        @selectSeoImage="selectThisImage"
                    />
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
