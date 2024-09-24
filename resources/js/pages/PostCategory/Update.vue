<script lang="ts" setup>
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { useAuthStore } from "@/store/useAuthStore";
import RankSvg from "@/svgs/RankSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { computed, onMounted, onUnmounted, ref, watch } from "vue";
import { useRoute } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { useEventBus } from "@/eventBus";
const { emitEvent, onEvent, offEvent } = useEventBus();

import {
    deletePostCategoryImage,
    getParentPostCategory,
    getSinglePostCategory,
    updatePostCategoryData,
} from "@/services/post";
import { getSeoData } from "@/services/seo";
import { ToolTip } from "@/pages/Editor/helpers/editorAsideSvgImporter";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { Image } from "@/services/gallery/types";
import { useAccountStore } from "@/store/account.store";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import PreviewLink from "@/components/PreviewLink.vue";
import SeoAnalyzer from "../PageSeoSetting/SeoAnalyzer.vue";

const ErrorModal = ref(false);
const authStore = useAuthStore();
const toast = createToaster();
const seoSnippets = ref(false);
const route = useRoute();
const accountStore = useAccountStore();
const routeSlug = ref(null);
const parentCategories = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const loaded = ref(false);
const isPostCategoryDraft = ref(false);
const isParentPostCategory = ref(false);
const originalImageId = ref(null);
const selectedImage = ref(null);
const submitting = ref(false);

let seoSelectedImage = ref({
    facebook: null,
    twitter: null,
});
let seoSocialType = ref(null);

interface FormDataInterface {
    id: number;
    title: string;
    slug: string;
    status: boolean;
    parent_id?: string | number | null;
    description: string;
}

interface ValidationErrorsInterface {
    title: Array<string>;
    status: Array<string>;
    slug: Array<string>;
    description: Array<string>;
    images: Array<string>;
    parent_id: Array<string>;
}

const formData = ref<FormDataInterface>({
    id: null,
    title: "",
    slug: "",
    status: true,
    parent_id: "",
    description: "",
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    status: [],
    slug: [],
    description: [],
    images: [],
    parent_id: [],
});

onMounted(() => {
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
    routeSlug.value = route.params.slug;
    fetchParentPostCategory();
    fetchSinglePostCategory();
    fetchSeo();
});

onUnmounted(() => {
    offEvent("removeSeoSelectedImage");
});

const removeSelectedImage = () => {
    selectedImage.value = null;
};

const generateSlug = (name): string => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "")
        .replace(/-{2,}/g, "-");
};

watch(
    () => formData.value.slug,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchParentPostCategory = async (): void => {
    try {
        const response = await getParentPostCategory();
        parentCategories.value = response.data.data.parentPostCategories.filter(
            (item) => item.slug !== routeSlug.value,
        );
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const fetchSinglePostCategory = async (): void => {
    try {
        const response = await getSinglePostCategory(routeSlug.value);
        formData.value = response.data.data.postCategory;
        isParentPostCategory.value =
            response.data.data.postCategory.parent_id == null;
        if (response.data.data.postCategory.image_id) {
            const imageId = response.data.data.postCategory.image_id;
            selectedImage.value = {
                id: imageId,
                path: response.data.data.postCategory.image,
            };
            originalImageId.value = imageId;
        }
        loaded.value = true;
    } catch (e) {
        toast.error("Unable to fetch data");
    }
};
const updatePostCategory = async (): void => {
    try {
        submitting.value = true;
        const form = new FormData();
        form.append("_method", "PUT");
        form.append("title", formData.value.title);
        form.append("slug", formData.value.slug);
        form.append("description", JSON.stringify(formData.value.description));
        form.append("stats", isPostCategoryDraft.value ? "0" : "1");
        form.append("parent_id", formData.value.parent_id ?? "");
        form.append("gallery_id", selectedImage.value?.id ?? "");

        if (
            originalImageId.value &&
            originalImageId.value != selectedImage.value?.id
        ) {
            form.append("previous_image_id", originalImageId.value ?? "");
        }

        const response = await updatePostCategoryData(routeSlug.value, form);
        fetchSinglePostCategory();
        validationErrors.value = {
            title: [],
            status: [],
            slug: [],
            description: [],
            images: [],
            parent_id: [],
        };
        toast.success("Updated successfully");
        routeSlug.value = formData.value.slug;
    } catch (error) {
        validationErrors.value = error.response.data.errors;
    } finally {
        submitting.value = false;
    }
};

const fetchSeo = async (): void => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    } catch (error) {
        console.log(error.message);
    }
};

const removeImageFromGallery = async (id): void => {
    if (originalImageId.value && originalImageId.value == id) {
        try {
            const response = await deletePostCategoryImage({
                image_id: id,
                slug: routeSlug.value,
            });
            originalImageId.value = "";
            toast.success("Deleted successfully");
        } catch (e) {
            toast.error("Unable to delete image");
        }
    }
    removeSelectedImage();
    validationErrors.value.images = [];
};

const saveNote = (note) => {
    formData.value.description = note;
};

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}

