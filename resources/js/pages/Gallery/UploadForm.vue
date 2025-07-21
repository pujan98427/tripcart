<script setup lang="ts">
import UploadSvg from "@/svgs/UploadSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import axios from "axios";
import { ref } from "vue";
import { useGalleryStore } from "@/store/gallery.store.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const props = defineProps({
    selectMultiple: {
        type: Boolean,
        default(){
            return false;
        }
    }
});
const filesArray = ref([]);
const progressArray = ref([]);
const cancelArray = ref([]);
const canceledIndex = ref([]);
let uploadErrors = ref([]);
let uploadedImages = ref([]);
const imageUrls = ref([]);
const ImageValidationErrors = ref({});
const uploadSubmitting = ref(false);
const growth = ref(0);
const fileInput = ref(null);

const store = useGalleryStore();

const emits = defineEmits(["fileUploaded", "uploading"]);

function imageDrop(event) {
    const files = event.dataTransfer.files;
    filesArray.value = [...files];
    for (let i = 0; i < files.length; i++) {
        imageUrls.value.push(URL.createObjectURL(files[i]));
    }
    uploadFilesInGallery();
}

function cancelUpload(index) {
    if (cancelArray.value[index]) {
        canceledIndex.value.push(index);
        cancelArray.value[index].cancel("Upload canceled by user."); // Cancel the ongoing Axios request
        cancelArray.value[index] = null; // Reset the cancelTokenSource
        uploadSubmitting.value = false;
    }
}

function formatBytes(bytes) {
    var marker = 1024; // Change to 1000 if required
    var decimal = 3; // Change as required
    var kiloBytes = marker; // One Kilobyte is 1024 bytes
    var megaBytes = marker * marker; // One MB is 1024 KB
    var gigaBytes = marker * marker * marker; // One GB is 1024 MB

    if(bytes < kiloBytes) return bytes + " Bytes"; // return bytes if less than a KB
    else if(bytes < megaBytes) return(bytes / kiloBytes).toFixed(decimal) + " KB";// return KB if less than an MB
    else if(bytes < gigaBytes) return(bytes / megaBytes).toFixed(decimal) + " MB"; // return MB if less than a GB
    else return(bytes / gigaBytes).toFixed(decimal) + " GB"; // return GB if less than a TB
}

function checkImageResolution(file) {
    return new Promise((resolve) => {
        const img = new Image();
        img.onload = function() {
            const width = img.width;
            const height = img.height;
            resolve({ width, height });
        };
        img.onerror = function() {
            resolve({ width: 0, height: 0 });
        };
        img.src = URL.createObjectURL(file);
    });
}

const uploadFilesInGallery = async () => {
    emits("uploading", true);
    uploadSubmitting.value = true;
    uploadErrors.value = [];
    uploadedImages.value = [];
    const requests = filesArray.value.map(async (file, index) => {
        let cancelTokenSource = axios.CancelToken.source();
        cancelArray.value[index] = cancelTokenSource;

        /*
         * Validate file type and size
         */
        if (!["image/webp", "image/png", "image/jpeg", "image/jpg"].includes(file.type)) {
            uploadErrors.value[index] = "Invalid file type. Only PNG, JPG, WEBP files are allowed.";
        }
        else if (file.size > 2097152) {
            uploadErrors.value[index] = "File size too large. Max size is 2MB.";
        }
        else {
            // Check image resolution
            const resolution = await checkImageResolution(file);
            if (resolution && resolution.width > 2600) {
                uploadErrors.value[index] = "Image width too large. Max width is 2600px.";
            }
            else {
                const formData = { images: [file] };
                let config = {
                    onUploadProgress: function(progressEvent) {
                        progressArray.value[index] = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                    },
                    headers: { "Content-Type": "multipart/form-data" },
                    cancelToken: cancelTokenSource.token
                };
                try {
                    const response = await store.dispatchUploadGalleryImages(formData, config);
                    if(response){
                        uploadedImages.value.push(response.data.data);
                        progressArray.value[index] = 100;
                    }
                } catch (error) {
                    progressArray.value[index] = 0;
                    uploadErrors.value[index] = error.response.data.message;
                }
            }
        }
    });
    Promise.all(requests).then(async () => {
        await store.dispatchGetGalleryImages();
        ImageValidationErrors.value = {};
        emits("fileUploaded", uploadedImages.value);
        uploadSubmitting.value = false;
        emits("uploading", false);
    });
};

