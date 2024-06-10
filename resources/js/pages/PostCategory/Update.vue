<script lang="ts" setup>
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { useAuthStore } from "@/store/useAuthStore";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { onMounted, reactive, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";

import CrossSvg from "@/svgs/CrossSvg.vue";
import Api from "@/services/Api.ts";
import {
    deletePostCategoryImage,
    getParentPostCategory,
    getSinglePostCategory,
    updatePostCategoryData
} from "@/services/post";
import { getSeoData } from "@/services/seo";
import { ToolTip } from "@/pages/Editor/helpers/editorAsideSvgImporter.ts";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";

const ErrorModal = ref(false);
const authStore = useAuthStore();
const toast = createToaster();
const route = useRoute();
const router = useRouter();
const routeSlug = ref(null);
const parentCategories = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const loaded = ref(false);
const isPostCategoryDraft = ref(false);
const isParentPostCategory = ref(false);
const originalImageId = ref(null);
const selectedImage = ref(null);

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
    description: object;
}

interface ValidationErrorsInterface {
    title: Array<string>;
    status: Array<string>;
    slug: Array<string>;
    description: Array<string>;
    images: Array<string>;
}

const formData = ref<FormDataInterface>({
    id: null,
    title: "",
    slug: "",
    status: true,
    parent_id: null,
    description: null,
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    status: [],
    slug: [],
    description: [],
    images: [],
});

onMounted(() => {
    routeSlug.value = route.params.slug;
    fetchParentPostCategory();
    fetchSinglePostCategory();
    fetchSeo();
});

const removeSelectedImage = () => {
    selectedImage.value = null;
};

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

const fetchParentPostCategory = async (): void => {
    try {
        const response = await getParentPostCategory();
        parentCategories.value =
            response.data.data.parentPostCategories.map(
                (_postCategory) => _postCategory.label,
            );
    }catch (error) {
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
    }catch (e) {
        toast.error("Unable to fetch data");
    }
};
const updatePostCategory = async (): void => {
    try {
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
        toast.success("Updated successfully");
        routeSlug.value = formData.value.slug;
    }catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};

const fetchSeo = async (): void => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    }catch (error) {
        console.log(error.message)
    }
};

const removeImageFromGallery = async (id): void => {
    console.log(originalImageId.value, id);
    if (originalImageId.value && originalImageId.value == id) {
        try {
            const response = await deletePostCategoryImage({
                image_id: id,
                slug: routeSlug.value,
            });
            originalImageId.value = "";
            toast.success("Deleted successfully");
        }catch (e) {
            toast.error("Unable to delete image");
        }
        removeSelectedImage();
    }
    validationErrors.value.images = [];
};

const toggleImageModalDestination = (socialType): void => {
    seoSocialType = socialType;
    validationErrors.value.images = [];
};

const saveNote = (note) => {
    formData.value.description = note;
};

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}

const galleryFormData = ref<Image>({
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

function selectThisImage(image, socialType = null) {
    seoSocialType = socialType;

    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        selectedImage.value = image;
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
};
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
const imageId = ref(null);

const updateImageInfo = async () => {
    try {
        const response = await updateImageInfo(imageId.value, galleryFormData.value);
        getGalleryImages();
        toast.success("Image Info updated successfully");
    }catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <select-file ref="categoryImage" title="Featured Image" @file-selected="selectThisImage"/>
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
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
                                    <input
                                        v-model="formData.title"
                                        autofocus
                                        class="text-3xl openInput text-base-100 font-medium p-1 w-full"
                                        placeholder="Category Title"
                                        type="text"
                                    />
                                    <div class="flex items-center gap-4">

                                       <a
                                          :href="`${
                                              authStore.user.agency_domain
                                          }/${seoData.post_category ?? ''}/${
                                              formData.slug
                                          }/`"
                                          class="inline-block text-base-100 hover:text-primary-100 ml-1.5 cursor-pointer"
                                          target="_blank"
                                      >
                                          <PreviewSvg />
                                      </a>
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
                                        v-if="!isParentPostCategory"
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
                                                :options="parentCategories"
                                                class="w-full text-sm"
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

                                    <div
                                        class="border-b border-base-20 my-8"
                                    ></div>

                                    <div class="flex gap-4">
                                        <Button
                                            class="py-2.5 px-6"
                                            type="submit"
                                            @click="isPostCategoryDraft = false"
                                        >
                                            Update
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
                                                @click.prevent="$refs.categoryImage.openDialog()">
                                                <span class="inline-block text-center text-primary-100">
                                                    <UploadSvg />
                                                </span>
                                                <p class="text-sm">
                                                    <span class="font-semibold text-primary-100">Open Image Gallery</span>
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
                                                <Button class="py-2.5 px-6" @click.prevent="$refs.categoryImage.openDialog()">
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
                    <template
                        v-for="(
                            errors, index, position
                        ) in validationErrors.images"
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
                        :title="formData.title"
                        :url="`${authStore.user.agency_domain}/${formData.slug}/`"
                        page-type="destination"
                        style="z-index: 9999"
                        @closeModal="closeSeoModal"
                        @openSeoGallery="(socialType) => $refs.categoryImage.openDialog(socialType)"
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
