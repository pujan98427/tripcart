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

                        <div class="grid gap-5 lg:grid-cols-3">
                            <!-- //redirection -->
                            <div class="border border-base-30  rounded-lg">
                                <div class="p-4">
                                    <ReverseRightSvg class="text-primary-100"/>
                                    <h3 class="  mt-2">Redirection</h3>
                                    <p class="mt-2 text-sm text-base-70">Easily manage the redirection for your website to fix errors and boosts site ranking.</p>
                                </div>
                                <div class="border-t border-base-30 "></div>
                                
                                <div class="flex items-center justify-between p-4">
                                    <SwitchToggle /> 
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
                                    <SwitchToggle /> 
                                    <router-link :to="{ name: 'custom-scripts' }" class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100">Configure</router-link>

                                </div>
                            </div>
                            <!-- //Custom Scripts -->
                            <div class="border border-base-30  rounded-lg">
                                <div class="p-4">
                                    <CssSvg class="text-primary-100"/>
                                    <h3 class="  mt-2">Custom CSS</h3>
                                    <p class="mt-2 text-sm text-base-70">Add custom CSS to override your site's default styling.</p>
                                </div>
                                <div class="border-t border-base-30 "></div>
                                
                                <div class="flex items-center justify-between p-4">
                                    <SwitchToggle /> 
                                    <router-link :to="{ name: 'custom-css' }" class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100">Configure</router-link>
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
