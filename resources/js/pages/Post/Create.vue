<script lang="ts" setup>
import Header from "./Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import Layout from "@/layouts/Layout.vue";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CancelCircleSvg from "@/svgs/CancelCircleSvg.vue";
import { computed, onMounted, onUnmounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { debounce } from "lodash";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore.js";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Modal from "@/components/Modal.vue";
import Button from "@/components/Button.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import ArticleLoader from "@/components/ArticleLoader.vue";
import Api from "@/services/Api.ts";
import { useEventBus } from "@/eventBus";
import moment from "moment";
const { onEvent, offEvent } = useEventBus();
import {
    deletePostImage,
    getParent,
    getPost,
    modifyPost,
    savePost,
    savePostCategory,
} from "@/services/post";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
import { useAccountStore } from "@/store/account.store.ts";
import PageEditor from "@/components/PageEditor.vue";
import PreviewLink from "@/components/PreviewLink.vue";
import SeoAnalyzer from "../PageSeoSetting/SeoAnalyzer.vue";
import { getAllTools } from "@/editorjs/editorTools.ts";
import Editor from "@/components/Editor.vue";
import { ESLint } from "eslint";

const router = useRouter();
const editTitle = ref(false);
const slug = ref(null);
const route = useRoute();
const btnText = ref("Publish");
const createMode = ref(true);
const loaded = ref(false);
const submitting = ref(false);
const draftSubmit = ref(false);
const toast = createToaster();
const seoData = ref<Array<any>>([]);
const accountStore = useAccountStore();
const authStore = useAuthStore();
const postSeo = ref(false);
const seoSnippets = ref(false);
const showTempPreviewLink = ref(false);
const tempPreviewMessage = ref("");
let seoSocialType = ref(null);
const originalImageId = ref(null);
let seoSelectedImage = ref({
    facebook: null,
    twitter: null,
});
const selectedImage = ref(null);
const postCategories = ref();
const authors = ref();
const destinationValidationErrors = ref();

const newPostCategoryModal = ref(false);

const postCategoryFormData = ref({
    title: "",
    parent_id: "",
});
const selectedEditorTools = getAllTools(["nestedList"]);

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
        form.append(
            "parent_id",
            postCategoryFormData.value.parent_id.label ?? "",
        );

        const response = await savePostCategory(form);
        newPostCategoryModal.value = false;
        postCategoryFormData.value = {
            title: "",
            parent_id: "",
        };
        formData.value.post_category_id.push(response.data.data.id);
        toast.success("Created successfully");
        await fetchParentData();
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
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

function toggleSeoModal() {
    postSeo.value = !postSeo.value;
}
function handleSeoModal() {
    seoSnippets.value = !seoSnippets.value;
}
function closeSeoAnalyzer() {
    postSeo.value = !postSeo.value;
}

interface FormDataInterface {
    id: number;
    title: string;
    slug: string;
    status: boolean;
    published: boolean;
    description: object;
    gallery_id: string;
    author_id: number | null;
    post_category_id: [];
    published_on: string;
    is_sticky: boolean;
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
    description: {},
    gallery_id: "",
    author_id: null,
    post_category_id: [],
    published_on: defaultPublishedDate(),
    is_sticky: false,
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    slug: [],
    description: [],
    author_id: [],
    post_category_id: [],
    images: [],
});

onMounted(() => {
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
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
onUnmounted(() => {
    offEvent("removeSeoSelectedImage");
});
const generateSlug = (title: string): string => {
    return title
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "")
        .replace(/-{2,}/g, "-");
};
watch(
    () => formData.value.title,
    debounce((newTitle) => {
        if (typeof slug.value == "undefined") {
            formData.value.slug = generateSlug(newTitle);
        }
    }, 600),
);

watch(
    () => formData.value.slug,
    debounce((newTitle) => {
        formData.value.slug = generateSlug(newTitle);
    }, 600),
);

const postUrl = computed(() => {
    const { agency_domain } = authStore.user;
    const { slug, published } = formData.value;
    if (published) {
        return slug ? `${agency_domain}/${slug}/` : `${agency_domain}/`;
    }

    return slug ? `${agency_domain}/preview/${slug}/` : `${agency_domain}/`;
});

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
                path: response.data.data.post.image,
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
        if (formData.value.published) {
            submitting.value = true;
        }else{
            draftSubmit.value = true;
        }
        if (typeof formData.value.description !== "string") {
            formData.value.description = JSON.stringify(
                formData.value.description,
            );
        }
        formData.value.gallery_id = selectedImage.value?.id ?? "";
        const response = await savePost({ ...formData.value });
        // toast.success("Created successfully");
        showTempPreviewLink.value = true;
        tempPreviewMessage.value = "Post created.";
        setTimeout(() => {
            showTempPreviewLink.value = false;
        }, 10000);
        router.push({
            name: "update-post",
            params: { slug: formData.value.slug },
        });
        slug.value = formData.value.slug;
        fetchPost(slug.value);
        createMode.value = false;

        btnText.value = "Update";
    } catch (error) {
        if (error.response?.status === 422) {
            validationErrors.value = error.response.data.errors;
        }
    } finally {
        submitting.value = false;
        draftSubmit.value = false;
    }
};

