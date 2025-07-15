<script setup lang="ts">
import Button from "@/components/Button.vue";
import Modal from "@/components/Modal.vue";
import { useDebounceFn } from "@vueuse/core";
import SearchField from "@/components/SearchField.vue";
import { computed, onMounted, reactive, ref, watch } from "vue";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { Image } from "@/services/gallery/types.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import UploadForm from "@/pages/Gallery/UploadForm.vue";
import UpdateImage from "@/pages/Gallery/UpdateImage.vue";
import ValidationError from "@/components/ValidationError.vue";

const props = defineProps({
    title: {
        type: String,
        default() {
            return "Select Image";
        },
    },
    selectMultiple: {
        type: Boolean,
        default() {
            return false;
        },
    },
    fullHeight: {
        type: Boolean,
        default() {
            return true;
        },
    },
});

const store = useGalleryStore();
const gallery_search = ref("");

const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
let selectedImages = ref([]);
const imageModal = ref(false);
const insertingImage = ref(false);
const imageId = ref(null);
const selectedImage = ref<Image | null>(null);
const clickedImage = ref(null);
const galleryFormData = ref<Image | null>(null);
const galleryKey = ref(null);
const validationMessage = ref("");
const emit = defineEmits(["fileSelected"]);
defineExpose({ openDialog });


const validImage = computed(() => {
    if (props.selectMultiple) {
        // Check if any selected image has width > 2600
        const hasInvalidImage = selectedImages.value.some(image => {
            const width = parseInt(image.width);
            console.log("Checking image width:", width, "for image:", image.title);
            return width > 2600;
        });
        console.log("Multiple selection - hasInvalidImage:", hasInvalidImage);
        return !hasInvalidImage;
    } else {
        // Check if single selected image has width > 2600
        if (!selectedImage.value) return true;
        const width = parseInt(selectedImage.value.width);
        console.log("Single selection - image width:", width, "for image:", selectedImage.value.title);
        return width <= 2600;
    }
});

function openDialog(key = null, selectedImagesIds = []) {
    imageModal.value = true;
    if (key !== null) {
        galleryKey.value = key;
    }
    if (selectedImagesIds.length > 0) {
        store.galleryImages.forEach((image) => {
            if (selectedImagesIds.includes(image.id)) {
                selectedImages.value.push(image);
            }
        });
    }
}

async function closeModal() {
    galleryFormData.value = <Image>{};
    selectedImage.value = null;
    clickedImage.value = null;
    validationMessage.value = "";
    document.body.classList.remove("overflow-hidden");
    imageModal.value = false;
}

function handleTabChange(event) {
    galleryDirective.selectedOption = event.target.value;
}

async function selectThisImage() {
    insertingImage.value = true;
    
    // Check if images are valid before proceeding
    if (!validImage.value) {
        insertingImage.value = false;
        return;
    }
    
    if (props.selectMultiple) {
        emit("fileSelected", selectedImages.value, galleryKey.value);
    } else {
        emit("fileSelected", selectedImage.value, galleryKey.value);
    }
    insertingImage.value = false;
    selectedImages.value = [];
    await closeModal();
}

const toggleAttachmentDetail = async (image) => {
    galleryFormData.value = image;
    galleryDirective.attachmentDetail = true;
    const imageIds = image.id;
    if (props.selectMultiple) {
        if (selectedImages.value.map((img) => img.id).includes(imageIds)) {
            let i = selectedImages.value
                .map((item) => item.id)
                .indexOf(imageIds); // find index of your object
            selectedImages.value.splice(i, 1);
        } else {
            selectedImages.value.push(image);
        }
    } else {
        imageId.value = image.id;
        selectedImage.value = image;
        clickedImage.value = image.id;
    }
};

function imageUploadCallback(image) {
    selectedImages.value = [];
    selectedImage.value = null;
    validationMessage.value = "";
    if (props.selectMultiple) {
        selectedImages.value.push(...image);
    } else {
        selectedImage.value = image[0];
    }
}

function checkSelected(id) {
    return selectedImages.value.some((element) => element.id === id);
}

onMounted(() => {
    store.dispatchGetGalleryImages();
});

watch(gallery_search, () => debounceFn(), { deep: true });

// Clear validation message when images change
watch([selectedImage, selectedImages], () => {
    // Update validation message based on current selection
    if (props.selectMultiple) {
        const invalidImages = selectedImages.value.filter(image => {
            const width = parseInt(image.width);
            return width > 2600;
        });
        
        if (invalidImages.length > 0) {
            validationMessage.value = `${invalidImages.length} selected image(s) have width larger than 2600px. Please select smaller images.`;
        } else {
            validationMessage.value = "";
        }
    } else {
        if (selectedImage.value) {
            const width = parseInt(selectedImage.value.width);
            if (width > 2600) {
                validationMessage.value = "Selected image width is larger than 2600px. Please select a smaller image.";
            } else {
                validationMessage.value = "";
            }
        } else {
            validationMessage.value = "";
        }
    }
}, { deep: true });

// debounce search
const debounceFn = useDebounceFn(() => {
    store.dispatchGetGalleryImages(gallery_search.value);
});
</script>

