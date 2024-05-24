<script lang="ts" setup>
import { onMounted, ref } from "vue";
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
import Modal from "@/components/Modal.vue";
import Input from "@/components/Input.vue";
import Warning from "@/components/Warning.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import CheckBox from "@/components/CheckBox.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";

let description = ref([]);
const toast = createToaster();
const useTrip = useTripStore();
const route = useRouter();
const tripSeo = ref(false);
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
});

function savedAsPublished(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/publish`)
        .then((response: AxiosResponse) => {
            useTrip.generalTrip.is_active = 1;
            toast.success("Tour published successfully");
            emits("saveChangedData");
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
}

function savedAsDraft(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/draft`)
        .then((response: AxiosResponse) => {
            useTrip.generalTrip.is_active = 0;
            toast.success("Tour saved as draft");
            emits("saveChangedData", true);
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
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
</script>

<template>
    <div class="flex items-center justify-between">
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
            <ButtonOutlinePrimary
                :disabled="!useTrip.isTripSaved"
                @button-clicked="savedAsDraft"
                @saveChangedData="saveChangedData"
            >
                Draft
            </ButtonOutlinePrimary>

            <Button
                :disabled="!useTrip.isTripSaved"
                @button-clicked="savedAsPublished"
                @saveChangedData="saveChangedData"
            >
                {{ useTrip.generalTrip.is_active == 1 ? "Save" : "Publish" }}
            </Button>
            <span class="text-base-50 border-l border-base-30 pl-4">
                <HorizontalDotSvg />
            </span>
        </div>
    </div>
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
.bg-custom {
    background: linear-gradient(
        to right,
        #e33e2b 0%,
        #f06818 18%,
        #fff 19%,
        #fff 19%,
        #f16b17 20%,
        #f1a104 38%,
        #fff 39%,
        #fff 39%,
        #f1a404 40%,
        #d9b507 58%,
        #fff 59%,
        #fff 59%,
        #d4b509 60%,
        #7bb02c 78%,
        #fff 79%,
        #fff 79%,
        #76ae2e 80%,
        #2da24c 100%
    );
}

.popup-enter-active,
.popup-leave-active {
    transition:
        all 0.2s cubic-bezier(0.5, 0, 0, 1.25),
        opacity 0.15s ease-out;
}

.popup-enter,
.popup-leave-to {
    opacity: 0;
    transform: scale(0.1);
}
</style>
