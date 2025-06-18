<script setup lang="ts">
import { onBeforeMount, ref } from "vue";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import Subdued from "@/components/Subdued.vue";
import Editor from "@/components/Editor.vue";
import {
    getTourHighlight,
    saveMiscellaneous,
    getFormData,
} from "@/services/trip";
import List from "@editorjs/list";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { OutputData } from "@editorjs/editorjs";
import "vue-select/dist/vue-select.css";
import Input from "@/components/Input.vue";
import ArticleLoader from "@/components/ArticleLoader.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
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
const roundOffDiscount = ref(1);
const itineraryToggle = ref(0);
const displayWhatsAppInfo = ref(false);
const includeRef = ref();
const excludeRef = ref();
const faqRef = ref();
const travelerLoginRef = ref();
const formSettingsRef = ref();
const whatsAppInfo = ref({
    name: "",
    photoId: "",
    tagline: "Need help? Talk to an expert.",
    initial_message: "Hello, how can I help you?",
    number: "",
    sticky: false,
    photo: null
});

const validationErrors = ref({
    "whatsAppInfo.name": [],
    "whatsAppInfo.initial_message": [],
    "whatsAppInfo.number": [],
    "whatsAppInfo.tagline": [],
    "whatsAppInfo.sticky": [],
    "buttonLink": [],
});

const selectedImage = ref(null);
const agentImage = ref<InstanceType<typeof SelectFile> | null>(null);

function selectAgentPhoto(image) {
    selectedImage.value = image;
    whatsAppInfo.value.photoId = image.id;
}

const removeSelectedImage = () => {
    selectedImage.value = null;
    whatsAppInfo.value.photoId = "";
};

async function getTripHighlight() {
    try {
        const response = await getTourHighlight();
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
        const response = await getFormData();
        if (response) {
            customForms.value = response.data.data?.customForms;
            roundOffDiscount.value = Number(response.data.data?.roundOffDiscount);
            itineraryToggle.value = Number(response.data.data?.itineraryToggle);
            const inquiryData = response.data.data?.inquiryForm.form;
            if (response.data.data?.whatsAppInfo){
                whatsAppInfo.value = response.data.data?.whatsAppInfo;
                selectedImage.value = response.data.data?.whatsAppInfo.photo;
                displayWhatsAppInfo.value = whatsAppInfo.value ? true : false;
            }

            if (inquiryData) {
                formSettingsRef.value?.setInitialValues({
                    selectedInquiryButton: inquiryData.selectedInquiryButton || "inquiry-form",
                    inquiryForm: {
                        title: inquiryData.title,
                        slug: inquiryData.slug
                    },
                    buttonLabel: inquiryData.button_label,
                    inquiryFormLabelMobile: inquiryData.button_label_mobile,
                    inquiryButtonLinkNewTab: inquiryData.inquiryButtonLinkNewTab ?? false,
                    buttonLink: inquiryData.buttonLink ?? "",
                    bookingButtonLabel: response.data.data?.bookingButtonLabel,
                    soldOutForm: response.data.data?.soldOutForm?.form || {},
                    soldOutButtonLabel: response.data.data?.soldOutForm?.form?.button_label || "Sold Out"
                });
            } else {
                formSettingsRef.value?.setInitialValues({
                    inquiryForm: customForms.value.find(form => (form.slug === "inquiry-form" || form.slug === "inquiry-form-2")) || {},
                    bookingButtonLabel: response.data.data?.bookingButtonLabel,
                    soldOutForm: customForms.value.find(form => (form.slug === "inquiry-form" || form.slug === "inquiry-form-2")) || {},
                    soldOutButtonLabel: "Sold Out"
                });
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
        let response;

        // Save data based on current tab
        switch (currentTab.value.key) {
            case 'tour-highlights':
                response = await saveMiscellaneous({
                    description: description.value,
                    displayWhatsAppInfo: displayWhatsAppInfo.value,
                    whatsAppInfo: {
                        name: whatsAppInfo.value.name || "",
                        number: whatsAppInfo.value.number || "",
                        tagline: whatsAppInfo.value.tagline || "",
                        initial_message: whatsAppInfo.value.initial_message || "",
                        sticky: whatsAppInfo.value.sticky || false,
                        photoId: whatsAppInfo.value.photoId || ""
                    }
                });
                break;

            case 'form-settings':
                const formData = formSettingsRef.value?.getFormData();
                if (!formData) {
                    throw new Error("Form data is missing");
                }
                response = await saveMiscellaneous({
                    inquiryForm: formData.inquiryForm,
                    button_label: formData.buttonLabel,
                    button_label_mobile: formData.inquiryFormLabelMobile,
                    soldOutForm: formData.soldOutForm,
                    sold_out_button_label: formData.soldOutButtonLabel,
                    bookingButtonLabel: formData.bookingButtonLabel,
                    selectedInquiryButton: formData.selectedInquiryButton,
                    inquiryButtonLinkNewTab: formData.inquiryButtonLinkNewTab,
                    buttonLink: formData.buttonLink,
                    displayWhatsAppInfo: displayWhatsAppInfo.value,
                    whatsAppInfo: {
                        name: whatsAppInfo.value.name || "",
                        number: whatsAppInfo.value.number || "",
                        tagline: whatsAppInfo.value.tagline || "",
                        initial_message: whatsAppInfo.value.initial_message || "",
                        sticky: whatsAppInfo.value.sticky || false,
                        photoId: whatsAppInfo.value.photoId || ""
                    }
                });
                await formSettingsRef.value?.saveFormSettings();
                break;

            case 'display-preferences':
                response = await saveMiscellaneous({
                    roundOffDiscount: Number(roundOffDiscount.value),
                    itineraryToggle: Number(itineraryToggle.value),
                    displayWhatsAppInfo: displayWhatsAppInfo.value,
                    whatsAppInfo: {
                        name: whatsAppInfo.value.name || "",
                        number: whatsAppInfo.value.number || "",
                        tagline: whatsAppInfo.value.tagline || "",
                        initial_message: whatsAppInfo.value.initial_message || "",
                        sticky: whatsAppInfo.value.sticky || false,
                        photoId: whatsAppInfo.value.photoId || ""
                    }
                });
                break;

            case 'whatsapp':
                response = await saveMiscellaneous({
                    displayWhatsAppInfo: displayWhatsAppInfo.value,
                    whatsAppInfo: whatsAppInfo.value
                });
                break;

            case 'traveler-login':
                await travelerLoginRef.value?.saveTravelerLogin();
                break;

            case 'global-include-exclude':
                await includeRef.value?.saveIncludeExcludeItems();
                await excludeRef.value?.saveIncludeExcludeItems();
                break;

            case 'global-faq':
                await faqRef.value?.saveFaqs();
                break;
        }

        if (response) {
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
        if (e.response?.data?.errors) {
            validationErrors.value = e.response.data.errors;
            
            // Display all validation errors
            const errorMessages = Object.values(e.response.data.errors).flat();
            errorMessages.forEach(message => {
                toast.error(message);
            });
        } else {
            console.error("Save error:", e);
            toast.error("An error occurred while saving the form");
        }
    } finally {
        submitting.value = false;
    }
}
async function updateValue(value) {
    description.value = value;
}

onBeforeMount(async () => {
    await getTripHighlight();
    await fetchInquiryForm();
    await travelerLoginRef.value?.fetchTravelerLogin();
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
                            v-if="currentTab.key == 'form-settings'"
                        />
                        <!-- display preferences -->
                        <DisplayPreferences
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
                        <TravelerLogin ref="travelerLoginRef" v-if="currentTab.key == 'traveler-login'" />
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
