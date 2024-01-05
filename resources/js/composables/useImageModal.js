import {ref} from "vue";
import {createToaster} from '@/toast';

const toast = createToaster();

export default function useImageModal() {
    const imageModal = ref(false);

    const images = ref([]);

    function toggleImageModal() {
        imageModal.value = !imageModal.value;
    }

    function closeModal() {
        document.body.classList.remove('overflow-hidden');
        imageModal.value = false;
    }

    const getGalleryImages = () => {
        axios
            .get('/api/v1/gallery/get-uploaded-images')
            .then((response) => {
                images.value = response.data.data;
            })
            .catch((error) => {
                // @ts-expect-error
                toast.error("Unable to fetch gallery images");
            });
    }

    return {
        imageModal,
        images,
        toggleImageModal,
        closeModal,
        getGalleryImages,
    };
}
