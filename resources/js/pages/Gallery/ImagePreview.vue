<script setup lang="ts">

import Modal from "@/components/Modal.vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import ValidationError from "@/components/ValidationError.vue";
import { ref } from "vue";
import { ValidationErrorType } from "@/services/gallery/types.js";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { createToaster } from "@/toast";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import DeleteModal from "@/components/DeleteModal.vue";

const ValidationErrors = ref<ValidationErrorType>(<ValidationErrorType>{});
const imageModel = defineModel('image');
const dialog = defineModel('openDialog');
const submitting = ref(false);
const deleteSubmitting = ref(false);
const showDeleteModal = ref(false);
const store = useGalleryStore();
const toast = createToaster();
const deletableId = ref([]);

function closeModal() {
    document.body.classList.remove('overflow-hidden');
    dialog.value = false;
}

function openDeleteDialog(imageId) {
    deletableId.value = [imageId];
    showDeleteModal.value = true;
}

const closeDelete = async () => {
    deleteSubmitting.value = false;
    deletableId.value = [];
    showDeleteModal.value = false;
};

function copyUrl(path) {
    navigator.clipboard.writeText(path);
    toast.success("URL copied successfully.");
}

const confirmDelete = async () => {
    try {
        deleteSubmitting.value = true;
        if (deletableId.value.length > 0) {
            const formData = { image_ids: deletableId.value, };
            const response = await store.dispatchDeleteGalleryImage(formData);
            if (response){
                toast.success(response.data.message);
            }
        }
    }catch (e) {
        toast.success("Unable to delete images");
    }finally {
        await closeDelete();
        await store.dispatchGetGalleryImages();
        closeModal();
    }
};

const updateImageInformation = (async () => {
    try{
        submitting.value = true;
        await store.dispatchUpdateImageInfo(imageModel.value.id, imageModel.value)
        toast.success("Image Info updated successfully");
    }catch (error){
        ValidationErrors.value = error.response.data.errors;
        toast.error("Unable to update image info.");
    }finally {
        submitting.value = false;
    }
});
</script>

<template>
    <transition enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95">
        <Modal v-if="openDialog" title="Edit File" :maxHeight="''" :maxWidth="'max-w-[1063px]'" @closeModal="closeModal">
            <div class="my-4 border-t border-base-20"></div>
            <div class="flex gap-5">
                <div class="flex-1 h-full">
                    <figure class="">
                        <img alt="" v-lazy="{ src: image.path }" class="rounded-lg max-h-[630px] mx-auto"/>
                    </figure>
                    <fieldset class="mt-6 flex items-center gap-4">
                        <label class="basis-[59px] font-medium text-sm whitespace-nowrap">File URL:</label>
                        <Input type="url" id="galleryUrl" readonly v-model="image.path" class="text-sm text-base-50 bg-base-20 flex-1" />
                        <ButtonOutlinePrimary class="py-[7px] px-6 whitespace-nowrap" @click="copyUrl(image.path)">
                            Copy URL
                        </ButtonOutlinePrimary>
                    </fieldset>
                    <div class="my-6 border-base-30 border-b"></div>
                    <div class="text-center">
                        <a
                            :href="image.path"
                            download
                            class="underline-offset-4 text-sm hover:underline-offset-[6px] underline text-base-100 hover:text-base-100/90">
                            Download file
                        </a>
                        <button
                            @click="openDeleteDialog(image.id)"
                            class="underline-offset-4 text-sm hover:underline-offset-[6px] underline text-alert-red hover:text-alert-red-100/90 ml-4 pl-4 border-l border-base-30">
                            Delete permanently
                        </button>
                    </div>
                </div>
                <div class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6">
                    <h4 class="text-lg text-base-90">Details</h4>
                    <div class="my-4 border-base-30 border-b"></div>
                    <div class="space-y-3">
                        <div class="flex text-sm justify-between gap-3">
                            <label class="basis-[102px]">File name:</label>
                            <strong class="flex-1 text-right">{{ image.title }}</strong>
                        </div>
                        <div class="flex text-sm justify-between gap-3">
                            <label class="basis-[102px]">File size:</label>
                            <strong class="flex-1 text-right">{{ image.size }}</strong>
                        </div>
                        <div class="flex text-sm justify-between gap-3">
                            <label class="basis-[102px]">Uploaded on:</label>
                            <strong class="flex-1 text-right">{{ image.created_at }}</strong>
                        </div>
                        <div class="flex text-sm justify-between gap-3">
                            <label class="basis-[102px]">Dimensions:</label>
                            <strong class="flex-1 text-right" v-if="image.width && image.height">{{ image.width }} x {{ image.height }}</strong>
                        </div>
                    </div>
                    <div class="my-6 border-base-30 border-b"></div>
                    <form @submit.prevent="updateImageInformation">
                        <div class="">
                            <div class="space-y-4">
                                <div class="">
                                    <label for="title" class="text-sm font-medium text-base-100">File Name</label>
                                    <Input type="text" placeholder="Enter Image Alt Text" class="w-full mt-1.5" v-model="image.title" />
                                    <ValidationError v-if="ValidationErrors.title" :errors="ValidationErrors.title" />
                                </div>
                                <div class="">
                                    <label for="title" class="text-sm font-medium text-base-100">Alternative Text</label>
                                    <Input type="text" placeholder="Enter Image Alt Text" class="w-full mt-1.5" v-model="image.alt_text" />
                                    <ValidationError v-if="ValidationErrors.alt_text" :errors="ValidationErrors.alt_text" />
                                </div>
                                <div class="">
                                    <label for="title" class="text-sm font-medium text-base-100">Caption</label>

                                    <textarea
                                        class="mt-1.5 w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                        v-model="image.caption"
                                        cols="50"
                                        placeholder="Enter Image Caption"
                                        v-autoResize></textarea>
                                    <ValidationError v-if="ValidationErrors.caption" :errors="ValidationErrors.caption" />
                                </div>
                                <div class="text-right">
                                    <Button classes="py-[7px] px-6 inline-flex" type="submit"><spinner-svg1 class="mr-1 mt-0.5" v-if="submitting"/>Update</Button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <DeleteModal v-if="showDeleteModal" @confirmDelete="confirmDelete" @cancelDelete="closeDelete" :submitting="deleteSubmitting"/>
        </Modal>
    </transition>
</template>

<style scoped>

</style>
