<script setup lang="ts">

import { computed, onMounted, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import ValidationError from "@/components/ValidationError.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import SlashDividerSvg from "@/svgs/SlashDividerSvg.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import LinkSvg from "@/svgs/LinkSvg.vue";
const toast = createToaster();
const isSeoDataFetched = ref(false);
interface seoDataInterface {
    trip: string
    destination: string
    activity: string
    is_breadcrumb_enabled: boolean,
    breadcrumb_separator: string,
    homepage_label: string,
    is_trip_schema_enabled: boolean,
    is_post_schema_enabled: boolean,
    is_faq_schema_enabled: boolean,
}

interface validationErrorInterface {
    trip: Array<string>,
    destination: Array<string>,
    activity: Array<string>,
    is_breadcrumb_enabled: Array<string>,
    breadcrumb_separator: Array<string>,
    homepage_label: Array<string>,
    is_trip_schema_enabled: Array<string>,
    is_post_schema_enabled: Array<string>,
    is_faq_schema_enabled: Array<string>,
}

const seoData = ref<seoDataInterface>({
    trip: '',
    destination: '',
    activity: '',
    is_breadcrumb_enabled: true,
    breadcrumb_separator: '',
    homepage_label: '',
    is_trip_schema_enabled: true,
    is_post_schema_enabled: true,
    is_faq_schema_enabled: true,
})

const validationErrors = ref<validationErrorInterface>({
    trip: [],
    destination: [],
    activity: [],
    is_breadcrumb_enabled: [],
    breadcrumb_separator: [],
    homepage_label: [],
    is_trip_schema_enabled: [],
    is_post_schema_enabled: [],
    is_faq_schema_enabled: [],
})

onMounted(() => {
    fetchSeo();
})

const fetchSeo = (): void => {
    isSeoDataFetched.value = false;
    axios.get('/api/v1/get-seo')
        .then((response) => {
            seoData.value = response.data.data;
            isSeoDataFetched.value = true;
        })
        .catch((error) => {
            console.log(error.data);
        })
}

const updateSeo = (): void => {
    axios
        .put('/api/v1/seo', seoData.value)
        .then((response: AxiosResponse) => {
            toast.success("SEO updated successfully");
        })
        .catch((error: AxiosError) => {
            validationErrors.value = error.response.data.errors;
            toast.error("Error while updating SEO");
        })
}

</script>
<template>
    <Layout>
        <main class="flex h-full relative">
            <AsideMenu />
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end" />
                <section class="p-8 max-w-[1200px] mx-auto">
                    <div class="text-left bg-white p-6 rounded-lg" v-if="isSeoDataFetched">
                        <h1 class="inline-flex items-center gap-2">SEO
                                </h1>
                        <form @submit.prevent="updateSeo" class="space-y-6 mt-8 ">
<!--                            Permalink   -->
                            <div class="border-b border-base-20 pb-6 flex flex-col gap-7">
                                <h2>Permalink</h2>
                                <p class="py-4">Customize the unique URL structure for your listings.</p>
                                <!-- field  -->
                                <div class="flex flex-col tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                                        <label for="trip" class="text-sm font-semibold text-base-500">
                                            Trip</label>
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>
                                    <div class="flex-1">
                                        <Input type="url" class="w-1/2 text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                               :value="`https://travelsaas.com/${seoData.trip ?? ''}`" readonly/>
                                        <Input type="text" placeholder="permalink of trip" v-model="seoData.trip"
                                            class="w-1/4 rounded-tl-[0]  flex-1 rounded-bl-[0]" />
                                        <span>
                                            <a :href="`https://travelsaas.com/${seoData.trip ?? ''}`" target="_blank">
                                                <LinkSvg />
                                            </a>
                                        </span>
                                        <ValidationError :errors="validationErrors.trip" />
                                    </div>
                                </div>
                                <!-- field  -->
                                <div class="flex flex-col tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                                        <label for="destination" class="text-sm font-semibold text-base-500">
                                            Destination</label>
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>
                                    <div class="flex-1">
                                        <Input type="url" class="w-1/2 text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                               :value="`https://travelsaas.com/${seoData.destination ?? ''}`" readonly/>
                                        <Input type="text" placeholder="permalink of destination" v-model="seoData.destination"
                                               class="w-1/4 rounded-tl-[0]  flex-1 rounded-bl-[0]" />
                                        <span>
                                            <a :href="`https://travelsaas.com/${seoData.destination ?? ''}`" target="_blank">
                                                <LinkSvg />
                                            </a>
                                        </span>
                                        <ValidationError :errors="validationErrors.destination" />
                                    </div>
                                </div>
                                <!-- field  -->
                                <div class="flex flex-col tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                                        <label for="activity" class="text-sm font-semibold text-base-500">
                                            Activity</label>
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>
                                    <div class="flex-1">
                                        <Input type="url" class="w-1/2 text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                               :value="`https://travelsaas.com/${seoData.activity ?? ''}`" readonly/>
                                        <Input type="text" placeholder="permalink of activity" v-model="seoData.activity"
                                               class="w-1/4 rounded-tl-[0]  flex-1 rounded-bl-[0]" />
                                        <span>
                                            <a :href="`https://travelsaas.com/${seoData.activity ?? ''}`" target="_blank">
                                                <LinkSvg />
                                            </a>
                                        </span>
                                        <ValidationError :errors="validationErrors.activity" />
                                    </div>
                                </div>

                            </div>

<!--                            Breadcrumb  -->
                            <div class="border-b border-base-20 pb-7">
                                <h2>Breadcrumb Settings</h2>
                                <p class="py-4">Enable clear navigation paths for users by setting up and customizing breadcrumb trails, enhancing user experience and site accessibility across your travel agency website.</p>

                                <!--    field -->
                                <div class="flex flex-col tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                                        <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                            Enable Breadcrumb</label>
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>
                                    <div class="flex-1">
                                        <SwitchToggle  v-model="seoData.is_breadcrumb_enabled"/>
                                    </div>
                                </div>
                                <!--    field -->
                                <div class="flex flex-col tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                                        <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                            Separator</label>
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>
                                    <div class="flex content-between gap-4 mt-4">
                                        <div class="max-w-[45px] border border-base-30 p-1 text-base-50">
                                            <RadioToggle
                                                class="gap-3"
                                                v-model="seoData.breadcrumb_separator"
                                                value="chevron_right"
                                            >
                                            </RadioToggle>
                                            <ChevronRightSvg />
                                        </div>
<!--                                        TODO: radio either chevronRight or SlashDivider either of them choose-->
                                        <div class="max-w-[45px] border border-base-30 p-1 text-base-50">
                                            <RadioToggle
                                                class="gap-3"
                                                v-model="seoData.breadcrumb_separator"
                                                value="slash_divider"
                                            >
                                            </RadioToggle>
                                            <SlashDividerSvg />
                                        </div>
                                    </div>
                                </div>
                                <!--    field -->
                                <div class="flex flex-col tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                                        <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                            Homepage Settings</label>
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>
                                    <div class="mt-4">
                                        <Input type="text" placeholder="Home"
                                               class="w-full rounded-tl-[0]  flex-1 rounded-bl-[0]" v-model="seoData.homepage_label"/>
                                    </div>
                                </div>

                            </div>

<!--                            Schema Settings -->

                            <h2>Schema Settings</h2>

                            <p class="py-2">Structured data markup, ensuring rich and informative snippets in search results for improved user engagement.</p>

                            <!--    field -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5">
                                    <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                        Enable Trip Schema</label>
                                    <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle  v-model="seoData.is_trip_schema_enabled"/>
                                </div>
                            </div>

                            <!--    field -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5">
                                    <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                        Enable Post Schema</label>
                                    <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle  v-model="seoData.is_post_schema_enabled"/>
                                </div>
                            </div>

                            <!--    field -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5">
                                    <label for="enable_breadcrumb" class="text-sm font-semibold text-base-500">
                                        Enable FAQ's Schema</label>
                                    <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle  v-model="seoData.is_faq_schema_enabled"/>
                                </div>
                            </div>

                                <div class="">

                                    <Button type="submit" classes="py-[11px] px-6 ">
                                        Update Seo
                                    </Button>
                                </div>
                        </form>
                    </div>

                </section>
            </div>

        </main>
    </Layout>
</template>
