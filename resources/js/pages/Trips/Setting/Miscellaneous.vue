<script setup lang="ts">
import { onMounted, ref, watch, nextTick } from "vue";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import {
    getFormSettingsData,
    saveFormSettings,
    saveWhatsAppSettings,
    getWhatsAppSettings,
    saveDisplayPreferences,
    getTourHighlights,
    saveTourHighlights,
    getTravelerLoginSettings,
} from "@/services/trip";
import List from "@editorjs/list";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { OutputData } from "@editorjs/editorjs";
import "vue-select/dist/vue-select.css";
import ArticleLoader from "@/components/ArticleLoader.vue";
import GlobalIncludeExclude from "./GlobalIncludeExclude.vue";
import GlobalFaq from "./GlobalFaq.vue";
import TravelerLogin from "./TravelerLogin.vue";
import FormSettings from "./FormSettings.vue";
import DisplayPreferences from "./DisplayPreferences.vue";
import WhatsApp from "./WhatsApp.vue";

const toast = createToaster();
const submitting = ref(false);
const loader = ref(true);
const description = ref<OutputData>(null);
const loadEditor = ref(false);
const customForms = ref([]);
const formSettings = ref({});
const roundOffDiscount = ref(undefined);
const itineraryToggle = ref(undefined);
const displayWhatsAppInfo = ref(false);
const includeRef = ref();
const excludeRef = ref();
const faqRef = ref();
const travelerLoginRef = ref();
const formSettingsRef = ref();
const displayPreferencesRef = ref();
const whatsAppInfo = ref({
    name: "",
    photoId: "",
    tagline: "Need help? Talk to an expert.",
    initial_message: "Hello, how can I help you?",
    number: "",
    sticky: false,
    photo: null
});

const travelerLoginData = ref({
    detail_title: "Traveler Login",
    detail_description: "Please log in if you've already made a booking. Your login details were emailed to you after your booking was confirmed.",
});

const validationErrors = ref({
    "whatsAppInfo.name": [],
    "whatsAppInfo.initial_message": [],
    "whatsAppInfo.number": [],
    "whatsAppInfo.tagline": [],
    "whatsAppInfo.sticky": [],
    "buttonLink": [],
});

async function getTripHighlight() {
    try {
        const response = await getTourHighlights();
        if (response) {
            loader.value = false;
            description.value = response.data.data?.description;
            loadEditor.value = true;
        }
    } catch (e) {
        toast.error("Error submitting form");
    }
}

async function fetchInquiryForm() {
    try {
        const response = await getFormSettingsData();
        if (response) {
            customForms.value = response.data.data?.customForms;
            
            // Set form settings data
            const formData = {
                selectedInquiryButton: response.data.data?.inquiryForm?.form?.selectedInquiryButton || "inquiry-form",
                inquiryForm: response.data.data?.inquiryForm?.form || response.data.data?.inquiryForm || {},
                buttonLabel: response.data.data?.inquiryForm?.form?.button_label || "Ask a Question",
                inquiryFormLabelMobile: response.data.data?.inquiryForm?.form?.button_label_mobile || "Need help with booking?",
                inquiryButtonLinkNewTab: response.data.data?.inquiryForm?.form?.inquiryButtonLinkNewTab ?? false,
                buttonLink: response.data.data?.inquiryForm?.form?.buttonLink ?? "",
                bookingButtonLabel: response.data.data?.bookingButtonLabel || "Choose Your Date",
                soldOutForm: response.data.data?.soldOutForm?.form || response.data.data?.soldOutForm || {},
                soldOutButtonLabel: response.data.data?.soldOutForm?.form?.button_label || "Sold Out"
            };
            
            // Set the form settings data
            formSettings.value = formData;
            
            // Set initial values in the FormSettings component
            if (formSettingsRef.value) {
                formSettingsRef.value.setInitialValues(formData);
            }
            
            loadEditor.value = true;
        }
    } catch (e) {
        toast.error("Error fetching form data");
    }
}

