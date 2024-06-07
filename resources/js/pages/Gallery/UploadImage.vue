<script setup lang="ts">

import UploadSvg from "@/svgs/UploadSvg.vue";
import Modal from "@/components/Modal.vue";
import Input from "@/components/Input.vue";


</script>

<template>
    <Modal v-if="toggleMedia" title="Upload Your Media" :max-height="'max-h-auto'" @close-modal="closeUploadModal">
        <form @submit.prevent="uploadFilesInGallery">
            <div class="">
                <div class="mt-8">
                    <input id="gallery-upload" ref="fileInput" type="file" name="gallery-upload" accept="image/*" style="display: none" multiple @change="previewImagesGallery"/>
                    <label for="gallery-upload" @dragover.prevent="() => {}" @dragleave.prevent="() => {}" @drop.prevent="dropImagesGallery($event)">
                        <div class="rounded-lg py-6 py-14 cursor-pointer text-center border border-base-30 w-full">
                            <span class="inline-block text-center text-primary-100"><UploadSvg /></span>
                            <p class="text-sm mt-3">
                                <span class="font-semibold text-primary-100">Click to upload</span>or drag and drop
                            </p>
                            <p class="text-xs mt-1">PNG, JPG, Max upload size 2MB.</p>
                        </div>
                    </label>
                </div>
                <template v-if="imageUrls.length > 0">
                    <ul class="mt-4 space-y-6">
                        <li v-for="(url, index) in imageUrls" :key="url" class="">
                            <div class="relative flex items-center gap-16">
                                <div class="flex items-center gap-4">
                                    <figure class="w-8 h-8">
                                        <img alt="Preview" v-lazy="{ src: url}" class="rounded-full w-full h-full object-cover text-sm"/>
                                    </figure>
                                    <h3>{{filesArray[index].name}}</h3>
                                </div>
                                <div v-if="upload_in_progress" class="h-2 flex-1 w-full bg-primary-100 rounded-lg"></div>
                            </div>
                        </li>
                    </ul>
                </template>
            </div>
        </form>
    </Modal>
</template>

<style scoped>

</style>
