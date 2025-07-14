<script setup lang="ts">
import Button from "@/components/Button.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { debounce } from "lodash";
import { onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { getParentDestination, saveDestination } from "@/services/trip";
import { getSeoData } from "@/services/seo";
import { Image } from "@/services/gallery/types.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import Editor from "@/components/Editor.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import { getAllTools } from "@/editorjs/editorTools.ts";

const toast = createToaster();
const router = useRouter();
const selectedEditorTools = getAllTools(["nestedList"]);

const selectedImage = ref(null);
let submitting = ref(false);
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
    parent_id: Array<string>;
}

const formData = ref<FormDataInterface>({
    name: "",
    is_active: true,
    slug: "",
    parent_id: "",
    description: "",
});
const validationErrors = ref<ValidationErrorsInterface>({
    parent_id: [],
    name: [],
    is_active: [],
    description: [],
    slug: [],
    images: []
});

onMounted(() => {
    fetchParentDestinations();
    fetchSeo();
});

const generateSlug = (name) => {
    return name.trim().toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '').replace(/-{2,}/g, '-');
};

watch(
    () => formData.value.name,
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
        submitting.value = true;
        const form = new FormData();
        form.append("name", formData.value.name);
        form.append("slug", formData.value.slug);
        form.append("description", JSON.stringify(formData.value.description));
        form.append("is_active", isDestinationDraft.value ? "0" : "1");
        form.append("parent_id", formData.value.parent_id ?? "");
        form.append("gallery_id", selectedImage.value?.id ?? "");

        const response = await saveDestination(form);
        router.push({
            name: "update-destination",
            params: { slug: formData.value.slug },
        });
        validationErrors.value = {
            name: [],
            is_active: [],
            description: [],
            slug: [],
            images: [],
            parent_id: [],
        };
        toast.success("Created successfully");
    }catch (error){
        validationErrors.value = error.response.data.errors;
    }finally {
        submitting.value = false;
    }
};

const fetchSeo = async () => {
    try{
        const response = await getSeoData();
        seoData.value = response.data.data;
    }catch (error){}
};

function selectThisImage(image: Image) {
    selectedImage.value = image;
}

const removeSelectedImage = () => {
    selectedImage.value = null;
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
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto ">
                    <div class="text-left">
                        <form @submit.prevent="createDestination">


                            <div class="flex items-center">
                              <router-link
                                :to="{ name: 'destination-listing' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                              >
                                <ArrowLeftSvg />
                              </router-link>
                                <input
                                    type="text"
                                    class="text-3xl openInput text-base-100 font-medium p-1 "
                                    placeholder="Destination Name"
                                    v-model="formData.name"
                                    autofocus
                                />
                            </div>
                            <ValidationError :errors="validationErrors.name" />
                            <div class="border-b border-base-20 my-6"></div>

                            <div class="flex flex-col lg:flex-row gap-4 lg:gap-10">
                                <div class="flex-1 space-y-4 lg:space-y-6">
                                    <div class="flex flex-col tablet-md:flex-row gap-4 w-full">
                                        <div class="tablet-md:basis-[248px] inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">Slug</label>
                                        </div>
                                        <div class="flex-1">
                                            <Input type="text" class="" :value="`${formData.slug}`" @change="updateSlug($event.target.value)" />
                                            <ValidationError :errors="validationErrors.slug" />
                                        </div>
                                    </div>

                                    <div class="flex flex-col tablet-md:flex-row gap-4" v-if="parentDestinations.length > 0">
                                        <div class="tablet-md:basis-[248px] inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">
                                                Select Parent
                                            </label>
                                        </div>
                                        <div class="flex-1">
                                            <v-select
                                              class="w-full text-sm"
                                              v-model="formData.parent_id"
                                              :options="parentDestinations"
                                              clearable
                                              selectOnTab
                                              placeholder="Select Parent Destination"
                                              :reduce="parent_destination => parent_destination.id">
                                            >
                                                <template v-slot:no-options>
                                                    <span></span>
                                                </template>
                                            </v-select>
                                          <ValidationError :errors="validationErrors.parent_id" />
                                        </div>
                                    </div>

                                    <div class="">
                                        <div class="inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">
                                                Description
                                            </label>
                                        </div>
                                      <div class="border-t destination-editor border-base-20 mt-4 pt-6 ">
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
                                        <div class="inline-flex items-center gap-1.5">
                                            <label for="email_address" class="text-sm font-semibold text-base-100">Featured Image</label>
                                        </div>
                                        <div class="mt-1" v-if="!selectedImage">
                                            <div class="rounded p-4 cursor-pointer text-center border border-dark w-full"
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
                                                <img :src="selectedImage.path" class="rounded-lg size-full object-cover object-center" />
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
                            <div class="border-b border-base-20 xl:hidden my-4"></div>
                            <div class="pt-2 xl:pt-6">
                                        <Button class="flex" type="submit" @click="isDestinationDraft = false">
                                            <spinner-svg1 class="mr-1 mt-0.5" v-if="submitting"/>Add
                                        </Button>
                                    </div>
                        </form>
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
<style>
.destination-editor .codex-editor__redactor{
    padding-bottom: 50px !important;
}

 .destination-editor .ce-toolbar__actions.ce-toolbar__actions--opened{
    display: flex;
    flex-direction: column;
 }
</style>
