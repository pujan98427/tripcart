<script lang="ts" setup>
import { onMounted, ref, onUnmounted, watch } from "vue";
import Button from "@/components/Button.vue";
import { storeToRefs } from "pinia";
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { useRouter } from "vue-router";
import RankSvg from "@/svgs/RankSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { deleteTripData } from "@/services/trip";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import { useEventBus } from "@/eventBus";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { useAccountStore } from "@/store/account.store";
import PreviewLink from "@/components/PreviewLink.vue";
import SeoAnalyzer from "@/pages/PageSeoSetting/SeoAnalyzer.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import moment from "moment";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import DateSvg from "@/svgs/DateSvg.vue";
import { onClickOutside } from "@vueuse/core";
import SwitchToggle from "@/components/SwitchToggle.vue";
const expandDropdown = ref<boolean>(false);
const toast = createToaster();
const useTrip = useTripStore();
const accountStore = useAccountStore();
const { generalTrip, tripCheckerStack } = storeToRefs(useTrip);
const router = useRouter();
const tripSeo = ref(false);
const seoSnippets = ref(false);
const toggleTitleContenteditable = ref(false);
const { emitEvent } = useEventBus();
const props = defineProps({
    pageId: {
        type: Number,
        default: null,
    },
    tripUrl: {
        type: String,
        required: false,
    },
    seoTripData: {
        type: String,
        required: false,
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
const publishedOn = ref(new Date());
const isSticky = ref(false);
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
    try {
        const response = await deleteTripData(tripSlug);
        toast.success("Deleted Successfully !");
        await router.push({ name: "tour-listing" });
    } catch (error) {
        toast.error(error.response.data.message);
    }
};
const back = async () => {
    try {
        tripCheckerStack.value.is_back = true;
        router.push({ name: "tour-listing" });
    } catch (error) {
        toast.error(error.response.data.message);
    }
};
const cancelDelete = (): void => {
    show_delete_modal.value = false;
};

async function savedAsPublished() {
    try {
        if(!tripCheckerStack.value.current_slug){
            toast.error("The tour link field is required.");
            return;
        }
        tripCheckerStack.value.is_published = true;
        tripCheckerStack.value.save_loading = true;
        emitEvent("save-focus-keyword");
        emitEvent("tripChangeEventHandler", {
            component: props.currentComponent?.__name ?? "",
            is_published: true,
            is_updated: props.tripUrl ? true : false,
        });
    } catch (error) {
        toast.error(error.response);
    }
}

async function savedAsDraft() {
    try {
        if(!tripCheckerStack.value.current_slug){
            toast.error("The tour link field is required.");
            return;
        }
        tripCheckerStack.value.is_published = false;
        tripCheckerStack.value.draft_loading = true;
        emitEvent("save-focus-keyword");
        emitEvent("tripChangeEventHandler", {
            component: props.currentComponent?.__name ?? "",
            is_published: false,
            is_updated: props.tripUrl ? true : false,
        });
    } catch (error) {
        toast.error(error.response);
    }
}
const tourSettingDropdownRef = ref(null);
onClickOutside(tourSettingDropdownRef, (event) => {
    expandDropdown.value = false;
});


function toggleSeoModal() {
    tripSeo.value = !tripSeo.value;
}
function handleSeoModal() {
    seoSnippets.value = !seoSnippets.value;
}
function closeSeoAnalyzer() {
    tripSeo.value = !tripSeo.value;
}
function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    seoSnippets.value = false;
}

const emits = defineEmits(["toggleImageModalGeneral", "updateSelectedImages"]);

const toggleImageModalGeneral = (socialType: string) => {
    emits("toggleImageModalGeneral", socialType);
};

function selectSeoImage(image, socialType = null) {
    emits("updateSelectedImages", image, socialType);
}

function showDropdown() {
    expandDropdown.value = !expandDropdown.value;
}

const updatePublishedOn = (date: string) => {
    generalTrip.value.published_on = moment(date).format('DD MMM, YYYY');
}

const handleStickyChange = (value) => {
    generalTrip.value.is_sticky = value;
}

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

watch(() => generalTrip.value.published_on, (newValue) => {
    if (newValue) {
        publishedOn.value = newValue;
    }
});
watch(() => generalTrip.value.is_sticky, (newValue) => {
    isSticky.value = newValue;
});
</script>

<template>
    <div
        class="flex items-center justify-between bg-white px-8 py-4 sticky top-0 z-[99999] border-b border-base-30"
    >
        <div class="flex items-center text-base-100">
            <a class="hover:text-primary-100 cursor-pointer" @click="back">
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
            <PreviewLink :url="tripUrl" :darkColor="true" v-if="useTrip.generalTrip.name !=='' && props.seoTripData !=='' "  />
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
            <Button
                :primaryOutline="true"
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                :disabled="
                    (useTrip.isTripSaved && !tripCheckerStack.is_published) || (tripCheckerStack.save_loading || tripCheckerStack.draft_loading)
                "
                @button-clicked="savedAsDraft"
            >
                <spinner-svg1 class="mr-1 mt-0.5" v-if="tripCheckerStack.draft_loading"/> Draft
            </Button>
            <Button
                classes="py-[11px] inline-flex px-6 text-sm"
                @button-clicked="savedAsPublished" :disabled="tripCheckerStack.save_loading || tripCheckerStack.draft_loading"
            >
                <spinner-svg1 class="mr-1 mt-0.5" v-if="tripCheckerStack.save_loading"/> {{ tripCheckerStack.is_published ? "Update" : "Publish" }}
            </Button>
            <span
                class="border-l border-base-30 pl-4 relative"
     
            >
                <span
                    class="text-base-50 postSettingIcon cursor-pointer"
                    :class="expandDropdown ? 'text-primary-100' : ''"
                               @click="showDropdown"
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
                        class="min-w-[295px] top-[calc(100%_+_29px)] postSetting showSetting right-0 z-10 px-4 transition-[max-height] duration-10000 ease-in-out inline-block"
                        :class="expandDropdown ? '' : 'hideSetting'"
                        ref="tourSettingDropdownRef"
                    >
                    <fieldset>
                        <label
                            class="text-sm inline-flex gap-3 font-semibold text-base-100"
                            for=""
                        >
                            <DateSvg class="text-base-50" />
                            Date
                        </label>
                        <div class="flex items-center gap-1.5 flex-1 mt-2">
                            <vue-date-picker
                                :max-date="new Date()"
                                placeholder="Select starting date..."
                                :enable-time-picker="false"
                                class="w-full max-w-[336px] text-sm"
                                format="yyyy-MM-dd"
                                v-model="publishedOn"
                                @update:model-value="updatePublishedOn"
                            />
                        </div>
                    </fieldset>
                    <div class="border-b border-base-20 my-4"></div>
                    <fieldset class="flex items-center justify-between">
                           <label
                               class="text-sm flex-1 font-semibold text-base-100"
                               for=""
                           >
                               Make Sticky
                           </label>
                           <div class="">
                               <SwitchToggle
                                   v-model="isSticky"
                                   @update:modelValue="handleStickyChange"
                              />
                           </div>
                       </fieldset>
                    <div class="border-b border-base-20 my-4"></div>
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
        v-if="seoSnippets && props.pageId"
        :description="useTrip.generalTrip.description"
        :page-id="props.pageId"
        :agency-id="accountStore.companyProfile.id"
        :seoSelectedImage="props.seoSelectedImage"
        :slug="useTrip.generalTrip.slug"
        :title="useTrip.generalTrip.name"
        :url="tripUrl"
        page-type="trip"
        @closeModal="closeSeoModal"
        @openSeoGallery="toggleImageModalGeneral"
        @selectSeoImage="selectSeoImage"
    />
    <SeoAnalyzer
        v-if="props.pageId"
        :mode="tripSeo"
        :page-id="props.pageId"
        :agency-id="accountStore.companyProfile.id"
        page-type="trip"
        :url="tripUrl"
        :title="useTrip.generalTrip?.name"
        :content="{}"                    
        :focus-keywords="useTrip.generalTrip?.focus_keywords??[]" 
        @handleSeoModal="handleSeoModal"
        @closeSeoAnalyzer="closeSeoAnalyzer"
    />
</template>
<style>
.tripTitle:empty:before {
    content: "Add Tour title";
    color: #7d89af;
}
</style>
