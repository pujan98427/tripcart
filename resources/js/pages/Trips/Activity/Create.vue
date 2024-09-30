<script lang="ts" setup>
import Button from "@/components/Button.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { onMounted,onUnmounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "@/store/useAuthStore";
import RankSvg from "@/svgs/RankSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { createTripActivity, updateTripActivity, getTripActivity, deleteTripActivityImage} from "@/services/trip";
import { getSeoData } from "@/services/seo";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { Image } from "@/services/gallery/types.ts";
import Editor from "@/components/Editor.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import { useEventBus } from "@/eventBus";
import PreviewLink from "@/components/PreviewLink.vue";
import SeoAnalyzer from "@/pages/PageSeoSetting/SeoAnalyzer.vue";
const { emitEvent, onEvent, offEvent } = useEventBus();

const authStore = useAuthStore();
const toast = createToaster();
const route = useRoute();
const router = useRouter();
const accountStore = useAccountStore();

const slug = ref(null);
const seoData = ref<Array<any>>([]);
const loaded = ref(false);
const btnText = ref("Add");
const createMode = ref(true);
let seoSelectedImage = ref({ facebook: null, twitter: null, });
let seoSocialType = ref(null);
let submitting = ref(false);
const selectedImage = ref("");
const originalImageId = ref(null);
const activitySeo = ref(false);
const seoSnippets = ref(false);

interface FormDataInterface {
    id: number;
    name: string;
    slug: string;
    is_active: boolean;
    description: string;
    gallery_id: string;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    slug: Array<string>;
    is_active: Array<string>;
    description: Array<string>;
    images: Array<string>;
}

const formData = ref<FormDataInterface>({
    id: null,
    name: "",
    slug: "",
    is_active: true,
    description: "",
    gallery_id: "",
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    slug: [],
    is_active: [],
    description: [],
    images: [],
});

onMounted(() => {
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
    slug.value = route.params.slug;
    fetchSeo();
    if (typeof slug.value != "undefined") {
        fetchActivity(slug.value);
        btnText.value = "Update";
        createMode.value = false;
    } else {
        loaded.value = true;
    }
});

onUnmounted(() => {
    offEvent("removeSeoSelectedImage");
});

const generateSlug = (name) => {
    return name.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '').replace(/-{2,}/g, '-');
};

watch(
    () => formData.value.name,
    debounce((newName) => {
        if (typeof slug.value == "undefined") {
            formData.value.slug = generateSlug(newName);
        }
    }, 600),
);

watch(
    () => formData.value.slug,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchActivity = async (slug: string): void => {
    try {
        loaded.value = false;
        const response = await getTripActivity(slug);
        formData.value = response.data.data.activity;
        if (response.data.data.activity.image_id) {
            const imageId = response.data.data.activity.image_id;
            selectedImage.value = {
                id: imageId,
                path: response.data.data.activity.image,
            };
            originalImageId.value = imageId;
        }
    }catch (e) {
        toast.error("Unable to fetch data");
    }finally {
        loaded.value = true;
    }
};

const createActivity = async () => {
    try {
        formData.value.description = JSON.stringify(formData.value.description);
        formData.value.gallery_id = selectedImage.value?.id ?? "";
        const response = await createTripActivity({ ...formData.value })
        createMode.value = false;
        btnText.value = "Update";
        slug.value = response.data.data.slug;
        toast.success("Created successfully");
        await router.replace({name: "update-activity", params: {slug: response.data.data.slug}});
        validationErrors.value = <ValidationErrorsInterface>{};
    }catch (error) {
        if (error.response?.status === 422) {
            validationErrors.value = error.response.data.errors;
        }
    }
};

const updateActivity = async () => {
    try {
        formData.value.description = formData.value.description;
        formData.value.gallery_id = selectedImage.value?.id ?? "";
        if (
            originalImageId.value &&
            originalImageId.value != selectedImage.value?.id
        ) {
            formData.value.previous_image_id = originalImageId.value ?? "";
        }
        const response = await updateTripActivity(slug.value, { ...formData.value })
        toast.success("Updated successfully");

    }catch (error) {
        validationErrors.value = error.response.data.errors;
    }
};

const fetchSeo = async () => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    }catch (e) {}
};

const getFormName = async () => {
    submitting.value = true;
    if (typeof route.params.slug != "undefined") {
        await updateActivity();
    } else {
        await createActivity();
    }
    submitting.value = false;
};

/**
 * Activity image handling
 */
const removeImageFromGallery = async (id) => {
    if (originalImageId.value && originalImageId.value == id) {
        try {
            const response = await deleteTripActivityImage({
                image_id: id,
                slug: slug.value,
            })
            removeSelectedImage();
            originalImageId.value = "";
            toast.success("Image deleted successfully");
        }catch (e) {
            toast.error("Unable to delete image");
        }
    }
    removeSelectedImage();
    validationErrors.value.images = [];
};

const removeSelectedImageActivity = (id): void => {
    if (typeof route.params.slug != "undefined") {
        removeImageFromGallery(id);
    } else {
        removeSelectedImage();
    }
};