async function submitForm() {
    try {
        submitting.value = true;
        let apiResponse;

        // Save data based on current tab
        switch (currentTab.value.key) {
        case "tour-highlights":
            apiResponse = await saveTourHighlights({
                description: description.value,
            });
            break;

        case "form-settings": {
            const formData = formSettingsRef.value?.getFormData();
            if (!formData) {
                throw new Error("Form data is missing");
            }
            apiResponse = await saveFormSettings({
                inquiryForm: formData.inquiryForm,
                button_label: formData.buttonLabel,
                button_label_mobile: formData.inquiryFormLabelMobile,
                soldOutForm: formData.soldOutForm,
                sold_out_button_label: formData.soldOutButtonLabel,
                bookingButtonLabel: formData.bookingButtonLabel,
                selectedInquiryButton: formData.selectedInquiryButton,
                inquiryButtonLinkNewTab: formData.inquiryButtonLinkNewTab,
                buttonLink: formData.buttonLink,
            });
            break;
        }

        case "display-preferences":
            apiResponse = await saveDisplayPreferences({
                roundOffDiscount: Number(roundOffDiscount.value),
                itineraryToggle: Number(itineraryToggle.value),
            });
            break;

        case "whatsapp":
            apiResponse = await saveWhatsAppSettings({
                displayWhatsAppInfo: displayWhatsAppInfo.value,
                whatsAppInfo: whatsAppInfo.value
            });
            break;

        case "traveler-login":
            await travelerLoginRef.value?.saveTravelerLogin();
            break;

        case "global-include-exclude":
            await includeRef.value?.saveIncludeExcludeItems();
            await excludeRef.value?.saveIncludeExcludeItems();
            break;

        case "global-faq":
            await faqRef.value?.saveFaqs();
            break;
        }

        if (apiResponse) {
            toast.success("Saved!");
            validationErrors.value = {
                "whatsAppInfo.name": [],
                "whatsAppInfo.initial_message": [],
                "whatsAppInfo.number": [],
                "whatsAppInfo.tagline": [],
                "whatsAppInfo.sticky": [],
                "buttonLink": [],
            };
        }
    } catch (e) {
        submitting.value = false;
        console.error("Save error:", e);
        
        
        if (e.response?.data?.errors) {
            // Validation errors from Laravel
            validationErrors.value = e.response.data.errors;
            
            // Display all validation errors
            const errorMessages = Object.values(e.response.data.errors).flat();
            errorMessages.forEach(message => {
                toast.error(message);
            });
        } else if (e.response?.data?.message) {
            // General API error message
            toast.error(e.response.data.message);
        } else if (e.response?.statusText) {
            // HTTP status error
            toast.error(`HTTP Error: ${e.response.status} - ${e.response.statusText}`);
        } else if (e.message) {
            // JavaScript error message
            toast.error(e.message);
        } else {
            // Fallback error message
            toast.error("An error occurred while saving the form");
        }
    } finally {
        submitting.value = false;
    }
}

async function updateValue(value) {
    description.value = value;
}

onMounted(async () => {
    await getTripHighlight();
    await fetchInquiryForm();
});

const loadedTabs = ref({
    "tour-highlights": true, // Already loaded in onMounted
    "form-settings": true,   // Already loaded in onMounted
    "display-preferences": false,
    "whatsapp": false,
    "traveler-login": false
});

const currentTab = ref({
    label: "Tour Highlights",
    key: "tour-highlights",
});

const navigation = ref([
    { label: "Tour Highlights", key: "tour-highlights" },
    {label:"Form Settings", key:"form-settings"},
    { label: "Display Preferences", key: "display-preferences" },
    { label: "WhatsApp", key: "whatsapp" },
    { label: "Traveler Login", key: "traveler-login" },
    { label: "Global Include/Exclude", key: "global-include-exclude" },
    { label: "Global FAQ", key: "global-faq" },
]);

async function fetchWhatsAppData() {
    try {
        const response = await getWhatsAppSettings();
        if (response && response.data.data) {
            const data = response.data.data;
            displayWhatsAppInfo.value = data.displayWhatsAppInfo || false;
            if (data.whatsAppInfo) {
                whatsAppInfo.value = {
                    name: data.whatsAppInfo.name || "",
                    photoId: data.whatsAppInfo.photoId || "",
                    tagline: data.whatsAppInfo.tagline || "Need help? Talk to an expert.",
                    initial_message: data.whatsAppInfo.initial_message || "Hello, how can I help you?",
                    number: data.whatsAppInfo.number || "",
                    sticky: data.whatsAppInfo.sticky || false,
                    photo: data.whatsAppInfo.photo || null
                };
            }
        }
    } catch (e) {
        console.error("Error fetching WhatsApp data:", e);
        toast.error("Error fetching WhatsApp data");
    }
}

async function fetchTravelerLoginData() {
    try {
        const response = await getTravelerLoginSettings();
        if (response) {
            travelerLoginData.value.detail_title = response.data.data.title ?? travelerLoginData.value.detail_title;
            travelerLoginData.value.detail_description = response.data.data.description ?? travelerLoginData.value.detail_description;
        }
    } catch (e) {
        console.error("Error fetching traveler login data:", e);
    }
}

