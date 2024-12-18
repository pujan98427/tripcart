<script setup lang="ts">
import { onMounted, onUnmounted, ref } from "vue";
import Button from "@/components/Button.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import KidStarSvg from "@/svgs/KidStarSvg.vue";
import DataFlowSvg from "@/svgs/DataFlowSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { useEventBus } from "@/eventBus";
import SettingSvg from "@/svgs/SettingSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useRouter } from "vue-router";
import { createToaster } from "@/toast";
import DeleteModal from "@/components/DeleteModal.vue";
import { deleteBlogPage } from "@/services/page";
import { usePageStore } from "@/store/page.store.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
import { deleteSinglePost } from "@/services/post";
import PreviewLink from "@/components/PreviewLink.vue";
const { emitEvent } = useEventBus();
const toast = createToaster();
const router = useRouter();
const store = usePageStore();
const expandDropdown = ref<boolean>(false);

function showDropdown() {
    expandDropdown.value = true;
}

const emits = defineEmits([
    "toggleImageModalPost",
    "removeImageFromGallery",
    "submit",
    "toggleSeoModal",
    "imageSelected",
]);

// Delete
const showDeleteModal = ref(false);
const deleteSlug = ref("");

const toggleDeleteModal = (slug: string): void => {
    showDeleteModal.value = !showDeleteModal.value;
    deleteSlug.value = slug;
};

