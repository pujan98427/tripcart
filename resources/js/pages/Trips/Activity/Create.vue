<script lang="ts" setup>
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useAuthStore } from "@/store/useAuthStore";
import RankSvg from "@/svgs/RankSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { createTripActivity, updateTripActivity, getTripActivity, deleteTripActivityImage} from "@/services/trip";
import { getSeoData } from "@/services/seo";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { ToolTip } from "@/pages/Editor/helpers/editorAsideSvgImporter.ts";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useAccountStore } from "@/store/account.store.ts";

const authStore = useAuthStore();

const selectedImage = ref(null);
const ErrorModal = ref(false);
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
        formData.value.description = JSON.stringify(formData.value.description);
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
const saveNote = (note) => {
    formData.value.description = note;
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

const originalImageId = ref(null);

const removeImageFromGallery = async (id): void => {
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

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}

function selectThisImage(image, socialType = null) {
    seoSocialType = socialType;

    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        selectedImage.value = image;
        galleryFormData.value = <Image>{};
    }
}

const removeSelectedImage = () => {
    selectedImage.value = null;
};

const activitySeo = ref(false);

function toggleSeoModal() {
    activitySeo.value = !activitySeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    activitySeo.value = false;
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

const updateSlug = (slug) => {
    formData.value.slug = generateSlug(slug);
};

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
    created_at: "",
});

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="text-right mb-4"></div>
                    <form v-if="loaded" @submit.prevent="getFormName">
                        <div>
                            <div
                                class="flex items-center justify-between gap-4"
                            >
                                <input
                                    v-model="formData.name"
                                    autofocus
                                    class="text-3xl text-base-100 openInput font-medium p-1 w-full"
                                    placeholder="Activity Name"
                                    type="text"
                                />
                                <div class="flex items-center gap-4" v-if="!createMode">
                                    <a
                                        :href="`${
                                            authStore.user.agency_domain
                                        }/${seoData.activity ?? ''}/${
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

                            <ValidationError :errors="validationErrors.name" />
                        </div>
                        <div class="border-b border-base-20 my-6"></div>
                        <div class="flex gap-6">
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
                                    <div
                                        class="border-t border-base-20 mt-4 pt-6"
                                    >
                                        <Editor
                                            :note="formData.description"
                                            class=""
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
                                                <span
                                                    class="inline-block group text-base-50 relative"
                                                >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="max-w-[200px!important]"
                                                    :centerMode="true"
                                                >Recommended image size
                                                    425px x 425px</ToolTip
                                                >
                                            </span>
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

                <template v-for="(errors, index, position) in validationErrors.images">
                    <transition
                        enter-active-class="transition ease-out duration-100"
                        enter-from-class="transform opacity-0 scale-95"
                        enter-to-class="transform opacity-100 scale-100"
                        leave-active-class="transition ease-in duration-75"
                        leave-from-class="transform opacity-100 scale-100"
                        leave-to-class="transform opacity-0 scale-95"
                    >
                        <Modal v-if="ErrorModal" :max-width="'max-w-[444px]'" :maxHeight="'max-h-auto'" title="" @closeModal="closeModal2">
                            <div class="text-center">
                                <span class="inline-block p-2.5 rounded-full text-red-500 bg-red-200 pulse-alert shadow-[0_0_8px_8px_#fee2e2]">
                                    <DeleteAlertSvg />
                                </span>
                                <ul class="mt-6 space-y-3 inline-block">
                                    <li v-for="error in errors" :key="error" class="">
                                        <span class="border-b font-medium border-alert-red">-{{ error }}</span>
                                    </li>
                                </ul>
                            </div>
                        </Modal>
                    </transition>
                </template>

                <PageSeoSetting
                    v-if="activitySeo"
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
                    style="z-index: 9999"
                    @closeModal="closeSeoModal"
                    @openSeoGallery="(socialType) => $refs.featuredImage.openDialog(socialType)"
                    @removeSeoSelectedImage="removeSeoSelectedImage"
                    @selectSeoImage="selectThisImage"
                />
            </section>
        </main>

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
