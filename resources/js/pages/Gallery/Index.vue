<script setup lang="ts">
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import { createToaster } from "@/toast";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Modal from "@/components/Modal.vue";
import Heading from "@/components/Header.vue";
import TableLoader from "@/components/TableLoader.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DownloadSvg from "@/svgs/DownloadSvg.vue";
import SearchField from "@/components/SearchField.vue";
import GridSvg from "@/svgs/GridSvg.vue";
import ListSvg from "@/svgs/ListSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import { useDebounceFn } from "@vueuse/core";
import { useGalleryStore } from "@/store/gallery.store.ts";
import { computed, onMounted, reactive, ref, watch } from "vue";
import { Image, MediaLayout } from "@/services/gallery/types.ts";
import ImagePreview from "@/pages/Gallery/ImagePreview.vue";
import LinkSvg from "@/svgs/LinkSvg.vue";
import UploadForm from "@/pages/Gallery/UploadForm.vue";

const store = useGalleryStore();
const toast = createToaster();

const loading = ref(true);
const deleteDialog = ref(false);
const isAllSelected = ref(false);
const toggleMedia = ref(false);
const ImageValidationErrors = ref({});
const mediaLayout = reactive<MediaLayout>({
    grid: true,
    list: false,
    bulkSelect: false,
});
const gallery_search = ref("");
const checkedImages = ref([]);
const filesArray = ref([]);
const imageUrls = ref([]);
const galleryImages = computed(() => {
    return store.getGalleryImages;
});
const imageModal = ref(false);
const deleteSubmitting = ref(false);
const uploading = ref(false);
const selectedImage = ref<Image>(<Image>{});

/* Methods */
async function initData() {
    loading.value = true;
    await store.dispatchGetGalleryImages();
    loading.value = false;
}

function toggleMediaUpload() {
    toggleMedia.value = true;
}

function closeUploadModal() {
    toggleMedia.value = false;
    filesArray.value = [];
    imageUrls.value = [];
}

const handleMediaBulk = () => {
    mediaLayout.bulkSelect = !mediaLayout.bulkSelect;
    checkedImages.value = [];
};

const handleListLayout = () => {
    clearMultipleDelete();
    mediaLayout.grid = false;
    mediaLayout.bulkSelect = false;
    mediaLayout.list = true;
};

const handleGridLayout = () => {
    mediaLayout.grid = true;
    mediaLayout.list = false;
};

function copyUrl(path) {
    navigator.clipboard.writeText(path);
    toast.success("URL copied successfully.");
}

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

const removeUploadedImage = (index) => {
    imageUrls.value.splice(index, 1);
    filesArray.value.splice(index, 1);
};

function showDeleteDialog(imageId) {
    checkedImages.value = [imageId];
    imageModal.value = false;
    deleteDialog.value = true;
}

const clearMultipleDelete = () => {
    mediaLayout.bulkSelect = !mediaLayout.bulkSelect;
    clearDelete();
};

const clearDelete = (): void => {
    checkedImages.value = [];
    deleteDialog.value = false;
    isAllSelected.value = false;
};

const confirmDelete = async () => {
    try {
        deleteSubmitting.value = true;
        const formData = { image_ids: checkedImages.value };
        if (checkedImages.value.length > 0) {
            await store.dispatchDeleteGalleryImage(formData);
        }
        await store.dispatchGetGalleryImages();
        clearDelete();
        toast.success("Image deleted successfully");
    } catch (e) {
        toast.error("Unable to delete images");
    } finally {
        deleteSubmitting.value = false;
    }
};

onMounted(() => {
    initData();
});

