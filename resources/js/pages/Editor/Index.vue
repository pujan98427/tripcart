<!-- This script tag is used without 'setup' attribute to import components. -->
<!--This code block will not work in script with 'setup' attribute below this code.-->
<script lang="ts">
import {
    HeaderDefaultComponent,
    HeaderOneComponent,
    HeaderTwoComponent,
    HeaderThreeComponent,
    HeaderFourComponent,
    FooterDefaultComponent,
    ActivitiesDefaultComponent,
    ActivitiesOneComponent,
    DestinationsDefaultComponent,
    DestinationsOneComponent,
    DestinationsTwoComponent,
    FeatureSectionDefaultComponent,
    HeroDefaultComponent,
    CallToActionDefaultComponent,
    CallToActionOneComponent,
    TourPackagesThreeComponent,
    TourPackagesDefaultComponent,
    TripGalleryDefaultComponent,
    AboutDefaultComponent,
    AboutOneComponent,
    BlogDefaultComponent,
    BlogOneComponent,
    ClientsAndPartnersDefaultComponent,
    TourPackagesOneComponent,
    TourPackagesTwoComponent,
    pascalCase,
} from "../Editor/helpers/builderBlockImporter";
import { FacebookLoader } from "vue-content-loader";
export default {
    components: {
        HeaderDefaultComponent,
        HeaderOneComponent,
        HeaderTwoComponent,
        HeaderThreeComponent,
        HeaderFourComponent,
        FooterDefaultComponent,
        ActivitiesDefaultComponent,
        ActivitiesOneComponent,
        DestinationsDefaultComponent,
        DestinationsOneComponent,
        DestinationsTwoComponent,
        FeatureSectionDefaultComponent,
        HeroDefaultComponent,
        CallToActionDefaultComponent,
        CallToActionOneComponent,
        TourPackagesThreeComponent,
        TourPackagesDefaultComponent,
        TripGalleryDefaultComponent,
        AboutDefaultComponent,
        AboutOneComponent,
        BlogDefaultComponent,
        ClientsAndPartnersDefaultComponent,
        BlogOneComponent,
        TourPackagesOneComponent,
        TourPackagesTwoComponent,
    },
    methods: {
        getBlockComponent(blockCode) {
            if (blockCode) {
                return pascalCase(blockCode) + "Component";
            }
        },
    },
};
</script>

