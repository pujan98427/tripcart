<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import RadioHiddenToggle from "@/components/RadioHiddenToggle.vue";
import WPTravelEngineSvg from "@/svgs/WPTravelEngineSvg.vue";
import WordPressSvg from "@/svgs/WordPressSvg.vue";
import Button from "@/components/Button.vue";
import ImportModal from "./ImportModal.vue";
import { onMounted, ref } from "vue";
import { useImportStore } from "@/store/import.store";

const importStore = useImportStore();
const showImportModal = ref(false);
const importTypeModel = ref("wp-post-page");
const importOptions = [
    {
        type: "wp-post-page",
        title: "WordPress Post & Page",
        description: "Seamlessly import your WordPress content into Tripcart.",
        icon: WordPressSvg,
    },
    {
        type: "wp-travel-engine",
        title: "WP Travel Engine",
        description:
            "Easily import your WP Travel Engine content into Tripcart.",
        icon: WPTravelEngineSvg,
    },
];

const changeImportType = (index) => {
    importStore.importType = importOptions[index];
    importTypeModel.value = importOptions[index].type;
};
const closeModal = () => {
    showImportModal.value = false;
    importStore.clearData();
};
onMounted(() => {
    importStore.importType = importOptions[0];
});
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="relative">
                <div class="max-w-[1200px] p-8 pr-16 laptop-md:pr-[92px] w-full mx-auto">
                    <div class="space-y-1 pb-6 mb-6 border-b border-base-20">
                        <h2 class="text-3xl text-base-100 leading-9">Import</h2>
                        <p class="text-sm text-base-70 leading-7">
                            Easily migrate all your posts, pages or trips
                            content to Tripcart.
                            <a
                                class="text-primary"
                                href="https://tripcart.com/wp-content/uploads/2025/03/wordpress-to-tripcart.zip"
                                >Download WordPress Plugin</a
                            >
                        </p>
                    </div>
                    <div
                        class="flex items-center justify-between gap-5 flex-col md:flex-row pb-6 mb-6 border-b border-base-20"
                    >
                        <div
                            class="flex-1"
                            v-for="(option, index) in importOptions"
                            :key="option.type"
                        >
                            <RadioHiddenToggle
                                :name="'import-type'"
                                :value="option.type"
                                v-model="importTypeModel"
                                @click.prevent="changeImportType(index)"
                                class="border-base-20 rounded-xl"
                            >
                                <!-- v-model="importType" -->

                                <div class="flex gap-3 items-center">
                                    <component
                                        :is="option.icon"
                                        class="w-14 h-14"
                                    />
                                    <div class="space-y-[2px]">
                                        <h3
                                            class="text-base-100 text-[16px] font-semibold leading-6"
                                        >
                                            {{ option.title }}
                                        </h3>
                                        <p
                                            class="text-base-80 font-normal leading-5"
                                        >
                                            {{ option.description }}
                                        </p>
                                    </div>
                                </div>
                            </RadioHiddenToggle>
                        </div>
                    </div>
                    <Button @click="showImportModal = true">
                        Proceed to Next Step
                    </Button>
                </div>
                <ImportModal :show="showImportModal" @close="closeModal" />
            </section>
        </main>
    </Layout>
</template>