const updatePost = async () => {
    try {
        if (formData.value.published) {
            submitting.value = true;
        }else{
            draftSubmit.value = true;
        }
        if (typeof formData.value.description !== "string") {
            formData.value.description = JSON.stringify(
                formData.value.description,
            );
        }
        formData.value.gallery_id = selectedImage.value?.id ?? "";
        if (
            originalImageId.value &&
            originalImageId.value != selectedImage.value?.id
        ) {
            formData.value.previous_image_id = originalImageId.value ?? "";
        }

        const response = await modifyPost(slug.value, { ...formData.value, published_on: moment(formData.value.published_on).format("YYYY-MM-DD") });
        //slug might have changed so update url
        router.push({
            name: "update-post",
            params: { slug: formData.value.slug },
        });
        formData.value.author = response.data.data.post.author;
        slug.value = formData.value.slug;
        showTempPreviewLink.value = true;
        tempPreviewMessage.value = "Post updated.";
        setTimeout(() => {
            showTempPreviewLink.value = false;
        }, 10000);
    } catch (error) {
        validationErrors.value = error.response.data.errors;
    } finally {
        submitting.value = false;
        draftSubmit.value = false;
    }
};

const fetchSeo = (): void => {
    Api()
        .get("/get-seo")
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {});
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
            const response = await deletePostImage({
                image_id: id,
                slug: slug.value,
            });
            originalImageId.value = "";
            toast.success("Deleted successfully");
        }
        removeSelectedImage();
        validationErrors.value.images = [];
    } catch (error) {
        toast.error("Unable to delete image");
    }
};

const blogFeature = ref(null);
const blogSocial = ref(null);
const toggleImageModalPost = (args = null): void => {
    seoSocialType = args;
    validationErrors.value.images = [];
    blogFeature.value.openDialog(seoSocialType);
};

const toggleImageModalPostSocial = (args = null): void => {
    seoSocialType = args;
    validationErrors.value.images = [];
    blogSocial.value.openDialog(seoSocialType);
};

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    seoSnippets.value = false;
}

function selectThisImage(image: Image, socialType = null) {
    seoSocialType = socialType;
    if (seoSocialType && socialType != "image") {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        selectedImage.value = image;
    }
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};


</script>
<template>
    <Layout>
        <div class="max-w-[1127px] mx-auto px-8" v-if="!loaded">
            <ArticleLoader />
        </div>
        <div v-else class="bg-white min-h-full">
            <select-file
                ref="blogFeature"
                @file-selected="selectThisImage"
                class="!z-[9999999]"
            />
            <select-file
                ref="blogSocial"
                @file-selected="selectThisImage"
                class="!z-[9999999]"
            />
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
                :loading="submitting"
                :draftSubmit="draftSubmit"
            />
            <main>
                <section>
                    <div class="max-w-[1127px] px-8 bg-white mx-auto">
                        <div class="mt-14">

                            <textarea  class="text-48 openInput resize-none postTitle font-semibold placeholder:text-base-50 text-base-100 [field-sizing:content] w-full"
                            v-model="formData.title"
                            cols="50"
                            placeholder="Add title"
                            >
                            </textarea>
                            <ValidationError :errors="validationErrors.title" />
                            <span class="inline-flex items-center gap-4 mt-4">
                                <span>
                                    <PreviewLink :url="postUrl">
                                        <template #linkContent>
                                            {{ postUrl }}
                                        </template>
                                    </PreviewLink>
                                    <span
                                        v-if="editTitle"
                                        class="inline-flex gap-4 ml-2"
                                    >
                                        <input
                                            @keyup.enter="
                                                editTitle = !editTitle
                                            "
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
                                                    class="text-alert-green hover:text-alert-green/90"
                                                />
                                            </span>
                                            <span
                                                class="cursor-pointer"
                                                @click="editTitle = !editTitle"
                                            >
                                                <CancelCircleSvg
                                                    class="text-alert-red hover:text-alert-red/90"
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
                            <ValidationError :errors="validationErrors.slug" />
                            <p class="text-base-50 mt-6 font-medium" v-if="formData?.id">
                                <strong>{{ formData?.author?.first_name }} {{ formData?.author?.last_name }}</strong>
                                published this on
                                <strong>{{ formData?.published_on }}.</strong>
                            </p>
                            <div class="py-14 text-lg ">
