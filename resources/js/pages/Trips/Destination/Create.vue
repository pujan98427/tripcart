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
import LinkSvg from "@/svgs/LinkSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { createToaster } from "@/toast";
import axios, { AxiosError, AxiosResponse } from "axios";
import { debounce } from "lodash";
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Modal from "@/components/Modal.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import useImageModal from "@/composables/useImageModal.js";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import { useAuthStore } from "@/store/useAuthStore.js";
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
    name: "",
    is_active: true,
    slug: "",
    parent_id: "",
    description: "",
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
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "");
};

watch(
    () => formData.value.name,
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

const fetchParentDestinations = () => {
    axios
        .get("/api/v1/trip/get-parent-destinations")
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
    form.append("name", formData.value.name);
    form.append("slug", formData.value.slug);
    form.append("description", JSON.stringify(formData.value.description));
    form.append("is_active", isDestinationDraft.value ? "0" : "1");
    form.append("parent_id", formData.value.parent_id.label ?? "");
    form.append("gallery_id", selectedImage.value?.id ?? "");

    axios({
        method: "POST",
        url: "/api/v1/trip/destinations",
        data: form,
    })
        .then((response: AxiosResponse) => {
            toast.success("Created successfully");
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

const uploadInGalleryDestination = (): void => {
    uploadInGallery()
        .then((response) => {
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
};

const saveNote = (note) => {
    formData.value.description = note;
};
function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}
function selectThisImage(image) {
    selectedImage.value = image;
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
                    <div class="text-left">
                        <form @submit.prevent="createDestination">
                            <div>
                                <input
                                    type="text"
                                    class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                                    placeholder="Destination Name"
                                    v-model="formData.name"
                                    autofocus
                                />
                                <ValidationError
                                    :errors="validationErrors.name"
                                />
                            </div>
                            <div class="border-b border-base-20 pt-4"></div>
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
                                                authStore.user.agency_domain
                                            }/${seoData.destination ?? ''}/`"
                                            readonly
                                        />
                                        <Input
                                            type="text"
                                            class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            :value="`${formData.slug}/`"
                                            @change="updateSlug($event.target.value)"
                                        />
                                        <a
                                            class="inline-block text-base-50 hover:text-primary-100 ml-1.5 cursor-pointer"
                                            :href="`${
                                                authStore.user.agency_domain
                                            }/${seoData.destination ?? ''}/${
                                                formData.slug
                                            }/`"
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
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                        v-if="parentDestinations.length > 0"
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
                                                    ) in parentDestinations"
                                                    :key="index"
                                                    class="py-2"
                                                >
                                                    {{ destination.name }}
                                                </option>
                                            </select> -->
                                            <v-select
                                                class="w-full"
                                                v-model="formData.parent_id"
                                                :options="parentDestinations"
                                                clearable
                                                selectOnTab
                                                placeholder="Select Parent Destination"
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
                                        <div class="mt-1">
                                            <div
                                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                                @click="
                                                    toggleImageModalDestination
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
                                                class="w-[82px] h-[58px] group mx-auto relative"
                                            >
                                                <img
                                                    class="rounded-md w-full h-full object-cover"
                                                    :src="selectedImage.path"
                                                />
                                                <button
                                                    type="button"
                                                    @click="removeSelectedImage"
                                                    class="bg-white absolute group-hover:opacity-100 opacity-0 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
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
                                    type="submit"
                                    @click="isDestinationDraft = false"
                                    class="py-[7px] px-6"
                                >
                                    Add
                                </Button>

                                <router-link
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                    :to="{
                                        name: 'destination',
                                    }"
                                >
                                    <ButtonOutline class="py-[7px] px-6">
                                        Cancel
                                    </ButtonOutline>
                                </router-link>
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
                                                    class="flex-[0_0_165px] h-full w-full p-2 cursor-pointer rounded-xl border border-base-30"
                                                >
                                                    <div
                                                        class="relative bg-base-20 rounded-lg"
                                                    >
                                                        <button
                                                            type="button"
                                                            @click="
                                                                removeUploadedImageDestination(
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
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            type="radio"
                                                            :id="image.id"
                                                            :value="image"
                                                            v-model="selectedImage"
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
                                                            :alt="index +'image'"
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
