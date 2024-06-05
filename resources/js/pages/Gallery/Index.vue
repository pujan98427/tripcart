<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import { createToaster } from "@/toast";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Modal from "@/components/Modal.vue";
import Heading from "@/components/Header.vue";
import TableLoader from "@/components/TableLoader.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DownloadSvg from "@/svgs/DownloadSvg.vue";
import SearchField from "@/components/SearchField.vue";
import GridSvg from "@/svgs/GridSvg.vue";
import ListSvg from "@/svgs/ListSvg.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { useDebounceFn } from "@vueuse/core";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { onMounted, ref, reactive, watch, computed } from "vue";
import { Image, MediaLayout, ValidationErrorType } from "@/services/gallery/types.ts";
import ImagePreview from "@/pages/Gallery/ImagePreview.vue";
import LinkSvg from "@/svgs/LinkSvg.vue";

const store = useGalleryStore();
const toast = createToaster();

const growth = ref(0);
const loading = ref(true);
const ErrorModal = ref(false);
const imageId = ref(null);
const show_delete_modal = ref(false);
const isAllSelected = ref(false);
const toggleMedia = ref(false);
const ImageValidationErrors = ref({});
const ValidationErrors = ref<ValidationErrorType>(<ValidationErrorType>{});
const formData = ref<Image>(<Image>{});
const mediaLayout = reactive<MediaLayout>({
    grid: true,
    list: false,
    bulkSelect: false,
});
const gallery_search = ref("");
const checkedImages = ref([]);
const filesArray = ref([]);
const images = ref([]);
const fileInput = ref(null);
const imageUrls = ref([]);
const upload_in_progress = ref(false);
const galleryImages = computed(() => {
    return store.getGalleryImages;
});
const imageModal = ref(false);
const deleteSubmitting = ref(false);
const selectedImage = ref<Image>(<Image>{});

/* Methods */
async function initData() {
    loading.value = true;
    await store.dispatchGetGalleryImages();
    loading.value = false;
}

const removeUploadedImage = (index) => {
    imageUrls.value.splice(index, 1);
    filesArray.value.splice(index, 1);
};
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

// WIP
const uploadFilesInGallery = async () => {
    try{
        filesArray.value.map(async (file) => {
            if (file.size > 2097152) {
                throw new Error("File size too large. Max size is 2MB");
            }
            const formData = { images: file}
            const response = await store.dispatchUploadGalleryImages(formData);
            if(response){
                toast.success(response.data.message)
            }
        });
    }catch (error){
        if (error.response.status === 413){
            toast.error('Failed to upload file. File size too large.');
        }else{
            toast.error(error.response.data.message);
        }
    }finally {
        await store.dispatchGetGalleryImages();
        toggleMedia.value = false;
        ImageValidationErrors.value = {};
    }
};

const deleteSelected = (async () => {
    try{
        const formData = { image_ids: checkedImages.value, };
        await store.dispatchDeleteGalleryImage(formData)
        toast.success("Image deleted successfully");
        await store.dispatchGetGalleryImages();
        cancelDelete();
    }catch (e){
        toast.error("Unable to delete images");
    }
});

const removeUploadedImageIndex = (index): void => {
    removeUploadedImage(index);
    ImageValidationErrors.value = {};
};

const toggleModalGallery = (image): void => {
    selectedImage.value = image;
    imageModal.value = !imageModal.value;
};

function checkAllGallery() {
    isAllSelected.value = !isAllSelected.value;
    if (isAllSelected.value == true) {
        checkedImages.value = store.galleryImages.map((image) => image.id);
    } else {
        checkedImages.value = [];
    }
}

const debounceFn = useDebounceFn(() => {
    store.dispatchGetGalleryImages(gallery_search.value);
});

const cancelDeleteSelected = () => {
    checkedImages.value = [];
    isAllSelected.value = false;
    mediaLayout.bulkSelect = !mediaLayout.bulkSelect;
};

const toggleDeleteModal = (slug: string): void => {
    show_delete_modal.value = !show_delete_modal.value;
};

const cancelDelete = (): void => {
    checkedImages.value = [];
    show_delete_modal.value = false;
};

const confirmDelete = async () => {
    try {
        deleteSubmitting.value = true;
        show_delete_modal.value = false;
        isAllSelected.value = false;
        if (checkedImages.value.length > 0) {
            await deleteSelected();
            checkedImages.value = [];
        }
    } catch (e) {
        toast.error("Unable to delete images");
    }finally {
        deleteSubmitting.value = false;
    }
};

function deleteThisImageFromGallery(imageId) {
    checkedImages.value = [imageId];
    imageModal.value = false;
    show_delete_modal.value = true;
}

function closeModal2(index) {
    document.body.classList.remove("overflow-hidden");
    removeUploadedImageIndex(index);
    ErrorModal.value = false;
}

function toggleMediaUpload() {
    toggleMedia.value = true;
}

function closeUploadModal() {
    toggleMedia.value = false;
}

