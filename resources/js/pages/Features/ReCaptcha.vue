<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import { useRouter } from "vue-router";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
const router = useRouter();
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import EyeOffSvg from "@/svgs/EyeOffSvg.vue";
import { ref, onMounted } from "vue";
import ValidationError from '@/components/ValidationError.vue';
import {
    getFeature,
    storeFeature,
} from "@/services/features/index.ts";
import { createToaster } from "@/toast";

const toast = createToaster();
const redirectionTypes = [
    { name: "reCaptcha v2-checkbox", value: "v2-checkbox" },
    { name: "reCaptcha v2-invisible", value: "v2-invisible" },
    { name: "reCaptcha v3", value: "v3" },
];

const reCaptcha = ref({
    version: "",
    site_key: "",
    secret_key: "",
    callback: "",
});

const credential = ref({
    secret_key: {
        label: "6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI",
        input_type: "password",
    },
    site_key: {
        label: "6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI",
        input_type: "password",
    },
});

const reCaptchaValidation = ref({
    version: [],
    site_key: [],
    secret_key: [],
    callback: [],
});

onMounted(() => {
    getRedirections();
});

async function getRedirections() {
    try {
        const response = await getFeature();
        reCaptcha.value = response.data.reCaptcha ?? reCaptcha.value;
    } catch (error) {}
};

async function storeRedirection() {
    if(!reCaptcha.value.site_key){
        reCaptchaValidation.value.site_key = ["Site Key is required"];
        return;
    }
    try {
        const response = await storeFeature({ reCaptcha: reCaptcha.value });
        if (response) {
            toast.success(response.data.message);
            reCaptchaValidation.value = [];
        }
    } catch (error) {
        if(error.response.status === 422){
            reCaptchaValidation.value.site_key = ["Site Key is required"];
        }
        toast.error("Error while saving reCaptcha");
    }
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
                        <h2 class="text-3xl text-base-90">reCaptcha Integration</h2>
                        <p class="text-base-70 text-sm mt-2 leading-[2]">
                            Tripcart integrates with reCAPTCHA, a free service that protects your website from spam and abuse. Please note, these settings are required only if you decide to use the reCAPTCHA field. <a href="https://docs.tripcart.com/article/tools/#0-toc-title" class="text-primary-100" target="_blank" rel="noopener noreferrer nofollow"> Read more our detailed documentation.</a><br>
                            <span class="mt-1 inline-block">Please generate API key and API secret using reCAPTCHA.</span>   
                        </p>
                        <div class="border-t border-base-30 my-6"></div>

                        <form class="space-y-8" @submit.prevent="storeRedirection">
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
                                        v-model="reCaptcha.version"
                                        class="text-sm mt-1 max-w-[350px]"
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
                                    <div class="relative">
                                        <Input
                                            v-model="reCaptcha.site_key"
                                            class=""
                                            :placeholder="credential.site_key.label"
                                            :type="credential.site_key.input_type ?? 'password'"
                                        />
                                        <span
                                            v-if="credential.site_key.input_type == 'text'"
                                            class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                                        >
                                            <EyeSvg
                                                class="stroke-base-50 w-5"
                                                @click.prevent="
                                                    credential.site_key.input_type = 'password'
                                                "
                                            />
                                        </span>
                                        <span
                                            v-else
                                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                                        >
                                            <EyeOffSvg
                                                class="stroke-base-50 w-5"
                                                @click.prevent="
                                                    credential.site_key.input_type = 'text'
                                                "
                                            />
                                        </span>
                                        <ValidationError :errors="reCaptchaValidation.site_key"/>
                                    </div>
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
                                    <div class="relative">
                                        <Input
                                            v-model="reCaptcha.secret_key"
                                            class=""
                                            :placeholder="credential.secret_key.label"
                                            :type="credential.secret_key.input_type ?? 'password'"
                                        />
                                        <span
                                            v-if="credential.secret_key.input_type == 'text'"
                                            class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                                        >
                                            <EyeSvg
                                                class="stroke-base-50 w-5"
                                                @click.prevent="
                                                    credential.secret_key.input_type = 'password'
                                                "
                                            />
                                        </span>
                                        <span
                                            v-else
                                            class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                                        >
                                            <EyeOffSvg
                                                class="stroke-base-50 w-5"
                                                @click.prevent="
                                                    credential.secret_key.input_type = 'text'
                                                "
                                            />
                                        </span>
                                        <ValidationError :errors="reCaptchaValidation.secret_key"/>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4 hidden"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                        >Callback</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <textarea
                                    v-model="reCaptcha.callback"
                                    class="mt-1.5 w-full h-32 border border-base-30 rounded-lg p-4 min-h-[164px]"
                                    placeholder="Callback function here">
                                
                                    </textarea>
                                </div>
                            </div>
                            
                            
                            <div
                                class="border-t border-base-30 my-6 "
                            ></div>
                            <Button class="" type="submit">Save</Button>
                        </form>

                      
                    
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped></style>
