<script setup lang="ts">
import { ref, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "./component/Header/Header.vue";
import PopularPackage from "./component/PopularPackage.vue";
import Destination from "./component/Destination.vue";
import TourPackages from "./component/TourPackages.vue";
import Activity from "./component/Activity.vue";
import TripGallery from "./component/TripGallery.vue";
import EditorAside from "./component/nav/EditorAside.vue";
import SearchField from "@/components/SearchField.vue";
import Accordion from "@/components/Accordion.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import HeroSection from "./component/HeroSection.vue";
import FeatureSection from "./component/FeatureSection.vue";
import { ContentBlocks } from "./definitions/contentBlocks";
import { storeToRefs } from "pinia";

const builderStore = useBuilderStore();
const { contentBlocks }: ContentBlocks = storeToRefs(builderStore);

function populateContentBlocks(): void {
    contentBlocks.value = [
        {
            name: "Hero Section",
            identifier: "hero_section",
            component: HeroSection,
        },
        {
            name: "Featured Section",
            identifier: "featured_section",
            component: FeatureSection,
        },
        {
            name: "Featured Packages",
            identifier: "featured_packages",
            component: PopularPackage,
        },
    ];
}

onMounted(populateContentBlocks);

const selectedOption = ref("blocks");

function handleTabChange(event) {
    selectedOption.value = event.target.value;
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <aside
                class="w-[320px] fixed top-0 bg-white bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
            >
                <div
                    class="pt-[77px] pb-6 h-screen overflow-y-auto small-scroll"
                >
                    <EditorAside />
                </div>
            </aside>
            <section class="pl-[353px]">
                <div class="container-1320 p-8 bg-white ml-auto 2xl:mx-auto">
                    <!-- <Destination />
                    <TourPackages />
                    <Activity />
                    <TripGallery /> -->
                    <template
                        v-for="(block, index) in contentBlocks"
                        :key="index"
                    >
                        <component :is="block.component" />
                    </template>
                </div>
            </section>
            <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
            >
                <div
                    v-if="builderStore.togglePredefineBlock"
                    class="fixed top-0 border-y border-base-30 bottom-0 left-0 right-0 z-[9997] transition-all duration-300 ease-in-out"
                >
                    <div
                        class="overlay absolute -z-[1] top-0 left-0 right-0 bottom-0 transition-all duration-300 ease-in-out"
                        @click.prevent="builderStore.closePredefineBlock"
                    ></div>
                    <div class="relative z-0 w-[320px] ml-[321px]">
                        <div
                            class="pt-[77px] h-screen bg-white overflow-y-auto small-scroll shadow-[-4px_0px_8px_0px_#1B354B29]"
                        >
                            <div class="p-4 space-y-4">
                                <SearchField class="!w-full" />
                                <div
                                    class="p-1 rounded-lg flex bg-base-10 space-x-1"
                                >
                                    <span class="flex-1">
                                        <input
                                            id="travel-block"
                                            v-model="selectedOption"
                                            class="hidden peer"
                                            name=""
                                            type="radio"
                                            value="blocks"
                                            @change="handleTabChange"
                                        />
                                        <label
                                            class="block gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-6"
                                            for="travel-block"
                                        >
                                            Blocks
                                        </label>
                                    </span>
                                    <span class="flex-1">
                                        <input
                                            id="travel-component"
                                            v-model="selectedOption"
                                            class="hidden peer"
                                            name=""
                                            type="radio"
                                            value="components"
                                            @change="handleTabChange"
                                        />
                                        <label
                                            class="block gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-6 text-center w-full"
                                            for="travel-component"
                                        >
                                            Components
                                        </label>
                                    </span>
                                </div>
                            </div>
                            <!-- blocks -->
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <div
                                    v-if="selectedOption === 'blocks'"
                                    class=""
                                >
                                    <Accordion
                                        v-for="i in 18"
                                        class="border-t border-base-30 px-4 py-4"
                                    >
                                        <template #AccodionTitle>
                                            <strong
                                                class="text-sm font-semibold"
                                                >Hero Section</strong
                                            >
                                        </template>

                                        <div
                                            class="border-t border-base-30 mt-4 space-y-6 bg-primary-10 py-6 px-4 -mx-4 -mb-4"
                                        >
                                            <img
                                                src="https://img.freepik.com/free-vector/flat-cms-landing-page-template_23-2148807390.jpg?w=1380&t=st=1709791276~exp=1709791876~hmac=6a1dfc9dfab85778262c7731e3934ec2da9e9e458d2706a14d036d6307c3c856"
                                            />
                                        </div>
                                    </Accordion>
                                </div>
                            </transition>
                            <!-- components -->
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <div
                                    v-if="selectedOption === 'components'"
                                    class=""
                                >
                                    <Accordion
                                        v-for="i in 18"
                                        class="border-t border-base-30 px-4 py-4"
                                    >
                                        <template #AccodionTitle>
                                            <strong
                                                class="text-sm font-semibold"
                                                >Destinations Collection</strong
                                            >
                                        </template>

                                        <div
                                            class="border-t border-base-30 mt-4 space-y-6 bg-primary-10 py-6 px-4 -mx-4 -mb-4"
                                        >
                                            <img
                                                src="https://img.freepik.com/free-vector/flat-cms-landing-page-template_23-2148807390.jpg?w=1380&t=st=1709791276~exp=1709791876~hmac=6a1dfc9dfab85778262c7731e3934ec2da9e9e458d2706a14d036d6307c3c856"
                                            />
                                        </div>
                                    </Accordion>
                                </div>
                            </transition>
                        </div>
                    </div>
                </div>
            </transition>
        </main>
    </Layout>
</template>
