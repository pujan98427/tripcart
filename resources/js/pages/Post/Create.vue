<script lang="ts" setup>
import Header from "./Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import Editor from "@/components/Editor.vue";
import { onMounted, ref, watch } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { useRoute, useRouter } from "vue-router";
import { debounce } from "lodash";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore.js";
import useImageModal from "@/composables/useImageModal.js";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import Input from "@/components/Input.vue";

const editTitle = ref(false);
const slug = ref(null);
const route = useRoute();
const btnText = ref("Create");
const createMode = ref(true);
const loaded = ref(false);
const router = useRouter();
const toast = createToaster();
const seoData = ref<Array<any>>([]);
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
    uploadInGallery
} = useGalleryFunctions();
const clickedImage = ref(null);
const ErrorModal = ref(false);
const originalImageId = ref(null);

interface FormDataInterface {
    id: number;
    title: string;
    slug: string;
    status: boolean;
    description: object;
    gallery_id: string;
    published_date: string;
}

interface ValidationErrorsInterface {
    title?: Array<string>;
    description?: Array<string>;
    author_id?: Array<string>;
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
    description: {},
    gallery_id: "",
    published_date: defaultPublishedDate()
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    description: [],
    author_id: []
});

onMounted(() => {
    slug.value = route.params.slug;
    fetchSeo();
    // getGalleryImages();
    if (typeof slug.value != "undefined") {
        fetchPost(slug.value);
        btnText.value = "Update";
        createMode.value = false;
    } else {
        loaded.value = true;
    }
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
        if (typeof slug.value == "undefined") {
            formData.value.slug = generateSlug(newName);
        }
    }, 600)
);

watch(
    () => formData.value.slug,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600)
);

const fetchPost = (slug: string): void => {
    loaded.value = false;
    axios
        .get(`/api/v1/posts/${slug}`)
        .then((response: AxiosResponse) => {
            formData.value = response.data.data.activity;
            loaded.value = true;
            if (response.data.data.activity.image_id) {
                const imageId = response.data.data.activity.image_id;
                selectedImage.value = {
                    id: imageId,
                    path: response.data.data.activity.image
                };
                originalImageId.value = imageId;
            }
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error("Unable to fetch data");
        });
};

const createPost = (): void => {
    formData.value.description = JSON.stringify(formData.value.description);
    formData.value.gallery_id = selectedImage.value?.id ?? "";
    axios
        .post("/api/v1/post", { ...formData.value })
        .then((response: AxiosResponse) => {
            toast.success("Created successfully");
            router.push({ name: "activity" });
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                // @ts-expect-error
                validationErrors.value = error.response.data.errors;
            }
        });
};

const updatePost = (): void => {
    formData.value.description = JSON.stringify(formData.value.description);
    formData.value.gallery_id = selectedImage.value?.id ?? "";
    if (
        originalImageId.value &&
        originalImageId.value != selectedImage.value?.id
    ) {
        formData.value.previous_image_id = originalImageId.value ?? "";
    }
    axios
        .put(`/api/v1/posts/${slug.value}`, { ...formData.value })
        .then((response: AxiosResponse) => {
            router.push({ name: "posts" });
            toast.success("Updated successfully");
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
        .catch((error) => {
        });
};
const saveNote = (note) => {
    formData.value.description = note;
};

const getFormName = () => {
    if (typeof route.params.slug != "undefined") {
        updatePost();
    } else {
        createPost();
    }
};

</script>
<template>
    <div class="bg-white min-h-full ">
        <Header />
        <main>

            <section class="">
                <div class="max-w-[1127px] px-8 bg-white ml-auto 2xl:mx-auto">

                    <div class="mt-14">
                        <!--                        <h2 class="text-48 openInput postTitle" placeholder="Add title" :contenteditable="true" autofocus>Sample Page</h2>-->
                        <input
                            v-model="formData.title"
                            autofocus
                            class="text-48 openInput postTitle block"
                            placeholder="Add Title"
                            type="text"
                        />
                        <span class="inline-flex items-center gap-4">
                            <span>
                                <router-link class="text-base-50" to="https://localhost/excurlo/">
                                    https://localhost/excurlo/<span v-if="!editTitle">{{ formData.slug}}</span>
                                </router-link>
                                <span v-if="editTitle" class="inline-flex gap-4 ml-2">
<!--                                    <span-->
<!--                                        class="border border-base-30 shadow-1 py-2 rounded px-4 min-w-[212px] inline-block"-->
<!--                                        :contenteditable="true">slug</span>-->
                                    <input
                                        class="border border-base-30 shadow-1 py-2 rounded px-4 min-w-[212px] inline-block"
                                        :contenteditable="true"
                                        v-model="formData.slug"
                                        type="text"
                                    >
                                    <span class="inline-flex gap-4 items-center ">
                                        <span class="cursor-pointer" @click="editTitle = !editTitle">
                                            <CheckedSvg class="w-4 h-4  text-alert-green hover:text-alert-green/90" />

                                        </span>
                                        <span class="cursor-pointer" @click="editTitle = !editTitle">
                                            <CrossSvg class="w-4 h-4 text-alert-red hover:text-alert-red/90" />
                                        </span>
                                    </span>
                                </span>
                            </span>
                            <span class="text-base-50 hover:text-primary-100 cursor-pointer"
                                  v-if="!editTitle"
                                  @click="editTitle = !editTitle"
                            >
                                <EditSvg />
                            </span>
                        </span>
                        <p class="text-base-50 mt-6 font-medium"><strong>{{ authStore.user.name }}</strong> published
                            this on <strong>{{ formData.published_date }}.</strong></p>
                        <div class="mt-14">
                            <Editor
                                :note="formData.description"
                                class=""
                                @save-note="saveNote"
                            />
                        </div>
                    </div>
                </div>
            </section>
        </main>

    </div>

</template>
<style lang="scss" scoped>
.postTitle:empty:before {
    content: "Add title";
    color: #7D89AF;
}
</style>
