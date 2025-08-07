<script lang="ts" setup>
import Header from "./Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import layout from "@/layouts/Layout.vue";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CancelCircleSvg from "@/svgs/CancelCircleSvg.vue";
import { computed, onMounted, onUnmounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { debounce } from "lodash";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import ArticleLoader from "@/components/ArticleLoader.vue";
import { useSeoStore } from "@/store/seo.store.ts";
import Api from "@/services/Api.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import PageEditor from "@/components/PageEditor.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { AxiosError, AxiosResponse } from "axios";
import { useEventBus } from "@/eventBus";
import { Image } from "@/services/gallery/types.ts";
import PreviewLink from "@/components/PreviewLink.vue";
import SeoAnalyzer from "../PageSeoSetting/SeoAnalyzer.vue";
import moment from "moment";
import Editor from "@/components/Editor.vue";
import { getAllTools } from "@/editorjs/editorTools.ts";
const { onEvent, offEvent } = useEventBus();

const editTitle = ref(false);
const slug = ref(null);
const route = useRoute();
const btnText = ref("Publish");
const createMode = ref(true);
const loaded = ref(false);
const submitting = ref(false);
const draftLoading = ref(false);
const parentSlug = ref(null);
const router = useRouter();
const toast = createToaster();
const seoData = ref<Array<any>>([]);
const authStore = useAuthStore();
const seoStore = useSeoStore();
const accountStore = useAccountStore();
const pageSeo = ref(false);
const seoSnippets = ref(false);
let seoSocialType = ref(null);
const originalImageId = ref(null);
const selectedImage = ref(null);
const showTempPreviewLink = ref(false);
const tempPreviewMessage = ref("");
const selectedEditorTools = getAllTools(["nestedList"]);


let seoSelectedImage = ref({
    facebook: null,
    twitter: null,
});

function toggleSeoModal() {
    pageSeo.value = !pageSeo.value;
}
function handleSeoModal() {
    seoSnippets.value = !seoSnippets.value;
}
function closeSeoAnalyzer() {
    pageSeo.value = !pageSeo.value;
}
const removeSelectedImage = () => {
    selectedImage.value = null;
};
const pageUrl = computed(() => {
    const { agency_domain } = authStore.user;
    const { slug, published } = formData.value;
    const parentSlugValue = parentSlug.value;

    if (parentSlugValue) {
        return published?`${agency_domain}/${parentSlugValue}/${slug}/`:`${agency_domain}/preview/${parentSlugValue}/${slug}/`;
    }
    if (slug) {
        return published? `${agency_domain}/${slug}/`: `${agency_domain}/preview/${slug}/`;
    }
    return `${agency_domain}/`;
});


interface FormDataInterface {
    id: number;
    title: string;
    slug: string;
    status: boolean;
    published: boolean;
    description: object;
    gallery_id: string;
    parent_id: number;
    published_on: string;
}

interface ValidationErrorsInterface {
    title?: Array<string>;
    slug?: Array<string>;
    description?: Array<string>;
    parent_id?: Array<string>;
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
    parent_id: null,
    published_on: defaultPublishedDate(),
});

const validationErrors = ref<ValidationErrorsInterface>(
    <ValidationErrorsInterface>{},
);

onMounted(() => {
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
    slug.value = route.params.slug;
    fetchSeo();
    if (typeof slug.value != "undefined") {
        fetchParentData(slug.value);
        fetchBlogPage(slug.value);
        btnText.value = "Update";
        createMode.value = false;
    } else {
        fetchParentData();
        loaded.value = true;
    }
});

onUnmounted(() => {
    offEvent("removeSeoSelectedImage");
});

// generate slug from title and skip other characters than alphabets, numbers and hyphen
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

const fetchBlogPage = (slug: string): void => {
    loaded.value = false;
    Api()
        .get(`/blog-pages/${slug}`)
        .then((response: AxiosResponse) => {
            formData.value = response.data.data.page;
            loaded.value = true;
            parentSlug.value = response.data.data.parentSlug;
            if (response.data.data.page.image_id) {
                const imageId = response.data.data.page.image_id;
                selectedImage.value = {
                    id: imageId,
                    path: response.data.data.page.image,
                };
                originalImageId.value = imageId;
            }
        })
        .catch((error: AxiosError) => {
            /**
             * @ts-expect-error
             */
            toast.error("Unable to fetch data");
        });
};

const createPage = (): void => {
    if (formData.value.published) {
        submitting.value = true;
    }else{
        draftLoading.value = true;
    }
    // JSON.stringify the description object if it is not a string
    if (typeof formData.value.description !== "string") {
        formData.value.description = JSON.stringify(formData.value.description);
    }

    formData.value.gallery_id = selectedImage.value?.id ?? "";
    Api()
        .post("/blog-pages", { ...formData.value })
        .then((response: AxiosResponse) => {
            // toast.success("Created successfully");
            showTempPreviewLink.value = true;
            tempPreviewMessage.value = "Page created successfully";
            setTimeout(() => {
                showTempPreviewLink.value = false;
            }, 10000);

            router.push({
                name: "update-blog-page",
                params: { slug: formData.value.slug },
            });
            createMode.value = false;
            slug.value = formData.value.slug;
            fetchBlogPage(slug.value);
            btnText.value = "Update";
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                // @ts-expect-error
                validationErrors.value = error.response.data.errors;
            }
        })
        .finally(() => {
            submitting.value = false;
            draftLoading.value = false;
        });
};

