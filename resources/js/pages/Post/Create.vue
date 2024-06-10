<script lang="ts" setup>
import Header from "./Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CancelCircleSvg from "@/svgs/CancelCircleSvg.vue";
import { computed, onMounted, reactive, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { debounce } from "lodash";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore.js";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Modal from "@/components/Modal.vue";
import Button from "@/components/Button.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import TableLoader from "@/components/TableLoader.vue";
import Api from "@/services/Api.ts";
import { deletePostImage, getParent, getPost, modifyPost, savePost, savePostCategory } from "@/services/post";
import NewPostEditor from "@/components/NewPostEditor.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";

const router = useRouter();
const editTitle = ref(false);
const slug = ref(null);
const route = useRoute();
const btnText = ref("Publish");
const fileUploadUrl = ref("");
const createMode = ref(true);
const loaded = ref(false);
const toast = createToaster();
const seoData = ref<Array<any>>([]);
const authStore = useAuthStore();
const postSeo = ref(false);
let seoSocialType = ref(null);

const ErrorModal = ref(false);
const originalImageId = ref(null);
let seoSelectedImage = ref({
    facebook: null,
    twitter: null
});
const selectedImage = ref(null);
const postCategories = ref();
const authors = ref();


const newPostCategoryModal = ref(false);

interface createPostCategoryInterface {
    title?: string;
    parent_id?: string | number | null;
}

const postCategoryFormData = ref<createPostCategoryInterface>({
    title: "",
    parent_id: ""
});

function toggleCategoryModal() {
    newPostCategoryModal.value = !newPostCategoryModal.value;
}

function closePostCategoryModal() {
    document.body.classList.remove("overflow-hidden");
    newPostCategoryModal.value = false;
}

const createPostCategory = async (): void => {
    try {
        const form = new FormData();
        form.append("title", postCategoryFormData.value.title);
        form.append("parent_id", postCategoryFormData.value.parent_id.label ?? "");

        const response = await savePostCategory(form);
        newPostCategoryModal.value = false;
        postCategoryFormData.value = {
            title: "",
            parent_id: ""
        };
        formData.value.post_category_id.push(response.data.data.id);
        toast.success("Created successfully");
        fetchParentData();
    } catch (error) {
        destinationValidationErrors.value = error.response.data.errors;
    }
};


const fetchParentData = async () => {
    try {
        const response = await getParent();
        postCategories.value = response.data.data.postCategories;
        authors.value = response.data.data.authors;
        formData.value.author_id = response.data.data.author_id;
        fileUploadUrl.value = response.data.data.fileUploadUrl;
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

function toggleSeoModal() {
    postSeo.value = !postSeo.value;
}

interface FormDataInterface {
    id: number;
    title: string;
    slug: string;
    status: boolean;
    published: boolean;
    description: string;
    gallery_id: string;
    author_id: number;
    post_category_id: [];
    published_on: string;
}

interface ValidationErrorsInterface {
    title?: Array<string>;
    slug?: Array<string>;
    description?: Array<string>;
    author_id?: Array<string>;
    post_category_id?: Array<string>;
    images?: Array<string>;
}

const defaultPublishedDate = () => {
    // Get today's date
    let today = new Date();

    // Extract day, month, and year
    let day = today.getDate();
    let month = today.toLocaleString("default", { month: "long" });
    let year = today.getFullYear();

    // Add "th" to day if it's 1st, 2nd, 3rd, or 21st, 22nd, 23rd, 31st
    let daySuffix = "";
    if (day === 1 || day === 21 || day === 31) {
        daySuffix = "st";
    } else if (day === 2 || day === 22) {
        daySuffix = "nd";
    } else if (day === 3 || day === 23) {
        daySuffix = "rd";
    } else {
        daySuffix = "th";
    }

    // Format the date
    return day + daySuffix + " " + month + " " + year;
};

const formData = ref<FormDataInterface>({
    id: null,
    title: "",
    slug: "",
    status: true,
    published: false,
    description: "",
    gallery_id: "",
    author_id: "",
    post_category_id: [],
    published_on: defaultPublishedDate()
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    slug: [],
    description: [],
    author_id: [],
    post_category_id: [],
    images: []
});

onMounted(() => {
    slug.value = route.params.slug;
    fetchSeo();
    // getGalleryImages();
    fetchParentData();
    if (typeof slug.value != "undefined") {
        fetchPost(slug.value);
        btnText.value = "Update";
        createMode.value = false;
    } else {
        loaded.value = true;
    }
});

const generateSlug = (title: string): string => {
    return title
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, "-")
        .replace(/^-+|-+$/g, "");
};
watch(
    () => formData.value.title,
    debounce((newTitle) => {
        if (typeof slug.value == "undefined") {
            formData.value.slug = generateSlug(newTitle);
        }
    }, 600)
);

watch(
    () => formData.value.slug,
    debounce((newTitle) => {
        formData.value.slug = generateSlug(newTitle);
    }, 600)
);

const postUrl = computed(() => authStore.user.agency_domain + "/" + formData.value.slug + "/");


const fetchPost = async (slug: string): void => {
    loaded.value = false;
    try {
        const response = await getPost(slug);
        formData.value = response.data.data.post;
        loaded.value = true;
        if (response.data.data.post.image_id) {
            const imageId = response.data.data.post.image_id;
            selectedImage.value = {
                id: imageId,
                path: response.data.data.post.image
            };
            originalImageId.value = imageId;
        }
    } catch (error) {
        toast.error("Unable to fetch data");
    } finally {
        loaded.value = true;
    }
};

const createPost = async (): void => {
    try {
        formData.value.description = JSON.stringify(formData.value.description);
        formData.value.gallery_id = selectedImage.value?.id ?? "";
        const response = await savePost({ ...formData.value });
        toast.success("Created successfully");
        router.push({
            name: "update-post",
            params: { slug: formData.value.slug }
        });
        slug.value = formData.value.slug;
        fetchPost(slug.value);
        createMode.value = false;

        btnText.value = "Update";
    } catch (error) {
        if (error.response?.status === 422) {
            validationErrors.value = error.response.data.errors;
        }
    }
};

const updatePost = async () => {
    try {
        formData.value.description = JSON.stringify(formData.value.description);
        formData.value.gallery_id = selectedImage.value?.id ?? "";
        if (
            originalImageId.value &&
            originalImageId.value != selectedImage.value?.id
        ) {
            formData.value.previous_image_id = originalImageId.value ?? "";
        }

        const response = await modifyPost(slug.value, { ...formData.value });
        //slug might have changed so update url
        router.push({
            name: "update-post",
            params: { slug: formData.value.slug }
        });
        slug.value = formData.value.slug;
        fetchPost(slug.value);
        // formData.value.description = JSON.parse(formData.value.description);
        toast.success("Updated successfully");
    } catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};

const fetchSeo = (): void => {
    Api()
        .get("/get-seo")
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {
        });
};
const saveNote = (note) => {
    formData.value.description = note;
};

const submitForm = (publishedVal) => {
    formData.value.published = publishedVal;
    validationErrors.value = [];
    if (typeof route.params.slug != "undefined") {
        updatePost();
    } else {
        createPost();
    }
};

const removeSelectedImage = () => {
    selectedImage.value = null;
};

const removeImageFromGallery = async (id): void => {
    try {
        if (originalImageId.value && originalImageId.value == id) {
            const response = await deletePostImage({ image_id: id, slug: slug.value });
            originalImageId.value = "";
            toast.success("Deleted successfully");
        }
        removeSelectedImage();
        validationErrors.value.images = [];
    } catch (error) {
        toast.error("Unable to delete image");
    }

};

const insertImageToEditor = ref(false);
let editorImage = ref(null);

const blogFeature = ref(null);
const toggleImageModalPost = (args = null): void => {
    //check if socialType is object
    if (typeof args == "object" && args != null) {
        seoSocialType = args.socialType;
        editorImage = args;
        insertImageToEditor.value = true;
    } else {
        seoSocialType = args;
    }
    validationErrors.value.images = [];
    blogFeature.value.openDialog(args);
};

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    postSeo.value = false;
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
    created_at: ""
});