<!--                                <PageEditor-->
<!--                                    v-if="loaded"-->
<!--                                    :note="formData.description"-->
<!--                                    :customForm="true"-->
<!--                                    :customerReview="true"-->
<!--                                    :reusableBlock="true"-->
<!--                                    @save-note="saveNote"-->
<!--                                />-->
                                <Editor
                                    v-if="loaded"
                                    :note="formData.description"
                                    :tools="selectedEditorTools"
                                    :galleryImageTool="true"
                                    :customForm="true"
                                    :customerReview="true"
                                    :reusableBlock="true"
                                    @save-note="saveNote"
                                />
                            </div>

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
                                    class="category-create-modal"
                                    :max-height="'max-height-auto'"
                                    :overflow-true="'overflow-y-hidden'"
                                    title="Add Category"
                                    @closeModal="closePostCategoryModal"
                                >
                                    <form @submit.prevent="createPostCategory">
                                        <div
                                            class="mt-4 border-t border-base-20"
                                        ></div>
                                        <div class="space-y-4 mt-8">
                                            <!-- field -->
                                            <div
                                                class="flex flex-col tablet-md:flex-row gap-4"
                                            >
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
                                                        v-model="
                                                            postCategoryFormData.title
                                                        "
                                                        class="w-full"
                                                        placeholder="Enter title"
                                                        type="text"
                                                    />
                                                </div>
                                            </div>

                                            <div class="">
                                                <Button
                                                    class="px-6 py-2"
                                                    type="submit"
                                                >
                                                    Add</Button
                                                >
                                            </div>
                                        </div>
                                    </form>
                                </Modal>
                            </transition>
                        </div>
                    </div>

                    <div
                        class="fixed bottom-6 right-8 text-white text-sm bg-[#000000d9] rounded-lg py-3 px-6"
                        v-if="showTempPreviewLink"
                    >
                        <p class="inline-flex items-center">
                            {{ tempPreviewMessage }}
                            <PreviewLink
                                v-if="formData.published"
                                :url="postUrl"
                                class="ml-6 underline-offset-4 font-normal hover:underline-offset-[6px] underline text-white hover:text-white/90 rounded-lg"
                            >
                                <template #linkContent> View post </template>
                            </PreviewLink>
                        </p>
                    </div>
                </section>
                <SeoAnalyzer
                    :mode="postSeo"
                    :page-id="formData.id"
                    :agency-id="accountStore.companyProfile.id"
                    page-type="post"
                    :url="`${authStore.user.agency_domain}/${formData.slug}/`"
                    :title="formData.title"
                    :content="formData?.description"
                    :focus-keywords="formData?.focus_keywords??[]"
                    @handleSeoModal="handleSeoModal"
                    @closeSeoAnalyzer="closeSeoAnalyzer"
                />
            </main>
            <PageSeoSetting
                v-if="seoSnippets"
                :page-id="formData.id"
                :agency-id="accountStore.companyProfile.id"
                :seoSelectedImage="seoSelectedImage"
                :slug="formData.slug"
                :title="formData.title"
                :url="`${authStore.user.agency_domain}/${formData.slug}/`"
                page-type="post"
                style="z-index: 9999"
                @closeModal="closeSeoModal"
                @openSeoGallery="toggleImageModalPostSocial"
                @selectSeoImage="selectThisImage"
                class="!z-[9999999]"
            />
        </div>
    </Layout>
</template>