const previewImagesGallery = () => {
    previewImages();
    uploadFilesInGallery();
};

const previewImages = () => {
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
</script>

<template>
    <form @submit.prevent="uploadFilesInGallery">
        <div class="">
            <div class="py-8 bg-white sticky top-0 z-10">
                <input :disabled="uploadSubmitting" id="gallery-upload" ref="fileInput" type="file" name="gallery-upload" accept="image/*" style="display: none" :multiple="props.selectMultiple" @change="previewImagesGallery" />

                <label for="gallery-upload" @dragover.prevent="() => {}"
                       @dragleave.prevent="() => {}" @drop.prevent="imageDrop($event)">
                    <div  class="rounded-lg py-6 py-14 cursor-pointer text-center border border-base-30 w-full">
                        <span v-if="uploadSubmitting" class="inline-block text-center text-primary-100"><SpinnerSvg1/></span>
                        <span v-else class="inline-block text-center text-primary-100"><UploadSvg /></span>
                        <p class="text-sm mt-3">
                            <span class="font-semibold text-primary-100">Click to upload</span>
                            or drag and drop
                        </p>
                        <p class="text-xs mt-1">PNG, JPG, WEBP, Max upload size 2MB.</p>
                    </div>
                </label>

            </div>
            <template v-if="imageUrls.length > 0">
                <ul class="mt-4 space-y-6">
                    <template v-for="(url, index) in imageUrls" :key="url">
                        <li  class="relative flex items-center gap-9" :class="cancelArray[index] == null ? 'hidden':''" >
                            <figure class="w-12 h-12">
                                <img v-lazy="{ src: url}" alt="Preview" class="rounded-md aspect-[1] object-cover text-sm"/>
                            </figure>
                            <div class="flex-1">
                                <div class="flex mb-2">
                                    <p v-if="filesArray[index]" class="text-sm text-gray-500 font-semibold flex-1" :title="filesArray[index].name">
                                        {{filesArray[index].name.substring(0,65)}}
                                        <span class="ml-2">{{formatBytes(filesArray[index].size)}}</span>
                                    </p>
                                    <CheckedSvg v-if="progressArray[index] === 100 && !uploadErrors[index]" class="ml-2 text-green-700"/>
                                    <button v-else  class="text-alert-red hover:alert-red/90" @click.prevent="cancelUpload(index)">
                                        <CrossSvg />
                                    </button>
                                </div>
                                <div class="bg-gray-300 rounded-full w-full h-2.5">
                                    <div
                                        :class="progressArray[index] === 100  ? uploadErrors[index]  ? 'bg-alert-red' : 'bg-alert-green' : 'bg-primary-100'"
                                        :style="progressArray[index] ? `width: calc((${progressArray[index]}% / 100)* 100);` : 'width: 0%'"
                                        class="h-full rounded-full  flex items-center relative ">
                                        <span class="absolute text-xs right-0.5 bg-white w-2 h-2 rounded-full"></span>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500 font-semibold flex-1 mt-2">
<!--                                    <span v-if="canceledIndex.includes(index)" class="text-red-500">Canceled</span>-->
                                    <span v-if="uploadErrors[index]" class="text-red-500">{{ uploadErrors[index] }}</span>
                                    <span v-else class="inline-flex">{{ progressArray[index] ?? 0 }}% done</span>
                                </p>
                            </div>

                        </li>
                    </template>
                </ul>
            </template>
        </div>
    </form>
</template>

<style scoped>

</style>
