import axios from "axios";
import { ref } from "vue";

export default function useGalleryFunctions() {
    const selectedImage = ref(null);

    const fileInput = ref(null);
    const imageUrls = ref([]);
    const filesArray = ref([]);

    const previewImages = () => {
        const files = fileInput.value.files;
        imageUrls.value = [];
        filesArray.value = [];

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const imageUrl = URL.createObjectURL(file);
            imageUrls.value.push(imageUrl);
            filesArray.value.push(file);
        }
    };

    /**
     *
     * @param {HTMLEvent} event
     */
    function imageDrop(event) {
        const files = event.dataTransfer.files;

        for (let i = 0; i < files.length; i++) {
            if (
                ["image/jpeg", "image/png", "image/jpg"].includes(files[i].type)
            ) {
                imageUrls.value.push(URL.createObjectURL(files[i]));
                filesArray.value.push(files[i]);
            }
        }
    }

    const removeUploadedImage = (index) => {
        imageUrls.value.splice(index, 1);
        filesArray.value.splice(index, 1);
    };

    const removeSelectedImage = () => {
        selectedImage.value = null;
    };

    const uploadInGallery = () => {
        return new Promise((resolve, reject) => {
            const imageFormData = new FormData();
            filesArray.value.forEach((file) => {
                imageFormData.append("images[]", file);
            });

            axios({
                method: "POST",
                url: "/api/v1/gallery/upload-image",
                data: imageFormData,
                headers: { "Content-Type": "multipart/form-data" },
            })
                .then((response) => {
                    imageUrls.value = [];
                    filesArray.value = [];
                    fileInput.value.value = "";
                    resolve(response);
                })
                .catch((error) => {
                    reject(error);
                });
        });
    };

    return {
        selectedImage,
        fileInput,
        imageUrls,
        filesArray,
        previewImages,
        removeUploadedImage,
        removeSelectedImage,
        uploadInGallery,
        imageDrop,
    };
}
