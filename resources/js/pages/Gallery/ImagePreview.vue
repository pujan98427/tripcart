<script setup lang="ts">

import Modal from "@/components/Modal.vue";
import Input from "@/components/Input.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import { ref } from "vue";
import { Image } from "@/services/gallery/types.js";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { createToaster } from "@/toast";
import DeleteModal from "@/components/DeleteModal.vue";
import UpdateImage from "@/pages/Gallery/UpdateImage.vue";

const image = defineModel<Image>("image");
const dialog = defineModel("openDialog");
const deleteSubmitting = ref(false);
const showDeleteModal = ref(false);
const store = useGalleryStore();
const toast = createToaster();
const deletableId = ref([]);

function closeModal() {
    document.body.classList.remove("overflow-hidden");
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
                        <ButtonOutlinePrimary class="py-[11px] px-6 whitespace-nowrap" @click="copyUrl(image.path)">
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
                <update-image v-model:image="image"/>
            </div>
            <DeleteModal v-if="showDeleteModal" @confirmDelete="confirmDelete" @cancelDelete="closeDelete" :submitting="deleteSubmitting"/>
        </Modal>
    </transition>
</template>

<style scoped>

</style>
