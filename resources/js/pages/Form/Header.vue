<script lang="ts" setup>
import { ref } from "vue";
import Button from "@/components/Button.vue";
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { useRoute,useRouter } from "vue-router";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { storeToRefs } from "pinia";
import { customFormStore } from "@/store/customFormStore";
const formStore = customFormStore();
const { customForm } = storeToRefs(formStore);
const toast = createToaster();
const useTrip = useTripStore();
const route = useRoute();
const router = useRouter();
const tripSeo = ref(false);
const toggleTitleContenteditable = ref(false);

const show_delete_modal = ref(false);

const confirmDelete = (): void => {
    show_delete_modal.value = false;
};

const cancelDelete = (): void => {
    show_delete_modal.value = false;
};

function formModal() {
    tripSeo.value = !tripSeo.value;
}

function closeformModal() {
    document.body.classList.remove("overflow-hidden");
    tripSeo.value = false;
}

function FormTitle(text) {
    customForm.value.title = text;
}
function toggleContentEditable() {
    toggleTitleContenteditable.value = !toggleTitleContenteditable.value;
    const formTitleElement = document.querySelector(".formTitle");
    if (formTitleElement instanceof HTMLElement) {
        setTimeout(() => {
            formTitleElement.focus();
        }, 0);
    }
}
const back = () => {
    router.push({ name: "form" });
    formStore.$reset();
};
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
                    class="font-semibold openInput line-clamp-1 pr-8 text-xl min-w-[16px] max-w-[466px] formTitle"
                    :contenteditable="
                        toggleTitleContenteditable ? 'true' : 'false'
                    "
                    @input="FormTitle($event.target.innerText)"
                >
                    {{ customForm.title }}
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
            <Button classes="py-[11px] inline-flex px-6 text-sm" @click.prevent="formStore.$saveForm"> Save </Button>
            <button class="text-alert-red hover:text-alert-red/90" v-if="route.name === 'form-edit'" @click.prevent="formStore.toggleDeleteModal(customForm.slug)">
                <DeleteSvg />
            </button>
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
        :agency-id="accountStore.companyProfile.id"
        :seoSelectedImage="props.seoSelectedImage"
        :slug="useTrip.generalTrip.slug"
        :title="useTrip.generalTrip.name"
        :url="tripUrl"
        page-type="trip"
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
