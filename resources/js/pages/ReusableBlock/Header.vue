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
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import moment from "moment";
import DateSvg from "@/svgs/DateSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import SyncSvg from "@/svgs/SyncSvg.vue";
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

const publishedOn = ref(props.formData.published_on??new Date());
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
const updatePublishedOn = (date: string) => {
    props.formData.published_on = moment(date).format('DD MMM, YYYY');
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
                            <fieldset class="flex justify-between items-center">
                                <label
                                    class="text-sm inline-flex gap-3 font-semibold text-base-100 items-center"
                                    for=""
                                >
                                    <SyncSvg class="text-base-50" />
                                    Sync content
                                </label>
                                <SwitchToggle
                                    v-model="formData.sync_content"
                                    class="ml-2"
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
