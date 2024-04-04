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
} from '../Editor/helpers/builderBlockImporter';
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
        }
    }
};
</script>

<script lang="ts" setup>
import { ref, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "./component/Header/Header.vue";
import EditorAside from "./component/asideNav/EditorAside.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import DeleteModal from "@/components/DeleteModal.vue";


import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import EditorSelection from "@/pages/Editor/component/Selection/EditorSelection.vue";

const builderStore = useBuilderStore();

onMounted(() => {
});

const showDeleteModal = ref(false);
const toggleCustomizer = ref(true);
const previousBlockLayoutIndexForSettings = ref(null);

function handleCustomizer() {
    toggleCustomizer.value = !toggleCustomizer.value;
}

function handleCustomizerForBlockLayout(blockLayout, index) {
    if (builderStore.openSettingTab === true && index === previousBlockLayoutIndexForSettings.value) {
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

const confirmDelete = ():void =>{
    const index = builderStore.deleteBlockReference[0][0];
    const id = builderStore.deleteBlockReference[0][1];
    builderStore.removeContentBlock(index, id)
    builderStore.resetDeleteBlock();
    builderStore.deleteBlock = false;
    document.body.style.overflow="auto";
    
    // index = builderStore.deleteBlockReference[0];
    // id = builderStore.deleteBlockReference[1];
    // 
};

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
                        <EditorAside />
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
                    <div class="max-w-[860px] mx-auto" v-if="builderStore.loader" >
                        <FacebookLoader />
                    </div>
                    <template
                       v-else
                        v-for="(userBlockLayout, index) in builderStore.userBlockLayouts"
                        :key="index"
                    >
                        <section class="relative outline-option-wrapper scroll-mt-12">
                            <editor-selection
                                v-if="userBlockLayout.block_type !== 'footer'"
                                :block-layout-count="userBlockLayout.block_layout_count"
                                :index="index"
                                :user-block-id="userBlockLayout.id"
                                :user-block-type="userBlockLayout.block_type"
                                @handle-customizer-for-block-layout="handleCustomizerForBlockLayout"
                            >
                                {{ userBlockLayout.name }}
                            </editor-selection>
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95">

                                <component
                                    :is="getBlockComponent(userBlockLayout.identifier)"
                                    :id="'userBlockLayout-' + index"
                                    :index="index"
                                    :layout_settings="userBlockLayout.layout_settings"
                                    :name="userBlockLayout.name"
                                    :style_settings="userBlockLayout.style_settings"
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
        <DeleteModal v-if="builderStore.deleteBlock" @confirmDelete="confirmDelete" @cancelDelete="builderStore.deleteBlock = false"/>
    </Layout>
</template>
<style lang="scss">
@import "../../../scss/frontend.scss";
:root{
    --section-spacing:40px 0 0 0;
}
@media screen and (min-width: 767px) {
    :root{
        --section-spacing:96px 0 0 0;
    }
}

[draggable="true"] {
    @apply shadow-9 bg-white hover:bg-white;
}

.outline-option-wrapper {
    &:hover, &:focus-visible, &:target {
        .outline-option {
            @apply block;
        }
    }
}
</style>
