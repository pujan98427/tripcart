<script lang="ts" setup>
import { onMounted, ref, onUnmounted } from "vue";
import Button from "@/components/Button.vue";
import { storeToRefs } from "pinia";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import FacebookSvg from "@/svgs/FacebookSvg.vue";
import TwitterSvg from "@/svgs/TwitterSvg.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import axios, { AxiosError, AxiosResponse } from "axios";
import { useRouter } from "vue-router";
import RankSvg from "@/svgs/RankSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import Modal from "@/components/Modal.vue";
import Input from "@/components/Input.vue";
import Warning from "@/components/Warning.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import CheckBox from "@/components/CheckBox.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { saveDraftTrip,deleteTripData, savePublishTrip } from "@/services/trip";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import { useEventBus } from '@/eventBus';
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteModal from "@/components/DeleteModal.vue";
const expandDropdown = ref<boolean>(false);
let description = ref([]);
const toast = createToaster();
const useTrip = useTripStore();
const { generalTrip,tripCheckerStack } = storeToRefs(useTrip);
const router = useRouter();
const tripSeo = ref(false);
const toggleTitleContenteditable = ref(false);
const { emitEvent } = useEventBus();
const props = defineProps({
    pageId: {
        type: Number,
        default: null,
    },
    tripUrl: {
        type: String,
        required: true,
    },
    currentComponent: {
        type: String,
        required: true,
    },
    seoSelectedImage: {
        type: Object,
        default: null,
    },
    showPostCategory: {
        type: Boolean,
        default: true,
    },
});

const show_delete_modal = ref(false);
const deleteSlug = ref("");


const toggleDeleteModal = (slug: string): void => {
    show_delete_modal.value = !show_delete_modal.value;
    deleteSlug.value = slug;
};

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    deleteTrip(deleteSlug.value);
};
const deleteTrip = async (tripSlug) => {
    try{
        const response = await deleteTripData(tripSlug);
        toast.success("Deleted Successfully !");
        await router.push({ name: "trips-list" });
    }catch (error) {
        toast.error(error.response.data.message);
    }
};
const back = async () => {
    try{
        localStorage.setItem('trip_is_published', generalTrip.value.is_published.toString());
        router.push({ name: "trips-list" });
        setTimeout(() => {
            localStorage.removeItem('trip_is_published');
        }, 1500);
    }catch (error) {
        toast.error(error.response.data.message);
    }
};
const cancelDelete = (): void => {
    show_delete_modal.value = false;
};


async function savedAsPublished() {
    try {
          generalTrip.value.is_published = true;
          tripCheckerStack.value.is_published = true;
        emitEvent('tripChangeEventHandler', { component:props.currentComponent?.__name??'', is_published:true,is_updated:props.tripUrl?true:false });
    } catch (error) {
        toast.error(error.response);
    }
}

async function savedAsDraft() {
    try {
        generalTrip.value.is_published = false;
        tripCheckerStack.value.is_published = false;
        emitEvent('tripChangeEventHandler', {component:props.currentComponent?.__name??'', is_published:false,is_updated:props.tripUrl?true:false });
    } catch (error) {
        toast.error(error.response);
    }
}

function toggleSeoModal() {
    tripSeo.value = !tripSeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    tripSeo.value = false;
}

const emits = defineEmits([
    "toggleImageModalGeneral",
    "updateSelectedImages",
    "removeSeoSelectedImage",
]);

const toggleImageModalGeneral = (socialType: string) => {
    emits("toggleImageModalGeneral", socialType);
};

function selectSeoImage(image, socialType = null) {
    emits("updateSelectedImages", image, socialType);
}

const removeSeoSelectedImage = (socialType = null) => {
    emits("removeSeoSelectedImage", socialType);
};

function showDropdown() {
    expandDropdown.value =  !expandDropdown.value;
}
const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".postSetting") &&
        !event.target.closest(".postSettingIcon") &&
        !event.target.closest(".post-image-modal")
    ) {
        expandDropdown.value = false;
    }
};

