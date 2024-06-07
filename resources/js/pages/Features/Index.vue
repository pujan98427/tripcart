<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import { onMounted, ref, watch } from "vue";
import Button from "@/components/Button.vue";
import ReverseRightSvg from "@/svgs/ReverseRightSvg.vue";
import CodeBrowserSvg from "@/svgs/CodeBrowserSvg.vue";
import CssSvg from "@/svgs/CssSvg.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import {
    getFeature,
    updateStatus,
} from "@/services/features/index.ts";
import { createToaster } from "@/toast";

const toast = createToaster();
const enabledFeatures = ref({
    redirection: false,
    custom_script: false,
    custom_css: false,
    recaptcha: false,
});

onMounted(() => {
    getFeaturesStatus();
});

async function getFeaturesStatus() {
    try {
        const response = await getFeature();
        enabledFeatures.value = response.data.is_feature_enabled;
    } catch (error) {}
}

async function changeStatus(section) {
    try {
        const response = await updateStatus({ section: section });
        if (response) {
            toast.success(response.data.message);
        }
    } catch (error) {
        toast.error("Error while updating status");
    }
};

const updateFeatureStatus = (section) => {
    changeStatus(section);
};

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1200px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="">
                        <h2 class="text-3xl text-base-90">Features</h2>

                        <p class="text-base-70 text-sm mt-2">
                            Add powerful features to your website.
                        </p>
                        <div
                            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen "
                        ></div>

                        <div class="grid gap-5 grid-cols-3">
                            <!-- //redirection -->
                            <div class="border border-base-30  rounded-lg">
                                <div class="p-4">
                                    <ReverseRightSvg class="text-primary-100"/>
                                    <h3 class="  mt-2">Redirection</h3>
                                    <p class="mt-2 text-sm text-base-70">Easily manage the redirection for your website to fix errors and boosts site ranking.</p>
                                </div>
                                <div class="border-t border-base-30 "></div>
                                
                                <div class="flex items-center justify-between p-4">
                                    <SwitchToggle v-model="enabledFeatures.redirection" @update:model-value="updateFeatureStatus('redirect')" /> 
                                    <router-link :to="{ name: 'redirection' }" class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100">Configure</router-link>
                                </div>
                            </div>
                            <!-- //Custom Scripts -->
                            <div class="border border-base-30  rounded-lg">
                                <div class="p-4">
                                    <CodeBrowserSvg class="text-primary-100"/>
                                    <h3 class="  mt-2">Custom Scripts</h3>
                                    <p class="mt-2 text-sm text-base-70">Add custom scripts to header, body and footer of your website.</p>
                                </div>
                                <div class="border-t border-base-30 "></div>
                                
                                <div class="flex items-center justify-between p-4">
                                    <SwitchToggle v-model="enabledFeatures.custom_script" @update:model-value="updateFeatureStatus('custom_script')" />
                                    <router-link :to="{ name: 'custom-scripts' }" class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100">Configure</router-link>

                                </div>
                            </div>
                            <!-- //Custom Css -->
                            <div class="border border-base-30  rounded-lg">
                                <div class="p-4">
                                    <CssSvg class="text-primary-100"/>
                                    <h3 class="  mt-2">Custom CSS</h3>
                                    <p class="mt-2 text-sm text-base-70">Add custom CSS to override your site's default styling.</p>
                                </div>
                                <div class="border-t border-base-30 "></div>
                                
                                <div class="flex items-center justify-between p-4">
                                    <SwitchToggle v-model="enabledFeatures.custom_css" @update:model-value="updateFeatureStatus('custom_css')" /> 
                                    <router-link :to="{ name: 'custom-css' }" class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100">Configure</router-link>
                                </div>
                            </div>
                            
                            <!-- //ReCaptcha -->
                            <div class="border border-base-30  rounded-lg">
                                <div class="p-4">
                                    <CssSvg class="text-primary-100"/>
                                    <h3 class="  mt-2">reCaptcha Integration</h3>
                                    <p class="mt-2 text-sm text-base-70">Add reCaptcha.</p>
                                </div>
                                <div class="border-t border-base-30 "></div>
                                
                                <div class="flex items-center justify-between p-4">
                                    <SwitchToggle v-model="enabledFeatures.reCaptcha" @update:model-value="updateFeatureStatus('reCaptcha')" /> 
                                    <router-link :to="{ name: 'recaptcha' }" class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100">Configure</router-link>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped>
.slide-up-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