<template>
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <Modal
            v-if="imageModal"
            class="image-selector-modal"
            :title="props.title"
            :max-width="'max-w-screen relative bg-white rounded-2xl'"
            :max-height="'!static pb-24'"
            :full-height="fullHeight"
            style="z-index: 9999999999 !important"
            @close-modal="closeModal"
        >
            <div class="flex items-start justify-between  mt-6">
                <div class="flex  items-end">
                    <span class="">
                        <input
                            id="galleryLibrary"
                            v-model="galleryDirective.selectedOption"
                            class="hidden peer"
                            type="radio"
                            value="library"
                            @change="handleTabChange"
                        />
                        <label
                            class="block pb-8 cursor-pointer text-sm font-semibold border-b-2 text-base-50 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-1"
                            for="galleryLibrary"
                        >
                            Media Library
                        </label>
                    </span>
                    <span class="">
                        <input
                            id="galleryUpload"
                            v-model="galleryDirective.selectedOption"
                            class="hidden peer"
                            type="radio"
                            value="upload"
                            @change="handleTabChange"
                        />
                        <label
                            class="block pb-8 cursor-pointer text-sm font-semibold text-base-50 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-6"
                            for="galleryUpload"
                        >
                            Upload Files
                        </label>
                    </span>

                </div>
                <div class="">
                    <SearchField
                            class="lg:!w-[320px]"
                            v-model="gallery_search"
                        />
                </div>
            </div>
            <div class="border-b border-base-30"></div>
            <div
                class="mt-8"
                v-if="galleryDirective.selectedOption === 'library'"
            >
                <template v-if="store.galleryImages.length > 0">
                    <div class="flex items-start gap-6">
                        
                        <div class="flex-1">
                            <ul class="flex flex-wrap gap-4">
                                <li
                                    v-for="(image, key) in store.galleryImages"
                                    :key="key"
                                    class="h-full w-full cursor-pointer rounded-xl min-w-[150px]"
                                    :class="
                                        galleryDirective.attachmentDetail &&
                                        imageModal
                                            ? 'flex-[1_0_calc(100%_/_8)] max-w-[calc(100%_/_7)]'
                                            : 'flex-[1_0_calc(100%_/_10)] max-w-[calc(100%_/_10)]'
                                    "
                                >
                                    <div
                                        class="relative rounded-lg"
                                        @click.prevent="
                                            toggleAttachmentDetail(image)
                                        "
                                    >
                                        <div
                                            v-if="!props.selectMultiple"
                                            class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                        >
                                            <input
                                                name="destinationImage"
                                                :id="image.id.toString()"
                                                :value="image"
                                                v-model="clickedImage"
                                                class="peer hidden"
                                                type="radio"
                                            />
                                            <label
                                                :for="image.id.toString()"
                                                class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute inset-0 z-[1]"
                                                :class="
                                                    clickedImage == image.id
                                                        ? 'border-primary-80 border-[5px] '
                                                        : ''
                                                "
                                            ></label>
                                        </div>

                                        <div v-else>
                                            <input
                                                :id="image.id.toString()"
                                                :checked="
                                                    checkSelected(image.id)
                                                "
                                                :value="image"
                                                class="hidden peer"
                                                type="checkbox"
                                            />
                                            <label
                                                :for="image.id.toString()"
                                                class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute inset-0 z-[1]"
                                            ></label>
                                        </div>
                                        <div
                                            class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                        >
                                            <div
                                                class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 size-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                >
                                                    <img
                                                        :alt="image.alt_text"
                                                        v-lazy="{
                                                            src: image.thumbnail,
                                                        }"
                                                        class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <update-image
                                class="sticky top-6"
                                v-if="
                                    galleryDirective.attachmentDetail &&
                                    imageModal
                                "
                                v-model:image="galleryFormData"
                            />
                        </transition>
                    </div>
                </template>
            </div>
            <div v-if="galleryDirective.selectedOption === 'upload'" class="">
                <upload-form
                    :select-multiple="props.selectMultiple"
                    @file-uploaded="imageUploadCallback"
                />
            </div>
            <div
                class="fixed w-full left-[25px] bottom-4  max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16 z-10"
            >
                <ValidationError class="absolute top-1/2 -translate-y-1/2 left-0 text-red-500 text-sm text-left px-6 max-w-[610px] !my-0"
                        v-if="validationMessage"
                        :errors="validationMessage.split('\n')"
                    />
                <span
                    class="mr-2"
                    v-if="selectMultiple && selectedImages.length > 0"
                    >{{ selectedImages.length }} image/s selected</span
                >
                <span class="mr-2" v-else-if="!selectMultiple && selectedImage"
                    >1 image selected</span
                >
                <Button
                    v-if="!selectMultiple"
                    :disabled="!selectedImage || !validImage"
                    classes="py-[7px] px-6 inline-flex "
                    @click.prevent="selectThisImage()"
                >
                    <spinner-svg1
                        class="mr-1 mt-0.5"
                        v-if="insertingImage"
                    />Insert
                </Button>
                <Button
                    v-else
                    :disabled="selectedImages.length <= 0 || !validImage"
                    classes="py-[7px] px-6 inline-flex"
                    @click.prevent="selectThisImage()"
                >
                    <spinner-svg1
                        class="mr-1 mt-0.5"
                        v-if="insertingImage"
                    />Insert
                </Button>

            </div>
        </Modal>
    </transition>
</template>

<style scoped></style>
