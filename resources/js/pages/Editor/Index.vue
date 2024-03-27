<script lang="ts">
import TopHeaderDefaultComponent from "./component/Blocks/Header/TopHeaderDefault.vue";
import NavigationDefaultComponent from "./component/Blocks/Header/NavigationDefault.vue";
import FooterDefaultComponent from "./component/Blocks/Footer/FooterDefault.vue";
import ActivitiesDefaultComponent from "./component/Blocks/Content/Activities/ActivitiesDefault.vue";
import DestinationsDefaultComponent from "./component/Blocks/Content/Destinations/DestinationsDefault.vue";
import FeatureSectionDefaultComponent from "./component/Blocks/Content/FeaturesSection/FeatureSectionDefault.vue";
import HeroDefaultComponent from "./component/Blocks/Content/Hero/HeroDefault.vue";
import PopularPackagesDefaultComponent from "./component/Blocks/Content/PopularPackages/PopularPackagesDefault.vue";
import TourPackagesDefaultComponent from "./component/Blocks/Content/TourPackages/TourPackagesDefault.vue";
import TripGalleryDefaultComponent from "./component/Blocks/Content/Gallery/TripGalleryDefault.vue";
import AboutDefaultComponent from "./component/Blocks/Content/About/AboutDefault.vue";
import BlogDefaultComponent from "./component/Blocks/Content/Blog/BlogDefault.vue";
import ClientsAndPartnersDefaultComponent from "./component/Blocks/Content/ClientsAndPartners/ClientsAndPartnersDefault.vue";
import { pascalCase } from "change-case";


export default {
    components: {
        TopHeaderDefaultComponent,
        NavigationDefaultComponent,
        FooterDefaultComponent,
        ActivitiesDefaultComponent,
        DestinationsDefaultComponent,
        FeatureSectionDefaultComponent,
        HeroDefaultComponent,
        PopularPackagesDefaultComponent,
        TourPackagesDefaultComponent,
        TripGalleryDefaultComponent,
        AboutDefaultComponent,
        BlogDefaultComponent,
        ClientsAndPartnersDefaultComponent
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
import type { ContentBlocks } from "./definitions/contentBlocks.type";
import { useBuilderStore } from "@/store/useBuilderStore.js";

import {
    populateContentBlocks,
    populateAllBlocks
} from "./helpers/editorInitialBocksPopulate";

import {
    populateHeaderBlocks,
    populateAllHeaderBlocks
} from "./helpers/editorInitialHeaderPopulate";

import {
    populateFooterBlocks,
    populateAllFooterBlocks
} from "./helpers/editorInitialFooterPopulate";

import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import EditorSelection from "@/pages/Editor/component/Selection/EditorSelection.vue";

const builderStore = useBuilderStore();

onMounted(() => {
    // populateAllBlocks();
    // populateAllHeaderBlocks();
    // populateAllFooterBlocks();
    // populateContentBlocks();
    // populateHeaderBlocks();
    // populateFooterBlocks();
});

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
                <div :style="{ '--colorpicker-test': builderStore.color }"
                     class="container-1320 p-8 bg-[var(--colorpicker-test)] ml-auto 2xl:mx-auto">
                    <!--                    <template-->
                    <!--                        v-for="(headerblock, headerindex) in builderStore.headerBlocks"-->
                    <!--                        :key="headerindex"-->
                    <!--                    >-->
                    <!--                        <component-->
                    <!--                            :is="headerblock.component"-->
                    <!--                            :id="headerblock.id"-->
                    <!--                            :index="headerindex"-->
                    <!--                            :name="headerblock.name"-->
                    <!--                        />-->
                    <!--                    </template>-->
                    <template
                        v-for="(userBlockLayout, index) in builderStore.userBlockLayouts"
                        v-if="builderStore.userBlockLayouts"
                        :key="index"

                    >
                        <section class="relative group ">
                            <editor-selection v-if="userBlockLayout.block_type === 'content'"
                                              :index="index" :user-block-type="userBlockLayout.block_type"
                                              @handleCustomizerForBlockLayout="handleCustomizerForBlockLayout"
                            >
                                {{ userBlockLayout.name }}
                            </editor-selection>
                            <component
                                :is="getBlockComponent(userBlockLayout.identifier)"
                                :id="'userBlockLayout-' + userBlockLayout.id"
                                :index="index"
                                :layout_settings="userBlockLayout.layout_settings"
                                :name="userBlockLayout.name"
                                :style_settings="userBlockLayout.style_settings"
                                :user-block-id="userBlockLayout.id"
                            />
                        </section>
                    </template>
                    <!--                    <template-->
                    <!--                        v-for="(footerblock, footerindex) in builderStore.footerBlocks"-->
                    <!--                        :key="footerindex"-->
                    <!--                    >-->
                    <!--                        <component-->
                    <!--                            :is="footerblock.component"-->
                    <!--                            :id="footerblock.id"-->
                    <!--                            :index="footerindex"-->
                    <!--                            :name="footerblock.name"-->
                    <!--                        />-->
                    <!--                    </template>-->
                </div>
            </section>

            <TemplateLibrary />
        </main>
    </Layout>
</template>
<style lang="scss">
@import "../../../scss/frontend.scss";
[draggable="true"]{
    @apply shadow-9 bg-white hover:bg-white;
}
</style>
