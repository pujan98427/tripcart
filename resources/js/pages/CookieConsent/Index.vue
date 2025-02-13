<script setup lang="ts">
import { onMounted, ref } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";
import Input from "@/components/Input.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import {
    getCookieConsent,
    saveCookieConsent,
    updateCookieConsent,
    getCreateMeta,
} from "@/services/cookie-consent";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import ValidationError from "@/components/ValidationError.vue";

const toast = createToaster();
const loading = ref(false);

interface cookieConsentError {
    consent_message: string;
    blog_page_id: string;
    button_label: string;
}

const cookieConsent = ref({
    id: null,
    consent_message:
        "We use cookies to ensure that we give you the best experience on our website.",
    blog_page_id: null,
    button_label: "Got It",
});

const cookieConsentError = ref<cookieConsentError>({
    consent_message: "",
    blog_page_id: "",
    button_label: "",
});

const pages = ref([]);
const selectedPage = ref(null);
onMounted(async () => {
    try {
        // Get available pages
        const metaResponse = await getCreateMeta();
        pages.value = metaResponse.data.pages;

        // Get existing cookie consent if any
        const response = await getCookieConsent();
        if (response.data) {
            cookieConsent.value = response.data;
            selectedPage.value = response.data.page;
        }
    } catch (error) {
        toast.error("Failed to load cookie consent settings");
    }
});

const submitForm = async () => {
    try {
        loading.value = true;
        const data = {
            consent_message: cookieConsent.value.consent_message,
            blog_page_id: selectedPage.value?.slug || null,
            button_label: cookieConsent.value.button_label,
        };

        if (cookieConsent.value.id) {
            await updateCookieConsent(cookieConsent.value.id, data);
            toast.success("Saved!");
        } else {
            await saveCookieConsent(data);
            cookieConsent.value.id = response.data.id;
            toast.success("Saved!");
        }
        cookieConsentError.value = {};
    } catch (error) {
        cookieConsentError.value = error.response.data.errors;
        toast.error("Failed to save cookie consent settings");
    } finally {
        loading.value = false;
    }
};
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
                 <div class="max-w-[1139px] my-4 mx-auto flex items-center text-base-90 font-medium">
                        <router-link
                            :to="{ name: 'features' }"
                            class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                            >
                                <ArrowLeftSvg />
                        </router-link>
                        Back
                    </div>
                    <div
                        class="border-t border-base-30 mt-4  "
                    ></div>
                <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto">
                   
                    
                    <h2 class="text-3xl text-base-90">Cookie Consent</h2>
                    <Subdued>
                        This feature offers a customizable consent banner for
                        transparency and user trust.
                    </Subdued>
                    <div class="border-t border-base-30 my-6"></div>
                </div>
                <div class="max-w-[1139px] mx-auto px-8">
                    <form class="space-y-6" @submit.prevent="submitForm">
                        <div
                            class="flex flex-col  tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="consent_message"
                                >
                                    Cookie Consent Message
                                </label>
                            </div>
                            <div class="w-full">
                                <textarea
                                    v-model="cookieConsent.consent_message"
                                    placeholder="Enter Cookie Consent Message"
                                    class="w-full border rounded-md p-2"
                                    rows="4"
                                ></textarea>
                                <ValidationError
                                    v-if="cookieConsentError.consent_message"
                                    :errors="cookieConsentError.consent_message"
                                />
                            </div>
                        </div>
                        <div
                            class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Privacy Policy Page
                                </label>
                            </div>
                            <div class="w-full">
                                <v-select
                                    v-model="selectedPage"
                                    :options="pages"
                                    label="title"
                                    class="w-full text-sm"
                                    placeholder="Select Page"
                                >
                                    <template #no-options="{}">
                                        This is the no options slot.
                                    </template>
                                </v-select>
                                <ValidationError
                                    v-if="cookieConsentError.blog_page_id"
                                    :errors="cookieConsentError.blog_page_id"
                                />
                            </div>
                        </div>
                        <div
                            class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="consent_message"
                                >
                                    Button Label
                                </label>
                            </div>
                            <div class="w-full">
                                <Input
                                    v-model="cookieConsent.button_label"
                                    type="text"
                                    placeholder="Enter button label"
                                />
                                <ValidationError
                                    v-if="cookieConsentError.button_label"
                                    :errors="cookieConsentError.button_label"
                                />
                            </div>
                        </div>
                        <div class="border-t border-base-20"></div>
                        <Button
                            type="submit"
                            :loading="loading"
                            classes="py-[11px] px-6 "
                        >
                           Save
                        </Button>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
