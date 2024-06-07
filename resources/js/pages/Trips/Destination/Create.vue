<script setup lang="ts">
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { onMounted, ref, watch, reactive } from "vue";
import { useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Modal from "@/components/Modal.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import { getParentDestination, saveDestination } from "@/services/trip";
import { getSeoData } from "@/services/seo";
import { ToolTip } from "@/pages/Editor/helpers/editorAsideSvgImporter.ts";
import { Image } from "@/services/gallery/types.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";

const ErrorModal = ref(false);
const imageId = ref(null);
const clickedImage = ref(null);
const selectedImage = ref(null);

const toast = createToaster();
const router = useRouter();
const parentDestinations = ref<Array<any>>([]);
const seoData = ref<Array<any>>([]);
const isDestinationDraft = ref(false);

interface FormDataInterface {
    name: string;
    is_active: boolean;
    slug: string;
    parent_id?: string | number | null;
    description: string;
}

interface ValidationErrorsInterface {
    name: Array<string>;
    is_active: Array<string>;
    description: Array<string>;
    slug: Array<string>;
    images: Array<string>;
}

const formData = ref<FormDataInterface>({
    name: "",
    is_active: true,
    slug: "",
    parent_id: "",
    description: "",
});

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    is_active: [],
    description: [],
    slug: [],
    images: [],
});

onMounted(() => {
    fetchParentDestinations();
    fetchSeo();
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
        formData.value.slug = generateSlug(newName);
    }, 600),
);

watch(
    () => formData.value.slug,
    debounce((newName) => {
        formData.value.slug = generateSlug(newName);
    }, 600),
);

const fetchParentDestinations = async () => {
    try {
        const response = await getParentDestination();
        parentDestinations.value = response.data.data.destinations;
    }catch(error){
        toast.error(error.response.data.message);
    }
};
const createDestination = async () => {
    try{
        const form = new FormData();
        form.append("name", formData.value.name);
        form.append("slug", formData.value.slug);
        form.append("description", JSON.stringify(formData.value.description));
        form.append("is_active", isDestinationDraft.value ? "0" : "1");
        form.append("parent_id", formData.value.parent_id.label ?? "");
        form.append("gallery_id", selectedImage.value?.id ?? "");

        const response = await saveDestination(form);
        router.push({
            name: "update-destination",
            params: { slug: formData.value.slug },
        });
        toast.success("Created successfully");
    }catch (error){
        validationErrors.value = error.response.data.errors;
    }
};

const fetchSeo = async () => {
    try{
        const response = await getSeoData();
        seoData.value = response.data.data;
    }catch (error){}
};

const saveNote = (note) => {
    formData.value.description = note;
};
function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}

function selectThisImage(image: Image) {
    selectedImage.value = image;
}

const removeSelectedImage = () => {
    selectedImage.value = null;
};

const updateSlug = (slug) => {
    formData.value.slug = generateSlug(slug);
};
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="text-left">
                        <form @submit.prevent="createDestination">
                            <div>
                                <input
                                    type="text"
                                    class="text-3xl openInput text-base-100 font-medium p-1 w-full"
                                    placeholder="Destination Name"
                                    v-model="formData.name"
                                    autofocus
                                />
                            </div>
                            <ValidationError :errors="validationErrors.name" />
                            <div class="border-b border-base-20 my-6"></div>

                            <div class="flex gap-8">
                                <div class="flex-1 space-y-6">
                                    <div class="flex flex-col tablet-md:flex-row gap-4 w-full">
                                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">Slug</label>
                                        </div>
                                        <div class="flex-1">
                                            <Input type="text" class="" :value="`${formData.slug}`" @change="updateSlug($event.target.value)" />
                                            <ValidationError :errors="validationErrors.slug" />
                                        </div>
                                    </div>

                                    <div class="flex flex-col tablet-md:flex-row gap-4" v-if="parentDestinations.length > 0">
                                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">
                                                Select Parent
                                            </label>
                                        </div>
                                        <div class="flex items-center gap-1.5 flex-1">
                                            <v-select class="w-full text-sm" v-model="formData.parent_id" :options="parentDestinations" clearable selectOnTab placeholder="Select Parent Destination">
                                                <template v-slot:no-options>
                                                    <span></span>
                                                </template>
                                            </v-select>
                                        </div>
                                    </div>

                                    <div class="">
                                        <div class="inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">
                                                Description
                                            </label>
                                        </div>
                                        <div class="border-t border-base-20 mt-4 pt-6 min-h-[220]">
                                            <Editor :note="formData.description" class="" @save-note="saveNote" />
                                        </div>
                                    </div>

                                    <div class="border-b border-base-20"></div>

                                    <div class="pt-2">
                                        <Button type="submit" @click="isDestinationDraft = false">
                                            Add
                                        </Button>
                                    </div>
                                </div>
                                <div class="max-w-[352px] w-full">
                                    <div class="">
                                        <div class="inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">Featured Image</label>
                                            <span class="inline-block group text-base-50 relative">
                                                <HelpToolSvg />
                                                <ToolTip class="max-w-[200px!important]" :centerMode="true">Recommended image size425px x 425px</ToolTip>
                                            </span>
                                        </div>
                                        <div class="mt-1" v-if="!selectedImage">
                                            <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                                 @click="$refs.featuredImage.openDialog()">
                                                <span class="inline-block text-center text-primary-100">
                                                    <UploadSvg />
                                                </span>
                                                <p class="text-sm">
                                                    <span class="font-semibold text-primary-100">Open Imag Gallery</span>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="mt-2">
                                            <div v-if="selectedImage" class="group mx-auto relative h-[198px] rounded-md overflow-hidden">
                                                <img :src="selectedImage.path" class="rounded-lg w-full h-full object-cover object-center" />
                                            </div>
                                            <div class="mt-4 flex items-center justify-center gap-4" v-if="selectedImage">
                                                <Button @click="$refs.featuredImage.openDialog()">
                                                    Replace
                                                </Button>

                                                <Button :danger="true" @click="removeSelectedImage">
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