const updatePage = (): void => {
    if (formData.value.published) {
        submitting.value = true;
    }else{
        draftLoading.value = true;
    }
    if (typeof formData.value.description !== "string") {
        formData.value.description = JSON.stringify(formData.value.description);
    }
    formData.value.gallery_id = selectedImage.value?.id ?? "";
    if (
        originalImageId.value &&
        originalImageId.value != selectedImage.value?.id
    ) {
        formData.value.previous_image_id = originalImageId.value ?? "";
    }
    Api()
        .put(`/blog-pages/${slug.value}`, { ...formData.value, published_on: moment(formData.value.published_on).format("YYYY-MM-DD") })
        .then((response: AxiosResponse) => {
            router.push({
                name: "update-blog-page",
                params: { slug: formData.value.slug },
            });
            slug.value = formData.value.slug;
            parentSlug.value = response.data.data.page.parentSlug;
            showTempPreviewLink.value = true;
            tempPreviewMessage.value = "Page updated successfully";
            setTimeout(() => {
                showTempPreviewLink.value = false;
            }, 10000);
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        })
        .finally(() => {
            submitting.value = false;
            draftLoading.value = false;
        });
};

const fetchSeo = (): void => {
    seoData.value = seoStore.seoData;
};
const saveNote = (note) => {
    formData.value.description = note;
};

const submitForm = (publishedVal) => {
    formData.value.published = publishedVal;
    validationErrors.value = [];
    if (typeof route.params.slug != "undefined") {
        updatePage();
    } else {
        createPage();
    }
};

const pages = ref();

const fetchParentData = (slug = null) => {
    Api()
        .post("blog-page/get-parent-data", { slug: slug })
        .then((response: AxiosResponse) => {
            pages.value = response.data.data.pages;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const removeImageFromGallery = (id): void => {
    if (originalImageId.value && originalImageId.value == id) {
        Api()
            .post(`/delete-blog-page-image`, {
                image_id: id,
                slug: slug.value,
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

/**
 * Modal functions
 */
const pageCover = ref(null);
const pageSocial = ref(null);

const toggleImageModalPost = (args = null): void => {
    seoSocialType = args;
    validationErrors.value.images = [];
    pageCover.value.openDialog(seoSocialType);
};

const toggleImageModalPostSocial = (args = null): void => {
    seoSocialType = args;
    validationErrors.value.images = [];
    pageSocial.value.openDialog(seoSocialType);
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
    <layout>
        <div class="max-w-[1127px] mx-auto px-8" v-if="!loaded">
            <ArticleLoader />
        </div>

        <div v-else class="bg-white min-h-full">
            <select-file
                ref="pageCover"
                title="Select Image"
                @file-selected="selectThisImage"
                class="!z-[9999999]"
            />
            <select-file
                ref="pageSocial"
                title="Select Image"
                @file-selected="selectThisImage"
                class="!z-[9999999]"
            />
            <Header
                @image-selected="fileSelected"
                :selectedImage="selectedImage"
                :formData="formData"
                :validationErrors="validationErrors"
                :btnText="btnText"
                :createMode="createMode"
                :pageSeo="pageSeo"
                :pageUrl="pageUrl"
                :pages="pages"
                @submit="submitForm"
                @toggleSeoModal="toggleSeoModal"
                @toggleImageModalPost="toggleImageModalPost"
                @removeImageFromGallery="removeImageFromGallery"
                :loading="submitting"
                :draftLoading="draftLoading"
            />
            <main >
                <section class="">
                    <div class="max-w-[1127px] px-8 bg-white mx-auto">
                        <div class="mt-14">

                            <textarea  class="text-48 openInput resize-none pageTitle font-semibold placeholder:text-base-50 text-base-100 [field-sizing:content] w-full"
                            v-model="formData.title"
                            cols="50"
                            placeholder="Add title"
                            >
                            </textarea>
                            <ValidationError :errors="validationErrors.title" />
                            <span class="inline-flex items-center gap-4">
                                <span>
                                    <PreviewLink :url="pageUrl">
                                        <template #linkContent>
                                            {{ pageUrl }}
                                        </template>
                                    </PreviewLink>
                                    <span
                                        v-if="editTitle"
                                        class="inline-flex gap-4 ml-2"
                                    >
                                        <input
                                            @keyup.enter="editTitle = !editTitle"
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
                                <strong>{{ formData?.author?.first_name }} {{ formData?.author?.last_name }}</strong> published
                                this on
                                <strong>{{ formData.published_on }}.</strong>
                            </p>
                            <div class="py-14 text-lg">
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
                        </div>
                    </div>

                    <div
                        class="fixed bottom-6 right-8 text-white text-sm bg-[#000000d9] rounded-lg py-3 px-6 z-[99999]"
                        v-if="showTempPreviewLink"
                    >
                        <p class="inline-flex items-center">
                            {{ tempPreviewMessage }}
                            <PreviewLink
                                v-if="formData.published"
                                :url="pageUrl"
                                class="ml-6 underline-offset-4 font-normal hover:underline-offset-[6px] underline text-white hover:text-white/90 rounded-lg"
                            >
                                <template #linkContent>
                                    View Page
                                </template>
                            </PreviewLink>
                        </p>
                    </div>
                </section>
                <SeoAnalyzer
                    :mode="pageSeo"
                    :page-id="formData.id"
                    :agency-id="accountStore.companyProfile.id"
                    page-type="page"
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
                        page-type="page"
                        style="z-index: 9999"
                        @closeModal="closeSeoModal"
                        @openSeoGallery="toggleImageModalPostSocial"
                        @selectSeoImage="selectThisImage"
                        class="!z-[999999]"
                    />
        </div>
    </layout>
</template>
<style lang="scss" scoped>
.pageTitle:empty:before {
    content: "Add title";
    color: #7d89af;
}
</style>