<script lang="ts" setup>
import { ref, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "./component/Header/Header.vue";
import EditorAside from "./component/asideNav/EditorAside.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import DeleteModal from "@/components/DeleteModal.vue";
import Modal from "@/components/Modal.vue";

import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import EditorSelection from "@/pages/Editor/component/Selection/EditorSelection.vue";

const builderStore = useBuilderStore();

onMounted(() => {});

const showDeleteModal = ref(false);
const toggleCustomizer = ref(true);
const previousBlockLayoutIndexForSettings = ref(null);
const imageModal = ref(false);

function toggleCustomizerGallery() {
    imageModal.value = !imageModal.value;
}
function handleCustomizer() {
    toggleCustomizer.value = !toggleCustomizer.value;
}

function handleCustomizerForBlockLayout(blockLayout, index) {
    if (
        builderStore.openSettingTab === true &&
        index === previousBlockLayoutIndexForSettings.value
    ) {
        toggleCustomizer.value = false;
        builderStore.openSettingTab = false;
        return;
    }

    if (toggleCustomizer.value === false) {
        toggleCustomizer.value = true;
    }

    builderStore.openSettingTab = false;
    builderStore.changeSettingTab(blockLayout);
    previousBlockLayoutIndexForSettings.value = index;
}
console.log(builderStore.deleteBlockReference);

const confirmDelete = (): void => {
    const index = builderStore.deleteBlockReference[0][0];
    const id = builderStore.deleteBlockReference[0][1];
    builderStore.removeContentBlock(index, id);
    builderStore.resetDeleteBlock();
    builderStore.deleteBlock = false;
    document.body.style.overflow = "auto";

    // index = builderStore.deleteBlockReference[0];
    // id = builderStore.deleteBlockReference[1];
    //
};

function closeModal() {
    imageModal.value = false;
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <aside
                :class="toggleCustomizer ? 'w-[320px]' : ''"
                class="fixed top-0 bg-white bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
            >
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <div
                        v-if="toggleCustomizer"
                        class="pt-[77px] pb-6 h-screen overflow-y-auto small-scroll"
                    >
                        <EditorAside
                            @toggleCustomizerGallery="toggleCustomizerGallery"
                        />
                    </div>
                </transition>
                <div
                    class="absolute right-0 translate-x-full -translate-y-2/4 top-2/4"
                >
                    <button
                        class="w-11 h-11 flex items-center justify-center text-white bg-primary-100 rounded-r-lg"
                        @click="handleCustomizer"
                    >
                        <SettingSvg />
                    </button>
                </div>
            </aside>
            <section
                :class="
                    toggleCustomizer
                        ? 'pl-[353px]'
                        : 'pl-0 transition-all ease-in-out'
                "
                class=""
            >
                <div
                    v-if="builderStore.userBlockLayouts"
                    :style="{ '--colorpicker-test': builderStore.color }"
                    class="container-1320 p-8 bg-[var(--colorpicker-test)] ml-auto 2xl:mx-auto"
                >
                    <div
                        class="max-w-[860px] mx-auto"
                        v-if="builderStore.loader"
                    >
                        <FacebookLoader />
                    </div>
                    <template
                        v-else
                        v-for="(
                            userBlockLayout, index
                        ) in builderStore.userBlockLayouts"
                        :key="index"
                    >
                        <section
                            class="relative outline-option-wrapper scroll-mt-28"
                            :id="`userBlockLayout-${index}`"
                        >
                            <editor-selection
                                v-if="userBlockLayout.block_type !== 'footer'"
                                :block-layout-count="
                                    userBlockLayout.block_layout_count
                                "
                                :index="index"
                                :user-block-id="userBlockLayout.id"
                                :user-block-type="userBlockLayout.block_type"
                                @handle-customizer-for-block-layout="
                                    handleCustomizerForBlockLayout
                                "
                            >
                                {{ userBlockLayout.name }}
                            </editor-selection>
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <component
                                    :is="
                                        getBlockComponent(
                                            userBlockLayout.identifier,
                                        )
                                    "
                                    :id="'userBlockLayout-' + index"
                                    :index="index"
                                    :layout_settings="
                                        userBlockLayout.layout_settings
                                    "
                                    :name="userBlockLayout.name"
                                    :style_settings="
                                        userBlockLayout.style_settings
                                    "
                                    :user-block-id="userBlockLayout.id"
                                />
                            </transition>
                        </section>
                    </template>
                </div>
            </section>

            <TemplateLibrary />
        </main>
        <!-- @cancelDelete="showDeleteModal = false" -->
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <DeleteModal
                v-if="builderStore.deleteBlock"
                @confirmDelete="confirmDelete"
                @cancelDelete="builderStore.deleteBlock = false"
            />
        </transition>
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                v-if="imageModal"
                @closeModal="closeModal"
                title="Add image(s) to gallery"
            >
                <form>
                    <div class="">
                        <div class="">
                            <div class="mt-4">
                                <input
                                    id="gallery-upload"
                                    ref="fileInput"
                                    accept="image/*"
                                    multiple
                                    name="gallery-upload"
                                    style="display: none"
                                    type="file"
                                   
                                />

                                <label for="gallery-upload">
                                    <div
                                        class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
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
                            <template >
                                <ul class="flex flex-wrap gap-4 mt-4">
                                    <li
                                       
                                        class="flex-[0_0_165px] h-full w-full p-2 cursor-pointer rounded-xl border border-base-30"
                                    >
                                        <div
                                            class="relative bg-base-20 rounded-lg"
                                        >
                                            <button
                                                class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                                type="button"
                                               
                                            >
                                                <DeleteSvg />
                                            </button>
                                            <div
                                                class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                                >
                                                    <div
                                                        class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                    >
                                                        <img
                                                            :src="'./images/blocks/hero_default.jpg'"
                                                            alt="Preview"
                                                            class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </template>
                        </div>
                    </div>

                    <Button
                       
                        classes="py-[7px] px-6 mt-6"
                        type="submit"
                    >
                        Upload Image
                    </Button>
                    <div
                       
                        class="border-t border-base-30 my-10"
                    ></div>
                </form>

                <template >
                    <ul class="flex flex-wrap gap-4 mt-8">
                        <li
                           
                            class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30"
                        >
                            <div
                                class="relative bg-base-20 rounded-lg cursor-pointer"
                               
                            >
                                <div
                                    class="absolute -top-[18px] -right-[18px] z-10"
                                >
                                    <span class="flex items-center">
                                        <span class="inline-flex items-center">
                                            <input
                                              
                                                class="openInput hidden simple-checkbox1"
                                                type="radio"
                                            />

                                            <input
                                                class="openInput hidden simple-checkbox1"
                                                type="radio"
                                            />

                                            <label
                                               
                                                class="rounded-md border bg-white shadow-13 border-base-30 w-6 h-6 cursor-pointer"
                                            ></label>
                                        </span>
                                    </span>
                                </div>
                                <div
                                    class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                >
                                    <div
                                        class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                    >
                                        <div
                                            class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                        >
                                            <img
                                               
                                                :src="'./images/blocks/hero_default.jpg'"
                                                class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </template>
            </Modal>
        </transition>
    </Layout>
</template>
<style lang="scss">
@import "../../../scss/frontend.scss";
:root {
    --section-spacing: 40px 0 0 0;
}
@media screen and (min-width: 767px) {
    :root {
        --section-spacing: 96px 0 0 0;
    }
}

[draggable="true"] {
    @apply shadow-9 bg-white hover:bg-white;
}

.outline-option-wrapper {
    &:hover,
    &:focus-visible,
    &:target {
        .outline-option {
            @apply block;
        }
    }
}
</style>