watch(currentTab, async (newTab) => {
    // Only fetch display preferences when switching to that tab and it wasn't loaded before
    if (newTab.key === "display-preferences" && !loadedTabs.value["display-preferences"]) {
        await nextTick();
        await displayPreferencesRef.value?.fetchDisplayPreferences();
        loadedTabs.value["display-preferences"] = true;
    }
    
    // Fetch WhatsApp data when switching to WhatsApp tab and it wasn't loaded before
    if (newTab.key === "whatsapp" && !loadedTabs.value["whatsapp"]) {
        await nextTick();
        await fetchWhatsAppData();
        loadedTabs.value["whatsapp"] = true;
    }

    // Fetch traveler login data when switching to traveler-login tab and it wasn't loaded before
    if (newTab.key === "traveler-login" && !loadedTabs.value["traveler-login"]) {
        await fetchTravelerLoginData();
        loadedTabs.value["traveler-login"] = true;
    }
}, { immediate: false });
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full overflow-hidden">
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                    <h2 class="text-3xl text-base-90 mb-6">Miscellaneous Settings</h2>
                    <div class="border-b border-base-20">
                        <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                            <button
                                v-for="(item, index) in navigation"
                                :key="`tab-${index}`"
                                @click.prevent="currentTab = item"
                                :class="[
                                    currentTab.key == item.key
                                        ? 'border-primary-100 text-primary-100'
                                        : ' border-transparent hover:border-primary-100 hover:text-primary-100 text-base-50',
                                    'inline-flex items-center border-b  px-1 py-3 text-sm font-semibold',
                                ]"
                            >
                                {{ item.label }}
                            </button>
                        </nav>
                    </div>
                    <form class="space-y-6 mt-6" @submit.prevent="submitForm">
                        <!-- tour highlights -->
                        <div class="flex flex-col tablet-md:flex-row gap-4" v-if="currentTab.key == 'tour-highlights'">
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Tour Highlights
                                </label>
                            </div>
                            <ArticleLoader v-if="loader" :editor="true" />
                            <div
                                v-if="loadEditor"
                                class="mic-editor rounded-lg border flex-1 border-base-30 misc-editor"
                            >
                                <Editor
                                    :tools="{
                                        unorderedList: {
                                            class: List,
                                            inlineToolbar: true,
                                        },
                                        paragraph: false,
                                    }"
                                    :note="description"
                                    default-block="unorderedList"
                                    class=""
                                    :autofocus="true"
                                    :paste-without-formatting="true"
                                    @save-note="updateValue"
                                />
                            </div>
                        </div>
                        <!-- form settings -->
                        <FormSettings
                            ref="formSettingsRef"
                            :custom-forms="customForms"
                            :load-editor="loadEditor"
                            v-model="formSettings"
                            :validation-errors="validationErrors"
                            v-if="currentTab.key == 'form-settings'"
                        />
                        <!-- display preferences -->
                        <DisplayPreferences
                            ref="displayPreferencesRef"
                            v-model:roundOffDiscount="roundOffDiscount"
                            v-model:itineraryToggle="itineraryToggle"
                            v-if="currentTab.key == 'display-preferences'"
                        />
                        <!-- whatsapp -->
                        <WhatsApp
                            v-model="displayWhatsAppInfo"
                            v-model:whatsAppInfo="whatsAppInfo"
                            :validation-errors="validationErrors"
                            v-if="currentTab.key == 'whatsapp'"
                        />
                        <!-- traveler login -->
                        <TravelerLogin 
                            ref="travelerLoginRef" 
                            v-if="currentTab.key == 'traveler-login'" 
                            v-model:traveler-login-data="travelerLoginData" 
                        />
                        <!-- global include/exclude -->
                        <GlobalIncludeExclude ref="includeRef" title="Global Cost Include" type="include" buttonText="Add Cost Inclusion" v-if="currentTab.key == 'global-include-exclude'" />
                        <GlobalIncludeExclude ref="excludeRef" title="Global Cost Exclude" type="exclude" buttonText="Add Cost Exclusion" v-if="currentTab.key == 'global-include-exclude'" />
                        <!-- global faq -->
                        <GlobalFaq ref="faqRef" title="Global FAQ" type="faq" v-if="currentTab.key == 'global-faq'"  />
                        <!-- save button -->
                        <div class="border-t border-base-30"></div>
                        <Button type="submit" classes="py-[11px] px-6 ">
                            <spinner-svg1
                                v-if="submitting"
                                class="inline-block mr-2 mb-1"
                            />Save
                        </Button>
                    </form>
                </div>

            </section>
        </main>
    </Layout>
</template>
<style>
.misc-editor .ce-toolbar__plus {
    display: none;
}
.mic-editor .codex-editor__redactor {
    padding-bottom: 50px !important;
}
</style>
