<script setup lang="ts">
import { ref, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import Header from "./component/Header/Header.vue";
import EditorAside from "./component/nav/EditorAside.vue";
import type { ContentBlocks } from "./definitions/contentBlocks.type";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import {
    populateContentBlocks,
    populateAllBlocks,
} from "./helpers/editorInitialBocksPopulate";

import TemplateLibrary from "./component/template-library/TemplateLibrary.vue";

const builderStore = useBuilderStore();

onMounted(() => {
    populateAllBlocks();
    populateContentBlocks();
});
</script>

<template>
    <Layout>
        <Header />
        ``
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
                    <template
                        v-for="(block, index) in builderStore.contentBlocks"
                        :key="index"
                    >
                        <component
                            :is="block.component"
                            :id="block.id"
                            :name="block.name"
                            :index="index"
                        />
                    </template>
                </div>
            </section>

            <TemplateLibrary />
        </main>
    </Layout>
</template>
