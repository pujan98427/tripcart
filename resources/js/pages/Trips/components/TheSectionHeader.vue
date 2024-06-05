<script lang="ts" setup>
import { onMounted, ref, onUnmounted } from "vue";
import Button from "@/components/Button.vue";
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
import { saveDraftTrip, savePublishTrip } from "@/services/trip";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import { useEventBus } from '@/eventBus';
const expandDropdown = ref<boolean>(false);
let description = ref([]);
const toast = createToaster();
const useTrip = useTripStore();
const route = useRouter();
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
    seoSelectedImage: {
        type: Object,
        default: null,
    },
    showPostCategory: {
        type: Boolean,
        default: true,
    },
});

async function savedAsPublished() {
    try {
        const response = await savePublishTrip(useTrip.getOldSlug);
        useTrip.generalTrip.is_active = "1";
        toast.success("Tour published successfully");
        emitEvent('myEvent', { message: 'Hello from Component A!' });
        emits("saveChangedData");
    } catch (error) {
        toast.error(error.response.data.message);
    }
}

async function savedAsDraft() {
    try {
        const response = await saveDraftTrip(useTrip.getOldSlug);
        useTrip.generalTrip.is_active = "0";
        toast.success("Tour saved as draft");
        emitEvent('myEvent', { message: 'Hello from Component A!' });
        emits("saveChangedData", true);
    } catch (error) {
        toast.error(error.response.data.message);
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
    "saveChangedData",
]);

const saveChangedData = () => {
    emitEvent('myEvent', { message: 'Hello from Component A!' });
    emits("saveChangedData");
};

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
    expandDropdown.value = true;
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
            <router-link
                class="hover:text-primary-100"
                :to="{ name: 'trips-list' }"
            >
                <ArrowLeftSvg />
            </router-link>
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
                    @click="toggleContentEditable"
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
                :disabled="!useTrip.isTripSaved"
                @button-clicked="savedAsDraft"
                @saveChangedData="saveChangedData"
            >
                Draft
            </ButtonOutlinePrimary>
            <Button
                classes="py-[11px] inline-flex px-6 text-sm"
                :disabled="!useTrip.isTripSaved"
                @button-clicked="savedAsPublished"
                @saveChangedData="saveChangedData"
            >
                {{ useTrip.generalTrip.is_active == 1 ? "Save" : "Publish" }}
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
                    v-if="showPostCategory"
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
                        class="min-w-[295px] postSetting showSetting right-0 z-10 px-4 transition-[max-height] duration-10000 ease-in-out"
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
                                        class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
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
                                        class="group mx-auto relative h-[198px] rounded-lg overflow-hidden"
                                    >
                                        <img
                                            :src="props.selectedImage.path"
                                            class="rounded-lg w-full h-full object-cover"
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
                                            class="group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded border text-alert-red border-base-30 font-medium transition-all hover:bg-alert-red hover:text-white hover:border-alert-red py-[7px] px-6 text-sm"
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
                                    <CategorySvg class="text-base-50" />
                                    Categories
                                </label>
                                <v-select
                                    :options="postCategories"
                                    clearable
                                    class="w-full mt-2 text-sm"
                                    placeholder="Select Category"
                                    selectOnTab
                                    multiple
                                    v-model="formData.post_category_id"
                                    :reduce="
                                        (post_category) => post_category.id
                                    "
                                >
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                    <template #list-footer>
                                        <div
                                            class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                                        >
                                            <button
                                                class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                                                type="button"
                                                @click="toggleCategoryModal"
                                            >
                                                Add New Post Category
                                            </button>
                                        </div>
                                    </template>
                                </v-select>
                                <ValidationError
                                    :errors="validationErrors.post_category_id"
                                />
                            </fieldset>
                            <div class="border-b border-base-20 my-4"></div>
                            <fieldset>
                                <label
                                    class="text-sm inline-flex gap-3 font-semibold text-base-100"
                                    for=""
                                >
                                    <UserSvg class="text-base-50" />
                                    Author
                                </label>
                                <v-select
                                    :options="authors"
                                    v-model="formData.author_id"
                                    clearable
                                    class="w-full mt-2 text-sm"
                                    placeholder="Select Author"
                                    selectOnTab
                                    :reduce="(author) => author.id"
                                >
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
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

    <!-- <div class="flex items-center justify-between">
        <h2 class="text-xl text-base-90 mb-4">
            <slot></slot>
        </h2>
        <div class="flex items-center justify-end gap-4">
            <button
                v-if="props.pageId"
                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded inline-flex tex-sm items-center gap-2 hover:bg-[] text-white px-6 py-[6px]"
                @click.prevent="toggleSeoModal"
            >
                <span>
                    <RankSvg />
                </span>
                SEO
            </button>
            {{ useTrip.name }}
            

           
            <span class="text-base-50 border-l border-base-30 pl-4">
                <HorizontalDotSvg />
            </span>
        </div>
    </div> -->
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
