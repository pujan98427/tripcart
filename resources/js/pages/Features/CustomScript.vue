<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import { useRouter } from "vue-router";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
const router = useRouter();
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import "vue-select/dist/vue-select.css";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Button from "@/components/Button.vue";
import { ref, onMounted } from "vue";
import {
    getFeature,
    storeFeature,
    updateStatus,
} from "@/services/features/index.ts";
import { createToaster } from "@/toast";
import SwitchToggle from "@/components/SwitchToggle.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";

const toast = createToaster();
const custom_script = ref({
    header: "",
    body: "",
    footer: "",
    google_scripts: "",
});

const enabledFeatures = ref({
    jquery: false,
});
const isLoading = ref(true);

onMounted(() => {
    getRedirections();
    getJqueryStatus();
});

async function getJqueryStatus() {
    try {
        const response = await getFeature();
        enabledFeatures.value = response.data.is_feature_enabled;
    } finally {
        isLoading.value = false;
    }
}

async function getRedirections() {
    try {
        const response = await getFeature();
        custom_script.value =
            response.data.custom_script ?? custom_script.value;
    } catch (error) {}
}

async function addCustomScripts() {    
    try {
        // Save custom scripts
        const response = await storeFeature({
            custom_script: custom_script.value,
        });
        
        // Save jQuery status
        await updateStatus({ 
            section: 'jquery', 
            value: enabledFeatures.value.jquery 
        });
        
        toast.success("Saved successfully");
    } catch (error) {
        toast.error("Error while saving changes");
    }
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px] overflow-hidden">
                <div class="max-w-[1139px] over px-8 py-4 bg-white mx-auto">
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
                        <h2 class="text-3xl text-base-90">Custom Scripts</h2>
                        <p class="text-base-70 text-sm mt-2">
                            Add custom scripts to header, body and footer of your website.
                        </p>
                        <div class="border-t border-base-30 my-6"></div>
                        
                       
                        
                        <form class="space-y-8" @submit.prevent="addCustomScripts">
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div
                                class="basis-[200px] inline-flex items-center gap-1.5"
                            >
                                <label
                                    class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                                    for="coupon_code"
                                >
                                    Load jQuery Library
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :centerMode="true"
                                        >
                                            This option loads the jQuery library to ensure any scripts that depend on it run smoothly.
                                        </ToolTip>
                                    </span>
                                </label>
                            </div>
                            <div v-if="!isLoading" class="flex-1 flex items-center">
                                <SwitchToggle v-model="enabledFeatures.jquery" />
                            </div>
                        </div>
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Insert Custom Meta tag or Script in
                                    
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :centerMode="true"
                                        >
                                        Insert HTML tags or scripts that requires loading immediately in the section. Common use cases include Google Search Console verification tags, chat scripts, custom styles, analytics tools or social platforms for site verification.
                                        </ToolTip>
                                    </span>
                                    </label
                                >
                                <textarea
                                    v-model="custom_script.google_scripts"
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded p-4 min-h-[164px]"
                                  >
                                
                                </textarea>
                                <span class="text-sm block mt-1">Example code: <code class="bg-base-20 ml-2 text-base-100 px-2 py-2
                                    text-sm font-mono"
                                    >&lt;meta name="google-site-verification" content="YOUR_VERIFICATION_CODE" /&gt;</code></span>
                            </div>
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Header</label
                                >
                                <textarea
                                    v-model="custom_script.header"
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded p-4 min-h-[164px]"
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
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded p-4 min-h-[164px]"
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
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded p-4 min-h-[164px]"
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
