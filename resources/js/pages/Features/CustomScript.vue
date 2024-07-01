<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import { useRouter } from "vue-router";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
const router = useRouter();
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import "vue-select/dist/vue-select.css";
import GoBackButton from "../Trips/nav/GoBackButton.vue";
import Button from "@/components/Button.vue";
import { ref, onMounted } from "vue";
import {
    getFeature,
    storeFeature, 
} from "@/services/features/index.ts";
import { createToaster } from "@/toast";

const toast = createToaster();
const custom_script = ref({
    header: "",
    body: "",
    footer: "",
});

onMounted(() => {
    getRedirections();
});

async function getRedirections() {
    try {
        const response = await getFeature();
        custom_script.value =
            response.data.custom_script ?? custom_script.value;
    } catch (error) {}
}

async function addCustomScripts() {    
    try {
        const response = await storeFeature({
            custom_script: custom_script.value,
        });
            toast.success("Saved successfully");
    } catch (error) {
        toast.error("Error while adding custom scripts");
    }
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px] overflow-hidden">
                <div class="max-w-[1200px] over px-8 py-4 bg-white ml-auto 2xl:mx-auto">
                    <div class="">
                        <GoBackButton @back="router.push({ name: 'features' })"
                            >Back to Features</GoBackButton
                        >
                        <div
                            class="border-t border-base-30 mt-4 mb-6 mx-[calc(50%_-_50vw)] w-screen"
                        ></div>
                        <h2 class="text-3xl text-base-90">Custom Scripts</h2>
                        <p class="text-base-70 text-sm mt-2">
                            Add custom scripts to header, body and footer of your website.
                        </p>
                        <div class="border-t border-base-30 my-6"></div>

                        <form class="space-y-8" @submit.prevent="addCustomScripts">
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Header</label
                                >
                                <textarea
                                    v-model="custom_script.header"
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="Custom Scripts/Tags in head tag">
                                
                                </textarea>
                                <span class="text-sm text-base-60" >These scripts will be printed in the <span class="bg-base-20 px-2 py-1">&lt;head&gt;</span> section.</span>
                            </div>
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Body</label
                                >
                                <textarea
                                    v-model="custom_script.body"
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="Custom Scripts/Tags in body tag">
                                
                                </textarea>
                                <span class="text-sm text-base-60" >These scripts will be printed just below the opening <span class="bg-base-20 px-2 py-1">&lt;body&gt;</span> tag. </span>
                            </div>
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Footer</label
                                >
                                <textarea
                                    v-model="custom_script.footer"
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="Custom Scripts/Tags in body tag">
                                
                                </textarea>
                                <span class="text-sm text-base-60" >These scripts will be printed above the closing <span class="bg-base-20 px-2 py-1">&lt;/body&gt;</span> tag. </span>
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
