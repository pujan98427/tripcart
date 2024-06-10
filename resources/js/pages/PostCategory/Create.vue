<script setup lang="ts">
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { onMounted, ref, watch, reactive } from "vue";
import { useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Modal from "@/components/Modal.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { deletePostCategoryImage, getParentPostCategory, savePostCategory } from "@/services/post";
import { getSeoData } from "@/services/seo";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { ToolTip } from "@/pages/Editor/helpers/editorAsideSvgImporter.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
const ErrorModal = ref(false);
const authStore = useAuthStore();

const toast = createToaster();
const router = useRouter();
const parentPostCategories = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const isDraft = ref(false);
const selectedImage = ref(null);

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
});

const removeSelectedImage = () => {
    selectedImage.value = null;
};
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

const fetchParentPostCategories = async () => {
    try {
        const response = await getParentPostCategory();
        parentPostCategories.value = response.data.data.parentPostCategories;
    }catch (error) {
        toast.error(error.response.data.message);
    }
};
const createPostCategory = async () => {
    try {
        const form = new FormData();
        form.append("title", formData.value.title);
        form.append("slug", formData.value.slug);
        form.append("description", JSON.stringify(formData.value.description));
        form.append("status", isDraft.value ? "0" : "1");
        form.append("parent_id", formData.value.parent_id.id ?? "");
        form.append("gallery_id", selectedImage.value?.id ?? "");

        const response = await savePostCategory(form);
        router.push({
            name: "update-post-category",
            params: { slug: formData.value.slug },
        });
        toast.success("Created successfully");
    }catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};

const fetchSeo = async (): void => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    }catch (e) {}
};

/**
 * Destination image handling
 */
const originalImageId = ref(null);

const removeImageFromGallery = async (id): void => {
    try {
        if (originalImageId.value && originalImageId.value == id) {
            const response = await deletePostCategoryImage({ image_id: id, slug: routeSlug.value });
            originalImageId.value = "";
            toast.success("Deleted successfully");
        }
        removeSelectedImage();
        validationErrors.value.images = [];
    }catch (e) {
        toast.error("Unable to delete image");
    }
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
    blur_hash: "",
    created_at: ""
});

function selectThisImage(image) {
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
        blur_hash: "",
        created_at: ""
    };
}

const updateSlug = (slug) => {
    formData.value.slug = generateSlug(slug);
};

const requireSeo = ref(false);
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <select-file ref="categoryImage" title="Featured Image" @file-selected="selectThisImage"/>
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
                                        class="text-3xl openInput text-base-100 font-medium p-1 w-full"
                                        placeholder="Category Title"
                                        type="text"
                                    />

                                    <div class="flex items-center gap-4" v-if="requireSeo">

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
                            <div class="flex justify-between gap-10 mt-6">
                                <div class="space-y-6 flex-1">
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4 w-full"
                                    >
                                        <div
                                            class="basis-[248px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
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
                                                class="flex-1"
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
                                        v-if="parentPostCategories.length > 0"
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
                                            <v-select
                                                class="w-full text-sm"
                                                v-model="formData.parent_id"
                                                :options="parentPostCategories"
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

                                    <div class="border-b border-base-20"></div>

                                    <div class="flex gap-4 pt-2">
                                        <Button
                                            type="submit"
                                            @click="isDraft = false"
                                            class="py-2.5 px-6"
                                        >
                                            Add
                                        </Button>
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
                                                    <span class="font-semibold text-primary-100">Open ImageGallery</span>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-2">
                                            <div
                                                v-if="selectedImage"
                                                class="group mx-auto relative h-[198px] rounded-md overflow-hidden"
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
                                                <Button @click.prevent="$refs.categoryImage.openDialog()">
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
