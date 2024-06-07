<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import { computed, onMounted, reactive, ref } from "vue";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { Image } from "@/services/gallery/types.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import UploadForm from "@/pages/Gallery/UploadForm.vue";
import UpdateImage from "@/pages/Gallery/UpdateImage.vue";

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

const store = useGalleryStore();

const selectedImages = reactive([]);
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
const imageModal = ref(false);
const insertingImage = ref(false);
const filesArray = ref([]);
const imageId = ref(null);
const imageUrls = ref([]);
const selectedImage = ref<Image>(null);
const clickedImage = ref(null);
const galleryFormData = ref<Image>(<Image>{});
const galleryImages = computed(() => {
    return store.getGalleryImages;
});
const galleryKey = ref(null);
const emit = defineEmits(["fileSelected"]);
defineExpose({ openDialog });

function openDialog(key=null) {
    imageModal.value = true;
    if (key !== null){
        galleryKey.value = key;
    }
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

const removeUploadedImage = (index: number) => {
    imageUrls.value.splice(index, 1);
    filesArray.value.splice(index, 1);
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

async function selectThisImage(image: Image) {
    insertingImage.value = true;
    selectedImage.value = image;
    imageModal.value = false;
    galleryFormData.value = <Image>{};

    if (props.selectMultiple){
        emit("fileSelected", selectedImages, galleryKey.value);
    }else{
        emit("fileSelected", selectedImage.value, galleryKey.value);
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
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95">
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
                <pre>{{store.getGalleryImages}}</pre>
                <template v-if="store.galleryImages.length > 0">
                    <div class="flex gap-6">
                        <div class="flex-1">
                            <ul class="flex flex-wrap gap-4">
                                <li v-for="(image, key) in store.galleryImages"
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
                            <update-image v-if="galleryDirective.attachmentDetail && imageModal" v-model:image="galleryFormData"/>
                        </transition>
                    </div>
                </template>
            </div>
            <div v-if="galleryDirective.selectedOption === 'upload'" class="">
                <upload-form/>
            </div>
            <div class="fixed w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right  border-t border-base-30 pr-16"
                 v-if="galleryDirective.selectedOption === 'library'">
                <Button classes="py-[7px] px-6 inline-flex"
                        @click="selectThisImage(galleryFormData)"><spinner-svg1 class="mr-1 mt-1" v-if="insertingImage"/>Insert</Button>
            </div>
        </Modal>
    </transition>
</template>

<style scoped>

</style>
