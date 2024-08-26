<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import { useRouter } from "vue-router";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
const router = useRouter();
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Button from "@/components/Button.vue";
import { ref, onMounted } from "vue";
import {
    getFeature,
    storeFeature,
} from "@/services/features/index.ts";
import { createToaster } from "@/toast";


const toast = createToaster();
const custom_css = ref({
    css: "",
});

onMounted(() => {
    getRedirections();
});

async function getRedirections() {
    try {
        const response = await getFeature();
        custom_css.value =
            response.data.custom_css ?? custom_css.value;
    } catch (error) {}
};

async function storeCustomCss() {
    try {
        const response = await storeFeature({custom_css: custom_css.value});
        toast.success(response.data.message);
    } catch (error) {}
};

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px] overflow-hidden">
                <div class="max-w-[1200px] over px-8 py-4 bg-white mx-auto">
                    <div class="">
                        <div class="flex items-center text-base-90 font-medium">
                            <router-link
                                :to="{ name: 'features' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                                >
                                    <ArrowLeftSvg />
                            </router-link>
                            Back
                        </div>
                        <div
                            class="border-t border-base-30 mt-4 mb-6 mx-[calc(50%_-_50vw)] w-screen"
                        ></div>
                        <h2 class="text-3xl text-base-90">Custom CSS</h2>
                        <p class="text-base-70 text-sm mt-2">
                            Add custom CSS to override your site's default styling.
                        </p>
                        <div class="border-t border-base-30 my-6"></div>

                        <form class="space-y-8" @submit.prevent="storeCustomCss">
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Add Your CSS</label
                                >
                                <textarea
                                    v-model="custom_css.css"
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[380px]"
                                    placeholder="Custom Css">
                                
                                </textarea>
                            </div>
                           
                           <Button type="submit">Save</Button>
                        </form>

                      
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped></style>
