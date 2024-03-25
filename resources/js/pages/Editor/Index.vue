<script setup lang="ts">
import { ref, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "./component/Header/Header.vue";
import EditorAside from "./component/asideNav/EditorAside.vue";
import type { ContentBlocks } from "./definitions/contentBlocks.type";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import {
    populateContentBlocks,
    populateAllBlocks,
} from "./helpers/editorInitialBocksPopulate";

import { populateHeaderBlocks,
    populateAllHeaderBlocks,} from "./helpers/editorInitialHeaderPopulate";

import { populateFooterBlocks,
    populateAllFooterBlocks,} from "./helpers/editorInitialFooterPopulate";

import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";

const builderStore = useBuilderStore();

onMounted(() => {
    populateAllBlocks();
    populateContentBlocks();
    populateAllHeaderBlocks();
    populateHeaderBlocks();
    populateAllFooterBlocks();
    populateFooterBlocks();
});

const toggleCustomizer = ref(true);
function handleCustomizer() {
    toggleCustomizer.value = !toggleCustomizer.value;
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <aside
                class="fixed top-0 bg-white bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
                :class="toggleCustomizer ? 'w-[320px]' : ''"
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
                        class="pt-[77px] pb-6 h-screen overflow-y-auto small-scroll"
                        v-if="toggleCustomizer"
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
                class=""
                :class="
                    toggleCustomizer
                        ? 'pl-[353px]'
                        : 'pl-0 transition-all ease-in-out'
                "
            >
                <div class="container-1320 p-8 bg-[var(--colorpicker-test)] ml-auto 2xl:mx-auto" :style="{ '--colorpicker-test': builderStore.color }">
                    <template
                        v-for="(headerblock, headerindex) in builderStore.headerBlocks"
                        :key="headerindex"
                    >
                        <component
                            :is="headerblock.component"
                            :id="headerblock.id"
                            :name="headerblock.name"
                            :index="headerindex"
                        />
                    </template>
                    <template
                        v-for="(block, index) in builderStore.contentBlocks"
                        :key="index"
                        
                    >
                        <component
                            :is="block.component"
                            :id="block.id"
                            :name="block.name"
                            :index="index"
                            :layout_settings="block.layout_settings"
                            :style_settings="block.style_settings"
                        />
                    </template>
                    <template
                        v-for="(footerblock, footerindex) in builderStore.footerBlocks"
                        :key="footerindex"
                    >
                        <component
                            :is="footerblock.component"
                            :id="footerblock.id"
                            :name="footerblock.name"
                            :index="footerindex"
                        />
                    </template>
                </div>
            </section>

            <TemplateLibrary />
        </main>
    </Layout>
</template>
<style lang="scss">
    @import "../../../scss/frontend.scss";
 
</style>
