import { defineStore } from "pinia";
import { deleteGalleryImages, getGalleryImages, updateImageInfo, uploadGalleryImage } from "../services/gallery";
import type { Image } from '../services/gallery/types';
import useImageModal from "@/composables/useImageModal";

const { imageModal, closeModal, toggleImageModal } = useImageModal();
export const useGalleryStore = defineStore("gallery", {
    state: () => ({
        galleryImages: [] as Image[],
    }),
    getters: {
        getGalleryImages(state) {
            return state.galleryImages;
        },
    },
    actions: {
        async dispatchUploadGalleryImages(formData, config=null) {
            return await uploadGalleryImage(formData, config);
        },

        async dispatchGetGalleryImages(filter:string|null = '') {
            const response = await getGalleryImages(filter);
            if (response) {
                this.galleryImages = response.data.data;
            }
        },

        async dispatchUpdateImageInfo(imageId: number, formData: Image) {
            const response = await updateImageInfo(imageId, formData);
            return response;
            if (response) {
                toggleImageModal();
            }
        },

        async dispatchDeleteGalleryImage(formData) {
            const response = await deleteGalleryImages(formData);
        },
    },
});
