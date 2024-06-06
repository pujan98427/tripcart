<script setup lang="ts">

import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Button from "@/components/Button.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import { computed, onMounted, reactive, ref } from "vue";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { Image, ImageValidation } from "@/services/gallery/types.ts";
import {createToaster} from "@/toast";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const toast = createToaster();
const store = useGalleryStore();

const selectedImages = reactive([]);
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
const imageModal = ref(false);
const imageInfoSubmitting = ref(false);
const imageUploading = ref(false);
const insertingImage = ref(false);
const upload_in_progress = ref(false);
const fileInput = ref(null);
const growth = ref(0);
const filesArray = ref([]);
const imageId = ref(null);
const imageUrls = ref([]);
const selectedImage = ref<Image>(null);
const validationErrors = ref<ImageValidation>(<ImageValidation>{});
const clickedImage = ref(null);
const galleryFormData = ref<Image>(<Image>{});
const galleryImages = computed(() => {
    return store.getGalleryImages;
});
const props = defineProps({
    title: {
        type: String,
        default(){
            return 'Select Image'
        }
    },
    selectMultiple: {
        type: Boolean,
        default(){
            return false
        }
    },
    fullHeight: {
        type: Boolean,
        default(){
            return true
        }
    },
});
const emit = defineEmits(["fileSelected"]);
defineExpose({ openDialog });

function openDialog() {
    imageModal.value = true;
}

function closeModal() {
    document.body.classList.remove("overflow-hidden");
    imageModal.value = false;
}

function handleTabChange(event: any) {
    galleryDirective.selectedOption = event.target.value;
}

function closeFeaturedImageModal(){
    closeModal();
}

const previewImages = () => {
    upload_in_progress.value = true;
    const files = fileInput.value.files;
    growth.value = Math.ceil(100/files.length);
    imageUrls.value = [];
    filesArray.value = [];

    for (let i = 0; i < files.length; i++) {
        const file = files[i];
        const imageUrl = URL.createObjectURL(file);
        imageUrls.value.push(imageUrl);
        filesArray.value.push(file);
    }
};

const removeUploadedImage = (index: number) => {
    imageUrls.value.splice(index, 1);
    filesArray.value.splice(index, 1);
};

const removeUploadedImageDestination = (index: number) => {
    selectedImage.value = null;
    removeUploadedImage(index);
    validationErrors.value = <ImageValidation>{};
};

async function updateImageInformation(){
    try{
        imageInfoSubmitting.value = true;
        const response = await store.dispatchUpdateImageInfo(imageId.value, galleryFormData.value);
        if(response){
            await store.dispatchGetGalleryImages();
            toggleAttachmentDetail(galleryFormData.value);
            toast.success(response.data.message);
        }
    }catch (error) {
        validationErrors.value = error.response.data.errors;
    }finally {
        imageInfoSubmitting.value = false;
    }
}

const dropImagesGallery = async (event: DragEvent) => {
    await imageDrop(event);
    await uploadFilesInGallery();
};

async function imageDrop(event: DragEvent) {
    const files = event.dataTransfer.files;

    for (let i = 0; i < files.length; i++) {
        if (["image/jpeg", "image/png", "image/jpg"].includes(files[i].type)) {
            imageUrls.value.push(URL.createObjectURL(files[i]));
            filesArray.value.push(files[i]);
        }
    }
}

const uploadFilesInGallery = async () => {
    try{
        imageUploading.value = true;
        const formData = { images: filesArray.value}
        const config = {
            headers: { "Content-Type": "multipart/form-data" },
            onUploadProgress: function(progressEvent) {
                var percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total)
                console.log(percentCompleted)
            }
        }
        const response = await store.dispatchUploadGalleryImages(formData, config);
        if(response){
            toast.success(response.data.message)
            galleryDirective.selectedOption = "library";
            await store.dispatchGetGalleryImages();
            filesArray.value = []
            imageUrls.value = []
        }
    }catch (error){
        if (error.response.status === 413){
            toast.error('Failed to upload file. File size too large.');
        }else{
            toast.error(error.response.data.message);
        }
    }finally {
        imageUploading.value = false;
    }
};

