<script lang="ts" setup>
import Button from "@/components/Button.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { useAuthStore } from "@/store/useAuthStore";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { onMounted, onUnmounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import {
    getDestinationBySlug,
    getParentDestination,
    patchDestination,
    removeDestinationImage,
} from "@/services/trip";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { getSeoData } from "@/services/seo";
import { Image } from "@/services/gallery/types.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useAccountStore } from "@/store/account.store.ts";
import Editor from "@/components/Editor.vue";
import Marker from "@editorjs/marker";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import { useEventBus } from "@/eventBus";
import PreviewLink from "@/components/PreviewLink.vue";
import { getAllTools } from "@/editorjs/editorTools.ts";
import { routes } from "vue-router/auto-routes";
const { emitEvent, onEvent, offEvent } = useEventBus();

const authStore = useAuthStore();
const toast = createToaster();
const route = useRoute();
const router = useRouter();
const accountStore = useAccountStore();
const selectedEditorTools = getAllTools(["nestedList"]);

const parentSlug = ref("");
const routeSlug = ref(null);
const parentDestinations = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const loaded = ref(false);
const isDestinationDraft = ref(false);
const isParentDestination = ref(false);
let seoSelectedImage = ref({ facebook: null, twitter: null });
let seoSocialType = ref(null);
const selectedImage = ref(null);
const destinationSeo = ref(false);
const formData = ref<FormDataInterface>({
    id: null,
    name: "",
    slug: "",
    old_slug: "",
    is_active: true,
    parent_id: null,
    description: null,
});
const originalImageId = ref(null);
const seoImage = ref(null);
let submitting = ref(false);
interface FormDataInterface {
    id: number;
    name: string;
    slug: string;
    old_slug?: string;
    is_active: boolean;
    parent_id?: string | number | null;
    description: string;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    is_active: Array<string>;
    slug: Array<string>;
    description: Array<string>;
    images: Array<string>;
    parent_id: Array<string>;
}

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    is_active: [],
    slug: [],
    description: [],
    images: [],
    parent_id: [],
});

onMounted(() => {
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
    routeSlug.value = route.params.slug;
    fetchParentDestinations();
    fetchSingleDestination();
    fetchSeo();
});
onUnmounted(() => {
    offEvent("removeSeoSelectedImage");
});
const generateSlug = (name): string => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "")
        .replace(/-{2,}/g, "-");
};

