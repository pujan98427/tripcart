import { defineStore } from "pinia";
import { deleteGalleryImages, getGalleryImages, updateImageInfo } from "../services/gallery";
import type { Image } from '../services/gallery/types';
import GalleryService from "../services/GalleryService";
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
        async dispatchUploadGalleryImages() {
            const response = await getGalleryImages();
            if (response) {
                this.galleryImages = response.data.data;
            }
        },

        async dispatchGetGalleryImages(filter:string|null = '') {
            const response = await getGalleryImages(filter);
            if (response) {
                this.galleryImages = response.data.data;
            }
        },

        async dispatchUpdateImageInfo(imageId: number, formData: Image) {
            const response = await updateImageInfo(imageId, formData);
            if (response) {
                toggleImageModal();
            }
        },

        async dispatchDeleteGalleryImage(formData) {
            const response = await deleteGalleryImages(formData);
        },
    },
});
