<script setup lang="ts">
import { onMounted, reactive, ref } from "vue";
import TableLoader from "@/components/TableLoader.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { QuillEditor } from "@vueup/vue-quill";
import "@vueup/vue-quill/dist/vue-quill.snow.css";
import { createToaster } from '@/toast';
import Button from "@/components/Button.vue";
import ValidationError from "@/components/ValidationError.vue";
import { getGlobalEmail, removeGlobalEmailImage, saveGlobalEmail } from "@/services/trip";
import SelectFile from "@/pages/Gallery/SelectFile.vue";

const toast = createToaster();
interface EmailGlobal {
    image: string;
    footer_note: string;
    previous_image_id: number | string;
    gallery_id: number | string;
}
interface SequenceGlobalError {
    image?: Array<string>;
    footer_note?: Array<string>;
}
const isLoading = ref(false);
const emailGlobal = ref<EmailGlobal>({
    gallery_id: null,
    image: "",
    footer_note: "<p>This is an automated email. You are receiving this email because you booked a tour on our website.</p><p>© 2024 TripCart. All rights reserved.</p>",
    previous_image_id: ""
});

const sequenceGlobalErrors = ref<Array<SequenceGlobalError>>([]);
const originalImageId = ref(null);
const selectedImage = ref(null);

onMounted(async () => {
    try{
        const response = await getGlobalEmail();
        emailGlobal.value = response.data.data;
        if (response.data.data.image) {
            const imageId = response.data.data.image_id;
            selectedImage.value = {
                id: imageId,
                path: response.data.data.image,
            };
            originalImageId.value = imageId;
        }
    }catch (error) {
        toast.error(error.response.data.message);
    }finally {
        isLoading.value = false;
    }
});
const editorOptions = {
    theme:'snow',
    modules: {
        toolbar: [
            ["bold", "italic", "underline"],
            ["link"],
        ],
    },
};

const storeSequenceGlobal = async ()=>{
    try{
        if (originalImageId.value && originalImageId.value != selectedImage.value?.id) {
            emailGlobal.value.previous_image_id = originalImageId.value ?? "";
        }
        emailGlobal.value.gallery_id = selectedImage.value?.id ?? "";

        const response = await saveGlobalEmail(emailGlobal.value);
        originalImageId.value = response.data.data.image_id;
        toast.success(response.data.message);
    }catch (error) {
        sequenceGlobalErrors.value = error.response.data.errors;
        toast.error(error.response.data.message);
    }
};

const removeImageFromGallery = async (id): void => {
    if (originalImageId.value && originalImageId.value == id) {
        try{
            const response = await removeGlobalEmailImage({
                image_id: id,
            });
            removeSelectedImage();
            originalImageId.value = null;
            toast.success("Image deleted successfully");
        }catch (error) {
            toast.error("Unable to delete image");
        }
    }
    removeSelectedImage();
};

const removeSelectedImage = () => {
    selectedImage.value = null;
};

const removeSelectedImageEmail = (id): void => {
    removeImageFromGallery(id);
};

function selectThisImage(image) {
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
        created_at: "",
    };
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
    created_at: "",
});

const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
</script>
<template>
    <div  v-if="isLoading" class="mt-8">
        <TableLoader />
    </div>
    <div v-else class="flex gap-5 mt-6">
        <select-file ref="emailHeader" title="Email Header Image" @file-selected="selectThisImage"/>
        <div class="flex-1 space-y-6 pb-24">
            <!-- field -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="header_image"
                    >
                        Header Image</label
                    >
                    <span
                        class="inline-block group text-base-50 relative"
                    >
                        <HelpToolSvg />
                        <ToolTip
                            class="max-w-[200px!important]"
                            :centerMode="true"
                        >Recommended image size is 526x150px.</ToolTip
                        >
                    </span>
                </div>
                <div class="max-w-[352px] w-full">
                    <div class="">
                        <div class="mt-1" v-if="!selectedImage">
                            <div
                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                @click.prevent="$refs.emailHeader.openDialog()">
                                <span class="inline-block text-center text-primary-100">
                                    <UploadSvg />
                                </span>
                                <p class="text-sm">
                                    <span class="font-semibold text-primary-100">Open Image Gallery</span>
                                </p>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div
                                v-if="selectedImage"
                                class="group mx-auto relative max-h-[198px] rounded-lg overflow-hidden"
                            >
                                <img
                                    :src="selectedImage.path"
                                    class="rounded-lg w-full h-full object-cover"
                                />
                            </div>
                            <div class="mt-4 flex items-center justify-center gap-4" v-if="selectedImage">
                                <Button class="py-2.5 px-6" @click.prevent="$refs.emailHeader.openDialog()">
                                    Replace
                                </Button>

                                <Button :danger="true" type="button" @click="removeSelectedImageEmail(selectedImage.id)">
                                    Delete
                                </Button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label class="text-sm font-semibold text-base-100" for="footer_note">Footer Text</label>
                </div>
                <div class="flex-1">
                    <QuillEditor
                        id="editorquill"
                        theme="snow"
                        :options="editorOptions"
                        content-type="html"
                        style="min-height: 100px;font-size:14px !important;     font-family: inherit;"
                        v-model:content="
                            emailGlobal.footer_note
                        "
                    />
                    <ValidationError :errors="sequenceGlobalErrors.footer_note??[]" />
                </div>
            </div>
            <!-- field -->
            <Button class="py-2 px-6 mt-6" @click="storeSequenceGlobal">Save</Button>
        </div>
    </div>
</template>