function selectThisImage(image, socialType = null) {
    seoSocialType.value = socialType;
    if (socialType) {
        seoSelectedImage.value[socialType] = image;
    } else {
        selectedImage.value = image;
    }
}

const removeSelectedImage = () => {
    selectedImage.value = null;
};

function toggleSeoModal() {
    activitySeo.value = !activitySeo.value;
}
function handleSeoModal() {
    seoSnippets.value = !seoSnippets.value;
}
function closeSeoAnalyzer() {
    activitySeo.value = !activitySeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    seoSnippets.value = false;
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

const updateSlug = (slug) => {
    formData.value.slug = generateSlug(slug);
};
const saveNote = (note) => {
  formData.value.description = note;
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <div class="text-right mb-4"></div>
                    <form v-if="loaded" @submit.prevent="getFormName">
                        <div>
                            <div
                                class="flex items-center justify-between "
                            >
                                <router-link
                                  :to="{ name: 'activity-listing' }"
                                  class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                                >
                                  <ArrowLeftSvg />
                                </router-link>
                                <input
                                    v-model="formData.name"
                                    autofocus
                                    class="text-3xl text-base-100 openInput font-medium p-1 w-full"
                                    placeholder="Activity Name"
                                    type="text"
                                />
                                <div class="flex items-center gap-4" v-if="!createMode">
                                    <PreviewLink
                                        :url="`${
                                            authStore.user.agency_domain
                                        }/${seoData.activity ?? ''}/${
                                            formData.slug
                                        }/`"
                                        class="inline-block text-base-100 hover:text-primary-100 ml-1.5 cursor-pointer"
                                    >
                                    </PreviewLink>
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

                            <ValidationError :errors="validationErrors.name" />
                        </div>
                        <div class="border-b border-base-20 my-6"></div>
                        <div class="flex gap-10">
                            <div class="flex-1 space-y-6">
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
                                        <div class="flex items-center">
                                            <Input
                                                :value="`${formData.slug}`"
                                                @change="
                                                    updateSlug(
                                                        $event.target.value,
                                                    )
                                                "
                                                class=""
                                                type="text"
                                            />
                                        </div>
                                        <ValidationError
                                            :errors="validationErrors.slug"
                                        />
                                    </div>
                                </div>

                                <div class="w-full">
                                    <!-- field  -->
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
                                    </div>
                                  <div class="border-t border-base-20 mt-4 pt-6 min-h-[220]">
                                    <Editor
                                      :note="formData.description"
                                      @save-note="saveNote"
                                    />
                                  </div>
                                </div>

                                <div class="border-b border-base-20"></div>

                                <div class="pt-2">
                                    <Button class="flex" type="submit" @click="formData.is_active = true">
                                        <spinner-svg1 class="mr-1 mt-0.5" v-if="submitting"/>{{ btnText }}
                                    </Button>
                                </div>
                            </div>

                            <div class="max-w-[352px] w-full">
                                <!-- field  -->
                                <div class="">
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
                                            </div>
                                            <div class="mt-1" v-if="!selectedImage">
                                                <div
                                                    class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                                    @click="$refs.featuredImage.openDialog()">
                                                    <span class="inline-block text-center text-primary-100">
                                                        <UploadSvg />
                                                    </span>
                                                    <p class="text-sm">
                                                        <span class="font-semibold text-primary-100">Open Image Gallery</span>
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="mt-2">
                                                <div v-if="selectedImage" class="group mx-auto relative h-[198px] rounded-md overflow-hidden">
                                                    <img :src="selectedImage.path" class="rounded-lg w-full h-full object-cover" />
                                                </div>
                                                <div class="mt-4 flex items-center justify-center gap-4" v-if="selectedImage">
                                                    <Button @click="$refs.featuredImage.openDialog()">
                                                        Replace
                                                    </Button>

                                                    <Button :danger="true" @click="removeSelectedImageActivity(selectedImage.id)">Delete</Button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <PageSeoSetting
                    v-if="seoSnippets"
                    :description="formData.description"
                    :page-id="formData.id"
                    :agency-id="accountStore.companyProfile.id"
                    :seoSelectedImage="seoSelectedImage"
                    :slug="formData.slug"
                    :title="formData.name"
                    :url="`${authStore.user.agency_domain}/${
                        seoData.activity ?? ''
                    }/${formData.slug}/`"
                    page-type="activity"
                    style="z-index: 99999"
                    @closeModal="closeSeoModal"
                    @openSeoGallery="(socialType) => $refs.socialImage.openDialog(socialType)"
                    @selectSeoImage="selectThisImage"
                />
                <div
                        class="fixed top-[58px] bottom-0 right-0 left-0 w-auto z-[99998]"
                        v-if="activitySeo"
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
            </section>
        </main>

        <select-file ref="socialImage" title="Social Image" @file-selected="selectThisImage"/>
        <select-file ref="featuredImage" title="Featured Image" @file-selected="selectThisImage"/>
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
