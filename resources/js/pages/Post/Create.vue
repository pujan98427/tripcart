<script lang="ts" setup>
import Header from "./Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CancelCircleSvg from "@/svgs/CancelCircleSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import { computed, onMounted, reactive, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { debounce } from "lodash";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore.js";
import useImageModal from "@/composables/useImageModal.js";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Modal from "@/components/Modal.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Button from "@/components/Button.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import TableLoader from "@/components/TableLoader.vue";
import Api from "@/services/Api.ts";
import { deletePostImage, getParent, getPost, modifyPost, savePost, savePostCategory } from "@/services/post";
import { updateImageInfo } from "@/services/gallery";
import NewPostEditor from "@/components/NewPostEditor.vue";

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
    imageDrop
} = useGalleryFunctions();
const clickedImage = ref(null);
const ErrorModal = ref(false);
const originalImageId = ref(null);
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library"
});
let seoSelectedImage = ref({
    facebook: null,
    twitter: null
});

const postCategories = ref();
const authors = ref();


const newPostCategoryModal = ref(false);

interface createPostCategoryInterface {
    title?: string;
    parent_id?: string | number | null;
}

interface postCategoryValidationErrorsInterface {
    title: Array<string>;
}

const postCategoryFormData = ref<createPostCategoryInterface>({
    title: "",
    parent_id: ""
});

const postCategoryValidationErrors = ref<postCategoryValidationErrorsInterface>({
    title: []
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
        fetchParentData();
        formData.value.post_category_id.push(response.data.data.id);
        toast.success("Created successfully");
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
    getGalleryImages();
    fetchParentData();
    if (typeof slug.value != "undefined") {
        fetchPost(slug.value);
        btnText.value = "Update";
        createMode.value = false;
    } else {
        loaded.value = true;
    }
});

// const generateSlug = (name) => {
//     return name
//         .trim()
//         .toLowerCase()
//         .replace(/\s+/g, "-")
//         .replace(/[^a-z0-9-]/g, "");
// };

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
        createMode.value = false;

        btnText.value = "Update";
    } catch (error) {
        if (error.response?.status === 422) {
            // @ts-expect-error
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

const removeUploadedImagePostCategory = (index): void => {
    removeSelectedImage();
    removeUploadedImage(index);
    validationErrors.value.images = [];
};

const uploadInGalleryPost = (): void => {
    uploadInGallery()
        .then((response) => {
            galleryDirective.selectedOption = "library";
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
const insertImageToEditor = ref(false);
let editorImage = ref(null);

const toggleImageModalPost = (args = null): void => {
    //check if socialType is object
    if (typeof args == "object" && args != null) {
        seoSocialType = args.socialType;
        editorImage = args;
        insertImageToEditor.value = true;
    } else {
        seoSocialType = args;
    }
    imageUrls.value = [];
    validationErrors.value.images = [];
    toggleImageModal();

    // setTimeout(() => {
    //     args.showImage(selectedImage.value.path);
    // }, 7000);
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

function selectThisImage(image, socialType = null) {
    seoSocialType = socialType;

    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        // check if image is being inserted to editor
        if (insertImageToEditor.value) {
            console.log(image);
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
        imageModal.value = false;
    }
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

const imageId = ref(null);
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
const updateImageInformation = async () => {
    try {
        const response = await updateImageInfo(imageId.value, galleryFormData.value);
        getGalleryImages();
        toast.success("Image Info updated successfully");
    } catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};

const dropImagesGallery = ($event) => {
    imageDrop($event);
    uploadInGalleryPost();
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
                        <!-- <input
                           v-model="formData.title"
                           autofocus
                           class="text-48 openInput postTitle block"
                           placeholder="Add Title"
                           type="text"
                       /> -->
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
                            <!--                            <PostEditor-->
                            <!--                                v-if="loaded"-->
                            <!--                                :note="formData.description"-->
                            <!--                                :fileUploadUrl="fileUploadUrl"-->
                            <!--                                @save-note="saveNote"-->
                            <!--                                @toggleImageModalPost="toggleImageModalPost"-->
                            <!--                            />-->

                            <NewPostEditor
                                v-if="loaded"
                                :note="formData.description"
                                @save-note="saveNote"
                                :selectedImage="selectedImage"
                                @toggleImageModalPost="toggleImageModalPost"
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
                                v-if="imageModal"
                                title="Featured Image"
                                :max-width="'max-w-screen relative bg-white rounded-2xl'"
                                :max-height="'!static pb-24'"
                                :fullHeight="true"
                                @closeModal="closeFeaturedImageModal"
                                class="post-image-modal"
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
                                                                                key +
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
                                                                }}
                                                            </strong>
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
                                                            updateImageInformation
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
                                                                        :errors="validationErrors.title"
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
                                                                    <ValidationError
                                                                        :errors="validationErrors.title"
                                                                    />
                                                                </div>
                                                                <div class="">
                                                                    <label
                                                                        for="title"
                                                                        class="text-sm font-medium text-base-100"
                                                                    >Caption</label
                                                                    >

                                                                    <textarea
                                                                        class="mt-1.5 w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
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
                                                                    >Update
                                                                    </Button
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

                                                    <label
                                                        for="gallery-upload"
                                                        @dragover.prevent="
                                                            () => {}
                                                        "
                                                        @dragleave.prevent="
                                                            () => {}
                                                        "
                                                        @drop.prevent="
                                                            dropImagesGallery(
                                                                $event,
                                                            )
                                                        "
                                                    >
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
                                                                        removeUploadedImagePostCategory(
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
                                        @click="uploadInGalleryPost"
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

                                        <!-- field -->
                                        <!--                                        <div class="flex flex-col tablet-md:flex-row gap-4">-->
                                        <!--                                            <div-->
                                        <!--                                                class="basis-[200px] inline-flex items-center gap-1.5"-->
                                        <!--                                            >-->
                                        <!--                                                <label-->
                                        <!--                                                    class="text-sm font-semibold text-base-100"-->
                                        <!--                                                    for="parent_dest"-->
                                        <!--                                                >-->
                                        <!--                                                    Select Parent</label-->
                                        <!--                                                >-->
                                        <!--                                            </div>-->
                                        <!--                                            <div class="flex items-center gap-1.5 flex-1">-->
                                        <!--                                                    <v-select-->
                                        <!--                                                        :options="postCategories"-->
                                        <!--                                                        clearable-->
                                        <!--                                                        class=" w-full"-->
                                        <!--                                                        placeholder="Select Parent Post Category"-->
                                        <!--                                                        selectOnTab-->
                                        <!--                                                        v-model="postCategoryFormData.parent_id"-->
                                        <!--                                                        :reduce="(post_category) => post_category.id"-->
                                        <!--                                                    >-->
                                        <!--                                                    <template v-slot:no-options>-->
                                        <!--                                                        <span></span>-->
                                        <!--                                                    </template>-->
                                        <!--                                                </v-select>-->
                                        <!--                                            </div>-->
                                        <!--                                        </div>-->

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
