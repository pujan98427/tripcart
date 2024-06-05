<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import { useRouter } from "vue-router";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
const router = useRouter();
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import GoBackButton from "../Trips/nav/GoBackButton.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";

const redirectionTypes = [
    { name: "301 - Permanent Redirect", value: "301" },
    { name: "302 - Temporary Redirect", value: "302" },
    { name: "303 - See Other", value: "303" },
    { name: "307 - Temporary Redirect", value: "307" },
    { name: "308 - Permanent Redirect", value: "308" },
];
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
                        <h2 class="text-3xl text-base-90">reCaptcha Integration</h2>
                        <p class="text-base-70 text-sm mt-2 leading-[2]">
                            Excurlo integrates with reCAPTCHA, a free service that protects your website from spam and abuse. Please note, these settings are required only if you decide to use the reCAPTCHA field. <a href="#" class="text-primary-100"> Read more our detailed documentation.</a><br>
                            <span class="mt-1 inline-block">Please generate API key and API secret using reCAPTCHA</span>   
                        </p>
                        <div class="border-t border-base-30 my-6"></div>

                        <form action="" class="space-y-8">
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                        >reCaptcha Version</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <v-select
                                        class="text-sm mt-1 max-w-[234px]"
                                        :options="redirectionTypes"
                                        clearable
                                        label="name"
                                        placeholder="Recaption Version"
                                    >
                                    </v-select>
                                </div>
                            </div>
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                        >Site Key</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <Input
                                        type="text"
                                        class=""
                                        placeholder="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                        >Secret Key</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <Input
                                        type="url"
                                        class=""
                                        placeholder="6LeIxAcTAAAAAGG-vFI1TnRWxMZNFuojJ4WifJWe"
                                    />
                                </div>
                            </div>
                            
                            
                        </form>

                        <div
                            class="border-t border-base-30 my-6 "
                        ></div>
                        <Button class="">Save</Button>
                      
                    
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped></style>