watch(gallery_search, () => debounceFn(), { deep: true });
</script>
<template>
    <layout>
        <heading />
        <aside-menu />
        <main class="pl-[282px] bg-white min-h-full overflow-hidden">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[92px] bg-white mx-auto">
                <div class="flex items-center justify-between">
                    <h2 class="text-3xl text-base-90">Files</h2>
                    <div class="">
                        <Button
                            class="inline-flex items-center text-sm font-semibold gap-2 py-[11px] px-6"
                            @click="toggleMediaUpload"
                        >
                            <span><AddSvg /></span>
                            Upload
                        </Button>
                    </div>
                </div>
                <div
                    class="border-t border-base-30 mt-6 mb-4 mx-[calc(50%_-_50vw)] w-screen"
                ></div>
                <div
                    class="transition-all duration-300 ease-in-out"
                    :class="
                        mediaLayout.grid
                            ? 'flex items-center justify-between'
                            : ''
                    "
                >
                    <div
                        class="flex items-center gap-3"
                        :class="mediaLayout.grid ? '' : 'justify-between'"
                    >
                        <SearchField
                            class="lg:!w-[320px]"
                            v-model="gallery_search"
                        />
                        <div class="flex items-center gap-3">
                            <Button
                                :outline="true"
                                class="w-11 h-11 !p-0 flex items-center justify-center !bg-white hover:!text-primary-100"
                                :class="
                                    mediaLayout.list
                                        ? 'text-primary-100 border-primary-100'
                                        : ''
                                "
                                @click="handleListLayout"
                            >
                                <ListSvg />
                            </Button>
                            <Button
                                :outline="true"
                                class="w-11 h-11 !p-0 flex items-center justify-center !bg-white hover:!text-primary-100"
                                :class="
                                    mediaLayout.grid
                                        ? 'text-primary-100 border-primary-100'
                                        : ''
                                "
                                @click="handleGridLayout"
                            >
                                <GridSvg />
                            </Button>
                        </div>
                    </div>
                    <div
                        class="flex items-center gap-3"
                        v-if="mediaLayout.grid"
                    >
                        <Button
                            :outline="true"
                            v-if="mediaLayout.bulkSelect"
                            class="py-[11px] px-5 text-sm min-w-[124px] !inline-block"
                            :class="
                                mediaLayout.bulkSelect
                                    ? 'bg-primary-100 border-primary-100 text-white'
                                    : ''
                            "
                            @click="checkAllGallery"
                        >
                            Select All
                        </Button>
                        <Button
                            :outline="true"
                            class="py-[11px] px-5 text-sm min-w-[124px] !inline-block"
                            :class="
                                mediaLayout.bulkSelect
                                    ? 'bg-primary-100 border-primary-100 text-white'
                                    : ''
                            "
                            @click="handleMediaBulk"
                        >
                            {{
                                mediaLayout.bulkSelect
                                    ? "Cancel"
                                    : "Bulk Select"
                            }}
                        </Button>
                    </div>
                </div>
                <div class="" v-if="loading">
                    <TableLoader />
                </div>

                <template v-else>
                    <!-- list layout -->
                    <div
                        class="text-left bg-white mt-6 border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
                        v-if="mediaLayout.list"
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                    >
                                        <span class="inline-flex items-center">
                                            <input
                                                class="hidden select-all-checkbox"
                                                type="checkbox"
                                                id="checkAllGallery"
                                                @click="checkAllGallery"
                                                v-model="isAllSelected"
                                            />
                                            <label
                                                for="checkAllGallery"
                                                class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                            ></label>
                                        </span>

                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                        >
                                            Title
                                        </span>
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Date Added
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center"
                                    >
                                        Size
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-sm"
                                    >
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <template
                                    v-for="(image, key) in galleryImages"
                                    :key="key"
                                >
                                    <tr
                                        class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 md:w-[500px] relative font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            <span
                                                class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                            >
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        class="hidden simple-checkbox"
                                                        type="checkbox"
                                                        :id="
                                                            image.id + '-' + key
                                                        "
                                                        :value="image.id"
                                                        v-model="checkedImages"
                                                    />
                                                    <label
                                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        :for="
                                                            image.id + '-' + key
                                                        "
                                                    ></label>
                                                </span>
                                            </span>
                                            <div
                                                class="flex gap-3 items-center pl-8"
                                            >
                                                <figure
                                                    class="w-10 h-10 rounded-full align-middle"
                                                >
                                                    <img
                                                        :alt="image.alt_text"
                                                        v-lazy="{
                                                            src: image.thumbnail,
                                                        }"
                                                        class="object-cover aspect-[1] object-center rounded-md"
                                                    />
                                                </figure>
                                                <span
                                                    class="align-middle inline-block overflow-hidden flex-1"
                                                >
                                                    <span
                                                        @click="
                                                            toggleModalGallery(
                                                                image,
                                                            )
                                                        "
                                                        class="line-clamp-2 hover:text-primary-100 cursor-pointer"
                                                    >
                                                        {{ image.title }}
                                                    </span>
                                                </span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                            <span class="whitespace-nowrap">
                                                {{ image.created_at }}
                                            </span>
                                        </td>

                                        <td
                                            class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]"
                                        >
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
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        Edit
                                                    </span>
                                                </span>
                                                <span
                                                    class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                >
                                                    <a
                                                        :href="image.path"
                                                        download
                                                    >
                                                        <DownloadSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Download
                                                        </span>
                                                    </a>
                                                </span>
                                                <a
                                                    @click.prevent="
                                                        copyUrl(image.path)
                                                    "
                                                    class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                    target="_blank"
                                                >
                                                    <LinkSvg />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        Copy Link
                                                    </span>
                                                </a>
                                                <span
                                                    class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                    @click="
                                                        showDeleteDialog(
                                                            image.id,
                                                        )
                                                    "
                                                >
                                                    <DeleteSvg />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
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
                        <ul
                            class="flex flex-wrap gap-4 mt-6"
                            v-if="galleryImages.length > 0"
                        >
                            <li
                                v-for="(image, key) in galleryImages"
                                :key="key"
                                class="flex-[1_0_calc(100%_/_7)] max-w-[165px] h-full w-full cursor-pointer rounded-xl"
                            >
                                <div class="relative rounded-lg">
                                    <div
                                        v-if="mediaLayout.bulkSelect"
                                        class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                    >
                                        <input
                                            class="hidden peer"
                                            type="checkbox"
                                            :id="image.id + '-' + key"
                                            :value="image.id"
                                            v-model="checkedImages"
                                        />
                                        <label
                                            :for="image.id + '-' + key"
                                            class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                        ></label>
                                    </div>
                                    <div
                                        class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                        :class="
                                            mediaLayout.bulkSelect
                                                ? 'pointer-events-none opacity-50'
                                                : ''
                                        "
                                        @click="toggleModalGallery(image)"
                                    >
                                        <div
                                            class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                        >
                                            <div
                                                class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                            >
                                                <img
                                                    :alt="image.alt_text"
                                                    v-lazy="{
                                                        src: image.thumbnail,
                                                        blurHash:
                                                            'LdHfL}oJR$WBKnfi%3ofT0kCM{ay',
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
                </template>

                <DeleteModal
                    v-if="deleteDialog"
                    @confirmDelete="confirmDelete"
                    @cancelDelete="clearDelete"
                    :submitting="deleteSubmitting"
                />

                <MultiDelete
                    v-if="checkedImages.length > 1"
                    class="z-[9999]"
                    :imageIds="checkedImages"
                    @deleteClicked="deleteDialog = !deleteDialog"
                    @deleteCancelled="clearMultipleDelete"
                />

                <image-preview
                    v-model:image="selectedImage"
                    v-model:open-dialog="imageModal"
                />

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
                        :persistent="uploading"
                        title="Upload Your Media"
                        :parentMaxHeight="'max-h-[630px]'"
                        :maxHeight="'max-h-auto'"
                        @close-modal="closeUploadModal"
                    >
                        <upload-form
                            select-multiple
                            @uploading="
                                (status) => {
                                    uploading = status;
                                }
                            "
                        />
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