const handleMediaBulk = () => {
    mediaLayout.bulkSelect = !mediaLayout.bulkSelect;
    checkedImages.value = [];
};

const previewImages = () => {
    upload_in_progress.value = true;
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

const previewImagesGallery = () => {
    previewImages();
    uploadFilesInGallery();
};

const handleListLayout = () => {
    cancelDeleteSelected();
    mediaLayout.grid = false;
    mediaLayout.bulkSelect = false;
    mediaLayout.list = true;
};

const handleGridLayout = () => {
    mediaLayout.grid = true;
    mediaLayout.list = false;
};

const dropImagesGallery = ($event) => {
    imageDrop($event);
    uploadFilesInGallery();
};

function copyUrl(path) {
    navigator.clipboard.writeText(path);
    toast.success("URL copied successfully.");
}
function loadingImage(index){
    console.log('loading..'+index)
}

onMounted(() => {
    initData()
});

watch(
    gallery_search,
    () => debounceFn(), { deep: true, },
);

</script>
<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h2 class="text-3xl text-base-90">Files</h2>
                        <div class="">
                            <Button class="inline-flex items-center text-sm font-semibold gap-2 py-[11px] px-6" @click="toggleMediaUpload">
                                <span><AddSvg /></span>
                                Upload
                            </Button>
                        </div>
                    </div>

                    <div class="border-b border-base-30 mt-6 mb-4"></div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <SearchField class="lg:!w-[320px]" v-model="gallery_search" />
                            <Button :outline="true"
                                    class="w-11 h-11 !p-0 flex items-center justify-center !bg-white hover:!text-primary-100"
                                    :class="mediaLayout.list? 'text-primary-100 border-primary-100' : ''"
                                    @click="handleListLayout">
                                <ListSvg />
                            </Button>
                            <Button
                                :outline="true"
                                class="w-11 h-11 !p-0 flex items-center justify-center !bg-white hover:!text-primary-100"
                                :class="mediaLayout.grid ? 'text-primary-100 border-primary-100' : ''"
                                @click="handleGridLayout">
                                <GridSvg />
                            </Button>
                        </div>
                        <div class="flex items-center gap-3">
                            <Button
                                :outline="true"
                                v-if="mediaLayout.grid"
                                class="py-[11px] px-5 text-sm min-w-[124px] !inline-block"
                                :class="mediaLayout.bulkSelect ? 'bg-primary-100 border-primary-100 text-white' : ''"
                                @click="handleMediaBulk">
                                Bulk Select
                            </Button>

                        </div>
                    </div>
                    <div class="mt-8" v-if="loading">
                        <TableLoader />
                    </div>

                    <template v-else>
                        <!-- list layout -->
                        <div class="text-left bg-white mt-6 border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
                             v-if="mediaLayout.list">
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs">
                                        <span class="inline-flex items-center">
                                            <input class="hidden select-all-checkbox"
                                                   type="checkbox"
                                                   id="checkAllGallery"
                                                   @click="checkAllGallery"
                                                   v-model="isAllSelected"
                                            />
                                            <label for="checkAllGallery" class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                        </span>

                                        <span class="align-middle inline-flex items-center gap-1">
                                            Title
                                        </span>
                                    </th>

                                    <th class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs">
                                        Date Added
                                    </th>

                                    <th class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs text-center">
                                        Size
                                    </th>
                                    <th class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-xs">
                                        Actions
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="w-full">
                                <template v-for="(image, key) in galleryImages">
                                    <tr class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0">
                                        <td class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle">
                                            <span class="mr-3 inline-block absolute top-2/4 -translate-y-2/4">
                                                <span class="inline-flex items-center">
                                                    <input class="hidden simple-checkbox"
                                                           type="checkbox"
                                                           :id="image.id +'-' +key"
                                                           :value="image.id"
                                                           v-model="checkedImages" />
                                                    <label class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer" :for="image.id + '-' +key"></label>
                                                    </span>
                                                </span>
                                            <span class="align-middle pl-8 inline-block mr-3">
                                                <img :alt="image.alt_text" v-lazy="{ src: image.path}" class="w-10 h-10 rounded-full"  />
                                            </span>

                                            <span class="align-middle inline-block overflow-hidden">
                                                <span @click="toggleModalGallery(image)" class="line-clamp-1 hover:text-primary-100 cursor-pointer">
                                                    {{ image.title }}
                                                </span>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                                <span class="whitespace-nowrap">
                                                    {{ image.created_at }}
                                                </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]">
                                            {{ image.size }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="space-x-4">
                                                    <span
                                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                        @click="
                                                            toggleModalGallery(
                                                                image,
                                                            )
                                                        "
                                                    >
                                                        <EditSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </span>
                                                    <span class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer">
                                                        <a :href="image.path" download>
                                                            <DownloadSvg />
                                                            <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                                <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                                Download
                                                            </span>
                                                        </a>
                                                    </span>
                                                    <a @click.prevent="copyUrl(image.path)" class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer" target="_blank">
                                                        <LinkSvg />
                                                        <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                            <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                            Copy Link
                                                        </span>
                                                    </a>
                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        @click="deleteThisImageFromGallery(image.id)">
                                                        <DeleteSvg />
                                                        <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                            <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                        </td>
                                    </tr>
                                </template>
                                </tbody>
                            </table>
                        </div>

                        <!-- //grid layout -->
                        <div class="" v-if="mediaLayout.grid">
                            <ul class="flex flex-wrap gap-4 mt-6" v-if="galleryImages.length > 0">
                                <li v-for="(image, key) in galleryImages"
                                    :key="key"
                                    class="flex-[1_0_calc(100%_/_7)] max-w-[165px] h-full w-full cursor-pointer rounded-xl">
                                    <div class="relative rounded-lg">
                                        <div v-if="mediaLayout.bulkSelect" class="absolute top-0 right-0 left-0 bottom-0 z-10">
                                            <input class="hidden peer" type="checkbox" :id="image.id + '-' + key" :value="image.id" v-model="checkedImages" />
                                            <label :for="image.id + '-' + key"
                                                   class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"></label>
                                        </div>
                                        <div
                                            class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                            :class="mediaLayout.bulkSelect ? 'pointer-events-none opacity-50' : ''"
                                            @click="toggleModalGallery(image)">
                                            <div class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden">
                                                <div class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4">
                                                    <img @load="loadingImage(key)" :alt="image.alt_text" v-lazy="{ src: image.path, blurHash: 'LdHfL}oJR$WBKnfi%3ofT0kCM{ay' }"  class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </template>

                </div>
                <template v-for="(errors, index, position) in ImageValidationErrors">
                    <transition enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95">
                        <Modal v-if="ErrorModal"
                               class="!z-[999999]"
                               title=""
                               @closeModal="closeModal2(index)"
                               :maxHeight="'max-h-auto'"
                               :max-width="'max-w-[444px]'">
                            <div class="text-center">
                                <span class="inline-block p-2.5 rounded-full text-red-500 bg-red-200 pulse-alert shadow-[0_0_8px_8px_#fee2e2]">
                                    <DeleteAlertSvg />
                                </span>
                                <ul class="mt-6 space-y-3 inline-block">
                                    <li class="" v-for="error in errors" :key="error">
                                        <span class="border-b font-medium border-alert-red">-{{ error }}</span>
                                    </li>
                                </ul>
                            </div>
                        </Modal>
                    </transition>
                </template>

                <DeleteModal v-if="show_delete_modal" @confirmDelete="confirmDelete" @cancelDelete="cancelDelete" :submitting="deleteSubmitting"/>

                <MultiDelete v-if="checkedImages.length > 1" class="z-[9999]" :imageIds="checkedImages" @deleteClicked="toggleDeleteModal" @deleteCancelled="cancelDeleteSelected"/>

                <image-preview :image-modal="imageModal" v-model:image="selectedImage" v-model:open-dialog="imageModal"/>
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <Modal
                        v-if="toggleMedia"
                        title="Upload Your Media"
                        :maxHeight="'max-h-auto'"
                        @closeModal="closeUploadModal"
                    >
                        <form @submit.prevent="uploadFilesInGallery">
                            <div class="">
                                <div class="mt-8">
                                    <input
                                        type="file"
                                        name="gallery-upload"
                                        ref="fileInput"
                                        id="gallery-upload"
                                        accept="image/*"
                                        style="display: none"
                                        multiple
                                        @change="previewImagesGallery"
                                    />

                                    <label
                                        for="gallery-upload"
                                        @dragover.prevent="() => {}"
                                        @dragleave.prevent="() => {}"
                                        @drop.prevent="
                                            dropImagesGallery($event)
                                        "
                                    >
                                        <div
                                            class="rounded-lg py-6 py-14 cursor-pointer text-center border border-base-30 w-full"
                                        >
                                            <span
                                                class="inline-block text-center text-primary-100"
                                            >
                                                <UploadSvg />
                                            </span>
                                            <p class="text-sm mt-3">
                                                <span
                                                    class="font-semibold text-primary-100"
                                                >Click to upload</span
                                                >
                                                or drag and drop
                                            </p>
                                            <p class="text-xs mt-1">
                                                PNG, JPG, Max upload size 2MB.
                                            </p>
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
                                                <div
                                                    v-if="upload_in_progress"
                                                    class="h-2 flex-1 w-full bg-primary-100 rounded-lg"
                                                ></div>
                                            </div>
                                        </li>
                                    </ul>
                                </template>
                            </div>
                        </form>
                    </Modal>
                </transition>
            </section>
        </main>
    </layout>
</template>
<style scoped>
.pulse-primary {
    -webkit-animation: pulse-shadow-primary 1.5s infinite;
}
@keyframes pulse-shadow-primary {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }
    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #f3fafa;
    }
    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #e9f5f5;
    }
}
.pulse-alert {
    -webkit-animation: pulse-shadow-alert 1.5s infinite;
}
@keyframes pulse-shadow-alert {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }
    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #fef2f2;
    }
    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #fee2e2;
    }
}
</style>