onMounted(() => {
    window.addEventListener("click", emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});
function TripTitle(text) {
    useTrip.generalTrip.name = text;
}
function toggleContentEditable() {
    toggleTitleContenteditable.value = !toggleTitleContenteditable.value;
    const tripTitleElement = document.querySelector(".tripTitle");
    if (tripTitleElement instanceof HTMLElement) {
        setTimeout(() => {
            tripTitleElement.focus();
        }, 0);
    }
}
</script>

<template>
    <div
        class="flex items-center justify-between bg-white px-8 py-4 sticky top-0 z-[99999] border-b border-base-30"
    >
        <div class="flex items-center text-base-100">
            <a
                class="hover:text-primary-100"
                @click="back"
            >
                <ArrowLeftSvg />
            </a>
            <div
                class="overflow-hidden relative border-l border-base-30 ml-4 pl-6"
            >
                <h1
                    class="font-semibold openInput line-clamp-1 pr-8 text-xl min-w-[16px] max-w-[466px] tripTitle"
                    :contenteditable="
                        toggleTitleContenteditable ? 'true' : 'false'
                    "
                    @input="TripTitle($event.target.innerText)"
                >
                    {{ useTrip.generalTrip.name }}
                </h1>
                <button
                    class="hover:text-primary-100 absolute right-0 top-1.5"
                    :class="
                        toggleTitleContenteditable ? 'text-primary-100' : ''
                    "
                    @click.prevent="toggleContentEditable"
                >
                    <EditSvg />
                </button>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <!-- :href="postUrl"
                v-if="!createMode" -->
            <a
                :href="tripUrl ?? '#'"
                target="_blank"
                class="text-base-100 hover:text-primary-100"
            >
                <PreviewSvg />
            </a>
            <button
                v-if="props.pageId"
                @click.prevent="toggleSeoModal"
                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
            >
                <span>
                    <RankSvg />
                </span>
                SEO
            </button>
            <ButtonOutlinePrimary
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                :disabled="tripCheckerStack.is_published == 0"
                @button-clicked="savedAsDraft"
            >
                Draft
            </ButtonOutlinePrimary>
            <Button
                classes="py-[11px] inline-flex px-6 text-sm"
                @button-clicked="savedAsPublished"
            >
                {{ tripCheckerStack.is_published == 1 ? "Update" : "Publish" }}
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
                        class="min-w-[295px] postSetting showSetting right-0 z-10 px-4 transition-[max-height] duration-10000 ease-in-out inline-flex"
                        :class="expandDropdown ? '' : 'hideSetting'"
                    >
                            <div class="inline-flex">
                                <button
                                    class="text-sm inline-flex gap-3 group font-semibold text-base-100 hover:text-alert-red"
                                    @click="toggleDeleteModal(generalTrip.slug)"
                                >
                                    <DeleteSvg class="text-alert-red" />
                                    Delete
                                </button>
                            </div>

                    </DropdownCard>
                </transition>
            </span>
        </div>
    </div>

    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <DeleteModal
            v-if="show_delete_modal"
            @confirmDelete="confirmDelete"
            @cancelDelete="cancelDelete"
        />
    </transition>
    <PageSeoSetting
        v-if="tripSeo && props.pageId"
        :description="useTrip.generalTrip.description"
        :page-id="props.pageId"
        :seoSelectedImage="props.seoSelectedImage"
        :slug="useTrip.generalTrip.slug"
        :title="useTrip.generalTrip.name"
        :url="tripUrl"
        page-type="trip"
        style="z-index: 9999"
        @closeModal="closeSeoModal"
        @openSeoGallery="toggleImageModalGeneral"
        @removeSeoSelectedImage="removeSeoSelectedImage"
        @selectSeoImage="selectSeoImage"
    />
</template>
<style>
.tripTitle:empty:before {
    content: "Add Tour title";
    color: #7d89af;
}
</style>