async function selectThisImage(image: Image) {
    insertingImage.value = true;
    selectedImage.value = image;
    imageModal.value = false;
    galleryFormData.value = <Image>{};

    if (props.selectMultiple){
        emit("fileSelected", selectedImages);
    }else{
        emit("fileSelected", selectedImage.value);
    }
    insertingImage.value = false;
}

const toggleAttachmentDetail = (image: Image) => {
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

    const imageIds = image.id;
    if (props.selectMultiple){
        if (selectedImages.map((img) => img.id).includes(imageIds)) {
            let i = selectedImages.map(item => item.id).indexOf(imageIds) // find index of your object
            selectedImages.splice(i, 1)
        }else{
            selectedImages.push(image)
        }
    }else{
        imageId.value = image.id;
    }
};
</script>

<template>
    <Modal
        v-if="imageModal"
        :title="props.title"
        :max-width="'max-w-screen relative bg-white rounded-2xl'"
        :max-height="'!static pb-24'"
        :full-height="fullHeight"
        @close-modal="closeFeaturedImageModal">
        <div class="flex mt-6">
            <span class="">
                <input id="galleryLibrary"
                       v-model="galleryDirective.selectedOption"
                       class="hidden peer"
                       type="radio" value="library"
                       @change="handleTabChange" />
                <label class="block pb-3.5 cursor-pointer text-sm font-semibold border-b-2 text-base-50 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-1" for="galleryLibrary">
                    Media Library
                </label>
            </span>
            <span class="">
                <input id="galleryUpload"
                       v-model="galleryDirective.selectedOption"
                       class="hidden peer" type="radio" value="upload"
                       @change="handleTabChange" />
                <label class="block pb-3.5 cursor-pointer text-sm font-semibold text-base-50 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-6" for="galleryUpload">
                    Upload Files
                </label>
            </span>
        </div>
        <div class="border-b border-base-30 mb-6"></div>
        <div v-if="galleryDirective.selectedOption ==='library'">
            <template v-if="galleryImages.length > 0">
                <div class="flex gap-6">
                    <div class="flex-1">
                        <ul class="flex flex-wrap gap-4">
                            <li v-for="(image, key) in galleryImages"
                                :key="key"
                                class="h-full w-full cursor-pointer rounded-xl"
                                :class="galleryDirective.attachmentDetail && imageModal ? 'flex-[1_0_calc(100%_/_8)] max-w-[calc(100%_/_7)]' : 'flex-[1_0_calc(100%_/_10)] max-w-[calc(100%_/_10)]'">
                                <div class="relative rounded-lg" @click="toggleAttachmentDetail(image)">
                                    <div v-if="!props.selectMultiple" class="absolute top-0 right-0 left-0 bottom-0 z-10">
                                        <input name="destinationImage"
                                               :id="image.id.toString()"
                                               :value="image"
                                               v-model="clickedImage"
                                               class="peer hidden"
                                               type="radio" />
                                        <label :for="image.id.toString()"
                                               class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                               :class="clickedImage == image.id ? 'border-primary-100 border-[5px] ' : ''"></label>
                                    </div>
                                    <input
                                        :id="image.id.toString()"
                                        :checked="selectedImages.map((img) => img.id).includes(image.id)"
                                        :value="image"
                                        class="hidden peer" type="checkbox"
                                    />
                                    <label :for="image.id.toString()" class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"></label>

                                    <div class="before:content-[''] before:block before:pt-[70%] rounded-lg">
                                        <div class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden">
                                            <div class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4">
                                                <img :alt="image.alt_text" v-lazy="{ src: image.path}" class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <transition enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95">

                        <div class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6" v-if="galleryDirective.attachmentDetail &&imageModal">
                            <div class="flex items-center justify-between">
                                <h4 class="text-lg text-base-90">
                                    Details
                                </h4>
                                <button class="text-alert-red hover:opacity-70 " @click="galleryDirective.attachmentDetail = false">
                                    <CrossSvg />
                                </button>
                            </div>
                            <div class="my-4 border-base-30 border-b"></div>
                            <div class="space-y-3">
                                <div class="flex text-sm justify-between gap-3">
                                    <label class="basis-[102px]">File name:</label>
                                    <strong class="flex-1 text-right">{{galleryFormData.title }}</strong>
                                </div>
                                <div class="flex text-sm justify-between gap-3">
                                    <label class="basis-[102px]">File size:</label>
                                    <strong class="flex-1 text-right">{{galleryFormData.size }}</strong>
                                </div>
                                <div class="flex text-sm justify-between gap-3">
                                    <label class="basis-[102px]">Uploaded on:</label>
                                    <strong class="flex-1 text-right">{{galleryFormData.created_at }}</strong>
                                </div>
                                <div class="flex text-sm justify-between gap-3">
                                    <label class="basis-[102px]">Dimensions:</label>
                                    <strong class="flex-1 text-right" v-if="galleryFormData.width && galleryFormData.height">
                                        {{galleryFormData.width }} x {{galleryFormData.height }}
                                    </strong>
                                </div>
                            </div>
                            <div class="my-6 border-base-30 border-b"></div>
                            <form @submit.prevent="updateImageInformation">
                                <div class="">
                                    <div class="space-y-4">
                                        <div class="">
                                            <label for="title" class="text-sm font-medium text-base-100">File Name</label>
                                            <Input type="text"
                                                   placeholder="Enter Image Alt Text"
                                                   class="w-full mt-1.5"
                                                   v-model="galleryFormData.title" />
                                            <ValidationError v-if="validationErrors.title" :errors="validationErrors.title" />
                                        </div>
                                        <div class="">
                                            <label for="title" class="text-sm font-medium text-base-100">Alternative Text</label>
                                            <Input type="text" placeholder="Enter Image Alt Text" class="w-full mt-1.5"
                                                   v-model="galleryFormData.alt_text" />
                                        </div>
                                        <div class="">
                                            <label for="title" class="text-sm font-medium text-base-100">Caption</label>

                                            <textarea
                                                class="mt-1.5 w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                                v-model="galleryFormData.caption"
                                                cols="50"
                                                placeholder="Enter Image Caption"
                                                v-autoResize></textarea>
                                        </div>
                                        <div class="text-right">
                                            <Button classes="py-[7px] px-6 inline-flex" type="submit"><spinner-svg1 class="mr-1 mt-1" v-if="imageInfoSubmitting"/>Update</Button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </transition>
                </div>
            </template>
        </div>
        <div v-if="galleryDirective.selectedOption === 'upload'" class="">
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

                            <label for="gallery-upload"
                                   @dragover.prevent="() => {}"
                                   @dragleave.prevent="() => {}"
                                   @drop.prevent="dropImagesGallery($event)">
                                <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
                                                <span class="inline-block text-center text-primary-100">
                                                    <UploadSvg />
                                                </span>
                                    <p class="text-sm mt-3">
                                        <span class="font-semibold text-primary-100">Click to upload</span>
                                        or drag and drop
                                    </p>
                                    <p class="text-xs mt-1">
                                        PNG, JPG, Max
                                        upload size 2MB.
                                    </p>
                                </div>
                            </label>
                        </div>
                        <template v-if="imageUrls.length > 0">
                            <ul class="flex flex-wrap gap-4 mt-4">
                                <li v-for="(url, index) in imageUrls" :key="url" class="flex-[0_0_165px] h-full w-full cursor-pointer rounded-xl">
                                    <div class="relative rounded-lg">
                                        <button class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                                type="button"
                                                @click="removeUploadedImageDestination(index)">
                                            <DeleteSvg />
                                        </button>
                                        <div class="before:content-[''] before:block before:pt-[70%] rounded-lg">
                                            <div class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden">
                                                <div class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4">
                                                    <img alt="Preview" v-lazy="{ src: url}" class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"/>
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
        <div class="fixed w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right  border-t border-base-30 pr-16"
             v-if="galleryDirective.selectedOption === 'library'">
            <Button classes="py-[7px] px-6 inline-flex"
                    @click="selectThisImage(galleryFormData)"><spinner-svg1 class="mr-1 mt-1" v-if="insertingImage"/>Insert</Button>
        </div>
        <div class="fixed  w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right  border-t border-base-30 pr-16"
             v-if="galleryDirective.selectedOption === 'upload' && imageUrls.length > 0">
            <Button classes="py-[7px] px-6 inline-flex" type="submit" @click="uploadFilesInGallery">
                <spinner-svg1 class="mr-1 mt-0.5" v-if="imageUploading"/>Upload
            </Button>
        </div>
    </Modal>
</template>

<style scoped>

</style>