function selectThisImage(image, socialType: string = null) {
    seoSocialType.value = socialType;

    if (seoSocialType.value) {
        seoSelectedImage.value[seoSocialType.value] = image;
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
function handleSeoModal() {
    seoSnippets.value = !seoSnippets.value;
}
function closeSeoAnalyzer() {
    destinationSeo.value = !destinationSeo.value;
}
function CategoryTitle(text) {
    formData.value.title = text;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    seoSnippets.value = false;
    seoSocialType.value = null;
}

const updateSlug = (slug) => {
    formData.value.slug = generateSlug(slug);
};
const previewUrl = computed(() => {
    if (formData.value.parent_slug) {
        return `${authStore.user.agency_domain}/${seoData.value.post_category ?? ""}/${formData.value.parent_slug}/${formData.value.slug}/`;
    } else {
        return `${authStore.user.agency_domain}/${seoData.value.post_category ?? ""}/${formData.value.slug}/`;
    }
});
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <select-file
                ref="categoryImage"
                title="Featured Image"
                @file-selected="selectThisImage"
            />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <div class="">
                        <form
                            class=""
                            v-if="loaded"
                            @submit.prevent="updatePostCategory"
                        >
                            <div>
                                <div
                                    class="flex items-center justify-between gap-4"
                                >
                                    <div class="flex items-center">
                                        <router-link
                                            :to="{ name: 'post-category' }"
                                            class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                                        >
                                            <ArrowLeftSvg />
                                        </router-link>
                                        <h2
                                            class="text-3xl openInput CategoryTitle"
                                            placeholder="Add title"
                                            contenteditable="true"
                                            @input="
                                                CategoryTitle(
                                                    $event.target.innerText,
                                                )
                                            "
                                            autofocus
                                        >
                                            {{ formData.title }}
                                        </h2>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <PreviewLink :url="previewUrl" :darkColor="true"  />

                                        <button
                                            class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
                                            @click.prevent="toggleSeoModal"
                                        >
                                            <span>
                                                <RankSvg />
                                            </span>
                                            SEO
                                        </button>
                                    </div>
                                </div>
                                <ValidationError
                                    :errors="validationErrors.title"
                                />
                            </div>
                            <div class="border-b border-base-20 pt-4"></div>
                            <div class="flex gap-8 mt-6">
                                <div class="space-y-6 flex-1">
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4 w-full"
                                    >
                                        <div
                                            class="basis-[248px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="email_address"
                                                >Slug</label
                                            >
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                :value="`${formData.slug}`"
                                                @change="
                                                    updateSlug(
                                                        $event.target.value,
                                                    )
                                                "
                                                placeholder="url "
                                                class=" "
                                                type="text"
                                            />
                                            <div>
                                                <ValidationError
                                                    :errors="
                                                        validationErrors.slug
                                                    "
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <div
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
                                        <div class="flex-1">
                                            <v-select
                                                :disabled="
                                                    formData.children.length
                                                "
                                                v-model="formData.parent_id"
                                                :options="parentCategories"
                                                class="w-full text-sm"
                                                clearable
                                                selectOnTab
                                                :placeholder="
                                                    formData.children.length
                                                        ? 'Parent Category'
                                                        : 'Select Parent Destination'
                                                "
                                                :reduce="
                                                    (parent_category) =>
                                                        parent_category.id
                                                "
                                            >
                                                <template v-slot:no-options>
                                                    <span></span>
                                                </template>
                                            </v-select>
                                            <ValidationError
                                                :errors="
                                                    validationErrors.parent_id
                                                "
                                            />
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
                                            <Editor
                                                :note="formData.description"
                                                @save-note="saveNote"
                                            />
                                        </div>
                                    </div>

                                    <div
                                        class="border-b border-base-20 my-8"
                                    ></div>

                                    <div class="flex gap-4">
                                        <Button
                                            class="py-2.5 px-6 inline-flex"
                                            type="submit"
                                            @click="isPostCategoryDraft = false"
                                        >
                                            <spinner-svg1
                                                v-if="submitting"
                                                class="mt-0.5 mr-1"
                                            />Update
                                        </Button>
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
                                                class="inline-block group text-base-50 relative"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="max-w-[200px!important]"
                                                    :centerMode="true"
                                                    >Recommended image size
                                                    1920px x 350px</ToolTip
                                                >
                                            </span>
                                        </div>
                                        <div class="mt-1" v-if="!selectedImage">
                                            <div
                                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                                @click.prevent="
                                                    $refs.categoryImage.openDialog()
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
                                                class="group mx-auto relative h-[198px] rounded-lg overflow-hidden"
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
                                                    @click.prevent="
                                                        $refs.categoryImage.openDialog()
                                                    "
                                                >
                                                    Replace
                                                </Button>

                                                <Button
                                                    :danger="true"
                                                    type="button"
                                                    @click="
                                                        removeImageFromGallery(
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
                        </form>
                    </div>
                    <transition
                    enter-active-class="transition ease-out duration-300"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-300"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-300"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <div
                        class="fixed top-[58px] bottom-0 right-0
                         left-0   w-auto z-[99998]"
                         v-if="destinationSeo"

                    >
                        <div
                            class="w-[280px] overflow-y-auto bg-white ml-auto h-full border-l border-base-30 pb-8"
                        >
                            <SeoAnalyzer
                                @handleSeoModal="handleSeoModal"
                                @closeSeoAnalyzer="closeSeoAnalyzer"
                            />
                        </div>
                    </div>
                </transition>
                    <PageSeoSetting
                        v-if="seoSnippets"
                        :description="formData.description"
                        :page-id="formData.id"
                        :agency-id="accountStore.companyProfile.id"
                        :seoSelectedImage="seoSelectedImage"
                        :slug="formData.slug"
                        :title="formData.title"
                        :url="`${authStore.user.agency_domain}/${formData.slug}/`"
                        page-type="post_category"
                        style="z-index: 9999"
                        @closeModal="closeSeoModal"
                        @openSeoGallery="
                            (socialType) =>
                                $refs.categoryImage.openDialog(socialType)
                        "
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