const cancelDelete = (): void => {
    showDeleteModal.value = false;
};
const confirmDelete = async () => {
    showDeleteModal.value = false;
    try {
        const response = await store.dispatchDeletePage(deleteSlug.value);
        toast.success("Deleted successfully");
        await router.push({ name: "blog-page" });
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const deletePage = async (slug: string): void => {
    try {
        const response = await deleteBlogPage(slug);
        router.push({ name: "blog-page" });
        toast.success("Deleted successfully");
    } catch (error) {
        toast.error(error.response.data.message);
    }
};
// end delete

const toggleImageModal = () => {
    return emits("toggleImageModalPost");
};

const toggleSeoModal = () => {
    return emits("toggleSeoModal");
};

const removeImageFromGallery = (imageId) => {
    return emits("removeImageFromGallery", imageId);
};

const submit = (published) => {
    emitEvent("save-focus-keyword");
    return emits("submit", published);
};

const props = defineProps<{
    selectedImage?: Image;
    formData?: object;
    validationErrors?: object;
    btnText?: string;
    createMode?: boolean;
    pageUrl?: string;
    pages?: [];
    loading: false;
}>();

const emitAfterClickOutside = (event) => {
    const classNames = [
        ".postSetting",
        ".postSettingIcon",
        ".post-image-modal",
        ".image-delete-button",
        ".image-selector-modal",
    ];
    const isOutside = classNames.every(
        (className) => !event.target.closest(className),
    );
    if (isOutside) {
        expandDropdown.value = false;
    }
};

onMounted(() => {
    window.addEventListener("click", emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});
function fileSelected(file: Image) {
    emits("imageSelected", file);
}
</script>

<template>
    <div
        class="flex bg-white items-center justify-between px-8 py-4 sticky top-0 z-[99999] border-b"
    >
        <router-link
            :to="{ name: 'blog-page' }"
            class="flex items-center gap-3 text-base-100 hover:text-primary-100"
        >
            <span class="bg-[#F1F1F1] p-3 rounded-xl">
                <ArrowLeftSvg />
            </span>
            <strong class="font-semibold text-sm">Go Back</strong>
        </router-link>

        <div class="flex items-center justify-end gap-4">
            <PreviewLink v-if="!createMode" :url="pageUrl.trim()" :darkColor="true" />
            <!-- <a
                :href="pageUrl.trim()"
                class="text-base-100 hover:text-primary-100"
                v-if="!createMode"
                target="_blank"
            >
                <svg
                    width="18"
                    height="17"
                    viewBox="0 0 18 17"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M16.5 6L16.5 1M16.5 1H11.5M16.5 1L9.83333 7.66667M7.33333 2.66667H5.5C4.09987 2.66667 3.3998 2.66667 2.86502 2.93915C2.39462 3.17883 2.01217 3.56129 1.77248 4.03169C1.5 4.56647 1.5 5.26654 1.5 6.66667V12C1.5 13.4001 1.5 14.1002 1.77248 14.635C2.01217 15.1054 2.39462 15.4878 2.86502 15.7275C3.3998 16 4.09987 16 5.5 16H10.8333C12.2335 16 12.9335 16 13.4683 15.7275C13.9387 15.4878 14.3212 15.1054 14.5608 14.635C14.8333 14.1002 14.8333 13.4001 14.8333 12V10.1667"
                        stroke="currentcolor"
                        stroke-width="1.67"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </a> -->
            <button
                v-if="!createMode"
                @click.prevent="toggleSeoModal"
                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
            >
                <span>
                    <RankSvg />
                </span>
                SEO
            </button>
            <Button
                :primaryOutline="true"
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                :disabled="!formData.published && !createMode"
                @click="submit(false)"
                >Draft</Button
            >
            <Button
                :loading="loading"
                classes="py-[11px]  inline-flex   px-6  text-sm"
                @click="submit(true)"
            >
                {{ formData.published ? btnText : "Publish" }}
            </Button>
            <span
                class="border-l border-base-30 pl-4 relative"
                @click="showDropdown"
            >
                <span
                    class="text-base-50 postSettingIcon cursor-pointer"
                    :class="expandDropdown ? 'text-primary-100' : ''"
                >
                    <SettingSvg />
                </span>
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <DropdownCard
                        v-if="expandDropdown"
                        :left="true"
                                 :pointedArrow="false"
                        class="min-w-[295px] top-[calc(100%_+_29px)] postSetting showSetting right-0 z-10 px-4 transition-[max-height] duration-10000 ease-in-out"
                        :class="expandDropdown ? '' : 'hideSetting'"
                    >
                        <div class="post-sidebar">
                            <fieldset>
                                <label
                                    class="text-sm inline-flex gap-3 font-semibold text-base-100"
                                    for=""
                                >
                                    <KidStarSvg class="text-base-50" />
                                    Featured image
                                </label>
                                <div class="mt-1" v-if="!props.selectedImage">
                                    <div
                                        class="rounded p-4 cursor-pointer text-center border border-dark w-full"
                                        @click="toggleImageModal"
                                    >
                                        <span
                                            class="inline-block text-center text-primary-100"
                                        >
                                            <UploadSvg />
                                        </span>
                                        <p class="text-sm">
                                            <span
                                                class="font-semibold text-primary-100"
                                                >Open Image Gallery</span
                                            >
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-2" v-if="props.selectedImage">
                                    <div
                                        v-if="props.selectedImage"
                                        class="group mx-auto relative h-[198px] rounded-md overflow-hidden"
                                    >
                                        <img
                                            :src="props.selectedImage.path"
                                            class="rounded-md w-full h-full object-cover"
                                        />
                                    </div>
                                    <div
                                        class="mt-4 flex items-center justify-center gap-4"
                                    >
                                        <Button
                                            class="py-[7px] px-6 text-sm"
                                            @click="toggleImageModal"
                                        >
                                            Replace
                                        </Button>

                                        <button
                                            class="image-delete-button text-sm group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded border text-alert-red border-base-30 font-medium transition-all hover:bg-alert-red hover:text-white hover:border-alert-red py-[7px] px-6"
                                            type="button"
                                            @click="
                                                removeImageFromGallery(
                                                    props.selectedImage.id,
                                                )
                                            "
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                            <div class="border-b border-base-20 my-4"></div>
                            <fieldset>
                                <label
                                    class="text-sm inline-flex gap-3 font-semibold text-base-100"
                                    for=""
                                >
                                    <DataFlowSvg class="text-base-50" />
                                    Parent Page
                                </label>
                                <v-select
                                    :options="pages"
                                    v-model="formData.parent_id"
                                    clearable
                                    class="w-full mt-2 text-sm"
                                    placeholder="Select Parent Page"
                                    selectOnTab
                                    :reduce="(page) => page.id"
                                >
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                                <ValidationError
                                    :errors="validationErrors.parent_id"
                                />
                            </fieldset>
                            <div v-if="btnText == 'Update'">
                                <div class="border-b border-base-20 my-4"></div>
                                <button
                                    class="text-sm inline-flex gap-3 group font-semibold text-base-100 hover:text-alert-red"
                                    @click="toggleDeleteModal(formData.slug)"
                                >
                                    <DeleteSvg class="text-alert-red" />
                                    Delete
                                </button>
                            </div>
                        </div>
                    </DropdownCard>
                </transition>
            </span>
        </div>
    </div>
    <DeleteModal
        v-if="showDeleteModal"
        @confirmDelete="confirmDelete"
        @cancelDelete="cancelDelete"
    />
</template>

<style scoped>
.showSetting {
    max-height: 1500px !important;
    transition: max-height 200ms ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}

.hideSetting {
    animation: 200ms ease 0s 1 normal none running cySQeB;
    max-height: 0 !important;
    transition: max-height 200ms ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}
</style>