function selectThisImage(image: Image, socialType = null) {
    seoSocialType = socialType;

    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        // check if image is being inserted to editor
        if (insertImageToEditor.value) {
            editorImage.showImage(image.path, image.caption);
            insertImageToEditor.value = false;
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
                created_at: ""
            };
        }
        // imageModal.value = false;
    }
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

function PostTitle(text) {
    formData.value.title = text;

}

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}
</script>
<template>
    <TableLoader v-if="!loaded" />
    <div v-else class="bg-white min-h-full">
        <select-file ref="blogFeature" @file-selected="selectThisImage"/>
        <Header
            :selectedImage="selectedImage"
            :formData="formData"
            :validationErrors="validationErrors"
            :btnText="btnText"
            :createMode="createMode"
            :postSeo="postSeo"
            :postUrl="postUrl"
            :authors="authors"
            :postCategories="postCategories"
            @submit="submitForm"
            @toggleSeoModal="toggleSeoModal"
            @toggleImageModalPost="toggleImageModalPost"
            @removeImageFromGallery="removeImageFromGallery"
            @toggleCategoryModalPost="toggleCategoryModal"
        />
        <main>
            <section class="">
                <div class="max-w-[1127px] px-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="mt-14">
                        <h2
                            class="text-48 openInput postTitle"
                            placeholder="Add title"
                            contenteditable="true"
                            @input="PostTitle($event.target.innerText)"
                            autofocus
                        >
                            {{ formData.title }}
                        </h2>
                        <ValidationError
                            :errors="validationErrors.title"
                        />
                        <span class="inline-flex items-center gap-4 mt-4">
                            <span>
                                <a
                                    class="text-base-50"
                                    target="_blank"
                                    :href="postUrl"
                                >
                                    {{ postUrl }}
                                </a>
                                <span
                                    v-if="editTitle"
                                    class="inline-flex gap-4 ml-2"
                                >
                                    <input
                                        class="border border-base-30 shadow-1 py-2 rounded px-4 min-w-[212px] inline-block"
                                        v-model="formData.slug"
                                        type="text"
                                    />
                                    <span
                                        class="inline-flex gap-4 items-center"
                                    >
                                        <span
                                            class="cursor-pointer"
                                            @click="editTitle = !editTitle"
                                        >
                                            <CheckedCircleSvg
                                                class=" text-alert-green hover:text-alert-green/90"
                                            />
                                        </span>
                                        <span
                                            class="cursor-pointer"
                                            @click="editTitle = !editTitle"
                                        >
                                            <CancelCircleSvg
                                                class=" text-alert-red hover:text-alert-red/90"
                                            />
                                        </span>
                                    </span>
                                </span>
                            </span>
                            <span
                                class="text-base-50 hover:text-primary-100 cursor-pointer"
                                v-if="!editTitle"
                                @click="editTitle = !editTitle"
                            >
                                <EditSvg />
                            </span>
                        </span>
                        <ValidationError
                            :errors="validationErrors.slug"
                        />
                        <p class="text-base-50 mt-6 font-medium"><strong>{{ authStore.user.name }}</strong> published
                            this on <strong>{{ formData.published_on }}.</strong></p>
                        <div class="py-14">
                            <NewPostEditor
                                v-if="loaded"
                                :note="formData.description"
                                @save-note="saveNote"
                                :selectedImage="selectedImage"
                                @toggleImageModalPost="toggleImageModalPost"
                            />

                        </div>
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
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <Modal
                                v-if="newPostCategoryModal"
                                :max-height="'max-height-auto'"
                                :overflow-true="'overflow-y-hidden'"
                                title="Add New Post Category"
                                @closeModal="closePostCategoryModal"
                            >
                                <form @submit.prevent="createPostCategory">
                                    <div class="mt-4 border-t border-base-20"></div>
                                    <div class="space-y-4 mt-8">
                                        <!-- field -->
                                        <div class="flex flex-col tablet-md:flex-row gap-4">
                                            <div
                                                class="basis-[200px] inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    class="text-sm font-semibold text-base-100"
                                                    for="name"
                                                >
                                                    Title</label
                                                >
                                            </div>
                                            <div class="flex-1">
                                                <Input
                                                    v-model="postCategoryFormData.title"
                                                    class="w-full"
                                                    placeholder="Enter title"
                                                    type="text"
                                                />
                                            </div>
                                        </div>

                                        <div class="">
                                            <Button class="px-6 py-2" type="submit"> Add</Button>
                                        </div>
                                    </div>
                                </form>
                            </Modal>
                        </transition>

                    </div>
                </div>
                <PageSeoSetting
                    v-if="postSeo"
                    :page-id="formData.id"
                    :seoSelectedImage="seoSelectedImage"
                    :slug="formData.slug"
                    :title="formData.title"
                    :url="`${authStore.user.agency_domain}/${
                        seoData.post ?? ''
                    }/${formData.slug}/`"
                    page-type="post"
                    style="z-index: 9999"
                    @closeModal="closeSeoModal"
                    @openSeoGallery="toggleImageModalPost"
                    @removeSeoSelectedImage="removeSeoSelectedImage"
                    @selectSeoImage="selectThisImage"
                />
            </section>
        </main>
    </div>
</template>
<style lang="scss" scoped>
.postTitle:empty:before {
    content: "Add title";
    color: #7d89af;
}
</style>