watch(
    () => formData.value.slug,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchParentDestinations = async () => {
    try {
        const response = await getParentDestination();
        let destinations = response.data.data.destinations.filter(
            (item) => item.slug !== routeSlug.value,
        );
        parentDestinations.value = destinations;
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const fetchSingleDestination = async () => {
    loaded.value = false;
    try {
        const response = await getDestinationBySlug(routeSlug.value);
        formData.value = response.data.data.destination;
        parentSlug.value = response.data.data.destination?.parent_slug;
        isParentDestination.value =
            response.data.data.destination.parent_id == null ? true : false;
        if (response.data.data.destination.image_id) {
            const imageId = response.data.data.destination.image_id;
            selectedImage.value = {
                id: imageId,
                path: response.data.data.destination.image,
            };
            originalImageId.value = imageId;
        }
    } catch (error) {
        toast.error("Unable to fetch data");
    } finally {
        loaded.value = true;
    }
};

const updateDestination = async () => {
    try {
        submitting.value = true;
        const form = new FormData();
        form.append("_method", "PUT");
        form.append("name", formData.value.name);
        form.append("old_slug", formData.value.old_slug);
        form.append("slug", formData.value.slug);
        form.append("description", JSON.stringify(formData.value.description));
        form.append("is_active", isDestinationDraft.value ? "0" : "1");
        form.append("parent_id", formData.value.parent_id?.toString() ?? "");
        form.append("gallery_id", selectedImage.value?.id ?? "");

        if (
            originalImageId.value &&
            originalImageId.value != selectedImage.value?.id
        ) {
            form.append("previous_image_id", originalImageId.value ?? "");
        }

        const response = await patchDestination(formData.value.old_slug, form);
        validationErrors.value = {
            name: [],
            is_active: [],
            description: [],
            slug: [],
            images: [],
            parent_id: [],
        };
        if (response.status == 200){
        //update route slug in the route
            router.replace({
                name: 'update-destination',
                params: { slug: formData.value.slug }
            })
        }
        toast.success("Updated successfully");
    } catch (error) {
        validationErrors.value = error.response?.data?.errors;
    } finally {
        submitting.value = false;
    }
};

const fetchSeo = async () => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    } catch (e) {
        console.log(e.message);
    }
};

const removeImageFromGallery = async (id: number) => {
    if (originalImageId.value && originalImageId.value == id) {
        try {
            const response = await removeDestinationImage({
                image_id: id,
                slug: routeSlug.value,
            });
            originalImageId.value = "";
            toast.success("Deleted successfully");
        } catch (error) {
            toast.error("Unable to delete image");
        }
    }
    removeSelectedImage();
    validationErrors.value.images = [];
};

function selectThisImage(image: Image, socialType = null) {
    seoSocialType.value = socialType;
    if (seoSocialType.value) {
        seoSelectedImage.value[seoSocialType.value] = image;
    } else {
        selectedImage.value = image;
    }
}

/*
 * callback function from PageSeoSetting component. Returns Tab Key *socialType* (facebook, twitter)
 * to open the image gallery dialog
 */
function toggleSeoImageDialog(socialType: string) {
    seoImage.value.openDialog(socialType);
}

const removeSelectedImage = () => {
    selectedImage.value = null;
};

const removeSeoSelectedImage = (socialType: string) => {
    seoSelectedImage.value[socialType] = null;
};

function toggleSeoModal() {
    destinationSeo.value = !destinationSeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    destinationSeo.value = false;
    seoSocialType.value = null;
}

const updateSlug = (slug: string) => {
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
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                    <div class="">
                        <form
                            class=""
                            v-if="loaded"
                            @submit.prevent="updateDestination"
                        >
                            <div class="flex justify-between gap-4">
                                <div class="flex items-center">
                                    <router-link
                                        :to="{ name: 'destination-listing' }"
                                        class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                                    >
                                        <ArrowLeftSvg />
                                    </router-link>
                                    <input
                                        v-model="formData.name"
                                        autofocus
                                        class="text-3xl openInput text-base-100 font-medium p-1 w-full"
                                        placeholder="Destination Name"
                                        type="text"
                                    />
                                </div>
                                <div class="flex items-center gap-4">
                                    <PreviewLink
                                        :url="`${authStore.user.agency_domain}/${seoData.destination}${parentSlug ? `/${parentSlug}` : ''}/${formData.slug}/`"
                                    />
                                    <button
                                        @click.prevent="toggleSeoModal"
                                        class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm whitespace-nowrap font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
                                    >
                                        <span><RankSvg /></span>
                                        SEO
                                    </button>
                                </div>
                            </div>
                            <ValidationError
                                v-if="validationErrors"
                                :errors="validationErrors.name"
                            />
                            <div class="border-b border-base-20 my-6"></div>
                            <div class="flex flex-col lg:flex-row gap-4 lg:gap-10">
                                <div class="flex-1 space-y-4 lg:space-y-6">
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4 w-full"
                                    >
                                        <div
                                            class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="email_address"
                                                >Slug</label
                                            >
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                :value="formData.slug"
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
                                                    v-if="validationErrors"
                                                    :errors="
                                                        validationErrors.slug
                                                    "
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="email_address"
                                            >
                                                Select Parent
                                            </label>
                                        </div>
                                        <div class="flex-1">
                                            <v-select
                                                :disabled="
                                                    formData.children.length
                                                "
                                                v-model="formData.parent_id"
                                                :options="parentDestinations"
                                                class="w-full text-sm"
                                                clearable
                                                :placeholder="
                                                    formData.children.length
                                                        ? 'Parent Destination'
                                                        : 'Select Parent Destination'
                                                "
                                                :reduce="
                                                    (parent_destination) =>
                                                        parent_destination.id
                                                "
                                            >
                                                selectOnTab>
                                                <template v-slot:no-options>
                                                    <span></span>
                                                </template>
                                            </v-select>
                                            <ValidationError
                                                :errors="
                                                    validationErrors.parent_id
                                                "
                                            />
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
                                            class="border-t destination-editor border-base-20 mt-4 pt-6 "
                                        >
                                            <Editor
                                                :note="formData.description"
                                                :tools="selectedEditorTools"
                                                :galleryImageTool="true"
                                                @save-note="saveNote"
                                            />
                                        </div>
                                    </div>

                                    <div class="border-b border-base-20"></div>


                                </div>
                                <div class="max-w-[352px] w-full">
                                    <div class="">
                                        <div
                                            class="inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-100"
                                                >Featured Image</label
                                            >
                                        </div>
                                        <div class="mt-1" v-if="!selectedImage">
                                            <div
                                                class="rounded p-4 cursor-pointer text-center border border-dark w-full"
                                                @click="
                                                    $refs.featuredImage.openDialog()
                                                "
                                            >
                                                <span
                                                    class="inline-block text-center text-primary-100"
                                                >
                                                    <UploadSvg />
                                                </span>
                                                <p class="text-sm">
                                                    <span
                                                        class="font-semibold text-primary-100"
                                                        >Open Image
                                                        Gallery</span
                                                    >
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
                                                    class="rounded-lg size-full object-cover"
                                                />
                                            </div>
                                            <div
                                                class="mt-4 flex items-center justify-center gap-4"
                                                v-if="selectedImage"
                                            >
                                                <Button
                                                    @click="
                                                        $refs.featuredImage.openDialog()
                                                    "
                                                >
                                                    Replace
                                                </Button>

                                                <Button
                                                    :danger="true"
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
                            <div class="border-b border-base-20 xl:hidden my-4"></div>
                            <div class="xl:pt-6">
                                        <Button
                                            class="flex"
                                            type="submit"
                                            @click="isDestinationDraft = false"
                                        >
                                            <spinner-svg1
                                                class="mr-1 mt-0.5"
                                                v-if="submitting"
                                            />Update
                                        </Button>
                                    </div>
                        </form>
                    </div>

                    <PageSeoSetting
                        v-if="destinationSeo"
                        :description="formData.description"
                        :page-id="formData.id"
                        :agency-id="accountStore.companyProfile.id"
                        :seoSelectedImage="seoSelectedImage"
                        :slug="formData.slug"
                        :title="formData.name"
                        :url="`${authStore.user.agency_domain}/${seoData.destination ?? ''}/${parentSlug ? `${parentSlug}/` : ''}${formData.slug}/`"
                        page-type="destination"
                        style="z-index: 99999"
                        @closeModal="closeSeoModal"
                        @openSeoGallery="toggleSeoImageDialog"
                        @selectSeoImage="selectThisImage"
                    />

                </div>
            </section>
        </main>

        <select-file
            ref="featuredImage"
            title="Featured Image"
            @file-selected="selectThisImage"
        />
        <select-file
            ref="seoImage"
            title="Featured Image"
            @file-selected="selectThisImage"
        />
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
<style>
.destination-editor .codex-editor__redactor{
    padding-bottom: 50px !important;
}

 .destination-editor .ce-toolbar__actions.ce-toolbar__actions--opened{
    display: flex;
    flex-direction: column;
 }
</style>
