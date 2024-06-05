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

                        <form action="" class="space-y-8">
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Header</label
                                >
                                <textarea
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="Custom Scripts/Tags in head tag">
                                
                                </textarea>
                                <span class="text-sm text-base-60" >These scripts will be printed in the &lt;head&gt; section.</span>
                            </div>
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Body</label
                                >
                                <textarea
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="Custom Scripts/Tags in body tag">
                                
                                </textarea>
                                <span class="text-sm text-base-60" >These scripts will be printed just below the opening &lt;body&gt; tag. </span>
                            </div>
                            <div class="">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    >Footer</label
                                >
                                <textarea
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="Custom Scripts/Tags in body tag">
                                
                                </textarea>
                                <span class="text-sm text-base-60" >These scripts will be printed above the closing &lt;body&gt; tag. </span>
                            </div>
                           <Button>Save</Button>
                        </form>

                      
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped></style>
