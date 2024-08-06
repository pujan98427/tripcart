<script lang="ts" setup>
import Header from "./Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import layout from "@/layouts/Layout.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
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
import Modal from "@/components/Modal.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import Button from "@/components/Button.vue";
import { AxiosError, AxiosResponse } from "axios";
import { useEventBus } from "@/eventBus";
const { emitEvent, onEvent, offEvent } = useEventBus();

const editTitle = ref(false);
const slug = ref(null);
const route = useRoute();
const btnText = ref("Publish");
// const fileUploadUrl = ref("");
const createMode = ref(true);
const loaded = ref(false);
const submitting = ref(false);
const parentSlug = ref(null);
const router = useRouter();
const toast = createToaster();
const seoData = ref<Array<any>>([]);
const authStore = useAuthStore();
const seoStore = useSeoStore();
const accountStore = useAccountStore();
const pageSeo = ref(false);
let seoSocialType = ref(null);
const originalImageId = ref(null);
const selectedImage = ref(null);
const showTempPreviewLink = ref(false);
const tempPreviewMessage = ref("");
const customFormModal = ref(false);
const customForms = ref([]);
const selectedCustomForm = ref(null);
const addCustomForm = ref(null);

let seoSelectedImage = ref({
    facebook: null,
    twitter: null,
});
const insertImageToEditor = ref(false);
let editorImage = ref(null);

const selectCustomForm = async (form) => {
    selectedCustomForm.value = form;
    customFormModal.value = false;
    let customFormHtml = [],
        customFormId = null;
    await Api()
        .post("blog-page/get-custom-form", { slug: form })
        .then((response: AxiosResponse) => {
            customFormHtml = response.data.data.customFormHtml;
            customFormId = response.data.data.customFormId;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
    addCustomForm.value.addCustomForm(customFormHtml, customFormId);
};

function toggleSeoModal() {
    pageSeo.value = !pageSeo.value;
}

const removeSelectedImage = () => {
    selectedImage.value = null;
};
const pageUrl = computed(() => {
    const { agency_domain } = authStore.user;
    const { slug } = formData.value;
    const parentSlugValue = parentSlug.value;

    if (parentSlugValue != null) {
        return `${agency_domain}/${parentSlugValue}/${slug}/`;
    } else {
        if (slug) {
            return `${agency_domain}/${slug}/  `;
        }
        {
            return `${agency_domain}/  `;
        }
    }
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
    submitting.value = true;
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
        });
};

const updatePage = (): void => {
    if (formData.value.published) {
        submitting.value = true;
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
        .put(`/blog-pages/${slug.value}`, { ...formData.value })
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
            // fileUploadUrl.value = response.data.data.fileUploadUrl;
            customForms.value = response.data.data.customForms;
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
    pageCover.value.openDialog(seoSocialType);
};

const addForm = (args = null) => {
    customFormModal.value = true;
    addCustomForm.value = args;
};

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    pageSeo.value = false;
}

function selectThisImage(image, socialType = null) {
    seoSocialType = socialType;

    if (seoSocialType && socialType != "image") {
        seoSelectedImage.value[socialType] = image;
    } else {
        // check if image is being inserted to editor
        if (insertImageToEditor.value) {
            editorImage.showImage(image.path, image.caption);
            insertImageToEditor.value = false;
        } else {
            selectedImage.value = image;
        }
    }
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

const imageId = ref(null);

function PageTitle(text) {
    formData.value.title = text;
}

function closeModal() {
    customFormModal.value = false;
}

function fileSelected(file) {
    console.log(file);
}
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
            />
            <main>
                <section class="">
                    <div class="max-w-[1127px] px-8 bg-white mx-auto">
                        <div class="mt-14">
                            <h2
                                class="text-48 openInput pageTitle"
                                placeholder="Add title"
                                contenteditable="true"
                                @input="PageTitle($event.target.innerText)"
                                autofocus
                            >
                                {{ formData.title }}
                            </h2>

                            <ValidationError :errors="validationErrors.title" />
                            <span class="inline-flex items-center gap-4">
                                <span>
                                    <a
                                        target="_blank"
                                        class="text-base-50"
                                        :href="pageUrl"
                                    >
                                        {{ pageUrl }}
                                    </a>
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
                                                <CheckedSvg
                                                    class="w-4 h-4 text-alert-green hover:text-alert-green/90"
                                                />
                                            </span>
                                            <span
                                                class="cursor-pointer"
                                                @click="editTitle = !editTitle"
                                            >
                                                <CrossSvg
                                                    class="w-4 h-4 text-alert-red hover:text-alert-red/90"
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
                            <p class="text-base-50 mt-6 font-medium">
                                <strong>{{ authStore.user.name }}</strong> published
                                this on
                                <strong>{{ formData.published_on }}.</strong>
                            </p>
                            <div class="py-14 text-lg">
                                <PageEditor
                                    v-if="loaded"
                                    :note="formData.description"
                                    :customForm="true"
                                    @save-note="saveNote"
                                    :selectedImage="selectedImage"
                                    @toggleImageModal="toggleImageModalPost"
                                    @showCustomFormModal="addForm"
                                />
                            </div>
                        </div>
                    </div>
                    <PageSeoSetting
                        v-if="pageSeo"
                        :page-id="formData.id"
                        :agency-id="accountStore.companyProfile.id"
                        :seoSelectedImage="seoSelectedImage"
                        :slug="formData.slug"
                        :title="formData.title"
                        :url="`${authStore.user.agency_domain}/${formData.slug}/`"
                        page-type="page"
                        style="z-index: 9999"
                        @closeModal="closeSeoModal"
                        @openSeoGallery="toggleImageModalPost"
                        @selectSeoImage="selectThisImage"
                        class="!z-[999999]"
                    />
                    <Modal
                        @addForm="addForm"
                        title="Select form"
                        v-if="customFormModal"
                        :maxHeight="'min-h-[300px]'"
                        @close-modal="closeModal"
                    >
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="">
                            <div class="space-y-6 pb-20">
                                <div
                                    class="flex items-center gap-2"
                                    v-for="(customForm, index) in customForms"
                                >
                                    <RadioToggle
                                        name="customForm"
                                        :label="customForm.title"
                                        :value="customForm.slug"
                                        @click="
                                            selectedCustomForm = customForm.slug
                                        "
                                    ></RadioToggle>
                                </div>
                            </div>

                            <div
                                class="absolute bg-white text-right p-4 left-0 bottom-3 right-0"
                            >
                                <Button
                                    type="button"
                                    class=""
                                    @click="selectCustomForm(selectedCustomForm)"
                                    >Select</Button
                                >
                            </div>
                        </div>
                    </Modal>
                    <div
                        class="fixed bottom-6 right-8 text-white text-sm bg-[#000000d9] rounded-lg py-3 px-6 z-[99999]"
                        v-if="showTempPreviewLink"
                    >
                        <p class="inline-flex items-center">
                            {{ tempPreviewMessage }}
                            <a
                                :href="pageUrl"
                                class="ml-6 underline-offset-4 font-normal hover:underline-offset-[6px] underline text-white hover:text-white/90 rounded-lg"
                                target="_blank"
                                >View Page</a
                            >
                        </p>
                    </div>
                </section>
            </main>
        </div>
    </layout>
</template>
<style lang="scss" scoped>
.pageTitle:empty:before {
    content: "Add title";
    color: #7d89af;
}
</style>
