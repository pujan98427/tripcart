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
import VSelect from "vue-select";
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
import { getSeoData } from "@/services/seo";
import axios, { AxiosError } from "axios";

const toast = createToaster();
const submitting = ref(false);
const loader = ref(true);
const description = ref<OutputData>(null);
const loadEditor = ref(false);
const customForms = ref([]);
const inquiryForm = ref({});
const soldOutForm = ref({});
const roundOffDiscount = ref(1);
const itineraryToggle = ref(0);
const soldOutButtonLabel = ref("Sold Out");
const buttonLabel = ref("Ask a Question");
const bookingButtonLabel = ref("Choose Your Date");
const inquiryFormLabelMobile = ref("Need help with booking?");
const inquiryButtonLinkNewTab = ref(false);
const buttonLink = ref("");
const displayWhatsAppInfo = ref(false);
const includeRef = ref();
const excludeRef = ref();
const faqRef = ref();
const whatsAppInfo = ref({
    name: "",
    photoId: "",
    tagline: "Need help? Talk to an expert.",
    initial_message: "Hello, how can I help you?",
    number: "",
    sticky: false,
});

const travelerLogin = ref({
    detail_title: "Traveler Login",
    detail_description: "Please log in if you've already made a booking. Your login details were emailed to you after your booking was confirmed.",
});

const travelerLoginErrors = ref({
    title: [],
    description: [],
});

const validationErrors = ref({
    "whatsAppInfo.name": [],
    "whatsAppInfo.initial_message": [],
    "whatsAppInfo.number": [],
    "whatsAppInfo.tagline": [],
    "whatsAppInfo.sticky": [],
});

const selectedImage = ref(null);
function selectAgentPhoto(image) {
    selectedImage.value = image;
    whatsAppInfo.value.photoId = image.id;
}
const selectedInquiryButton = ref({
    label:"Inquiry Form",
    slug:"inquiry-form"
});
const inquiryButton = ref([{
    label:"Inquiry Form",
    slug:"inquiry-form"
},
{
    label:"Link",
    slug:"link"
}]);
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
            console.log(response.data.data);
            customForms.value = response.data.data?.customForms;
            roundOffDiscount.value = response.data.data?.roundOffDiscount;
            itineraryToggle.value = response.data.data?.itineraryToggle;
            bookingButtonLabel.value = response.data.data?.bookingButtonLabel;
            const inquiryData = response.data.data?.inquiryForm.form;
            if (response.data.data?.whatsAppInfo){
                whatsAppInfo.value = response.data.data?.whatsAppInfo;
                selectedImage.value = response.data.data?.whatsAppInfo.photo;
                displayWhatsAppInfo.value = whatsAppInfo.value ? true : false;
            }

            if (inquiryData) {
                inquiryForm.value = {
                    title: inquiryData.title,
                    slug: inquiryData.slug
                };
                buttonLabel.value = inquiryData.button_label;
                inquiryFormLabelMobile.value = inquiryData.button_label_mobile;
                selectedInquiryButton.value = inquiryData.selectedInquiryButton.slug;
                inquiryButtonLinkNewTab.value = inquiryData.inquiryButtonLinkNewTab ?? false;
                buttonLink.value =inquiryData.buttonLink ?? "";
            } else {
                inquiryForm.value = customForms.value.find(form => (form.slug === "inquiry-form" || form.slug === "inquiry-form-2")) || {};
            }

            const soldOutData = response.data.data?.soldOutForm?.form;
            if (soldOutData) {
                soldOutForm.value = {
                    title: soldOutData.title,
                    slug: soldOutData.slug
                };
                soldOutButtonLabel.value = soldOutData.button_label;
            } else {
                soldOutForm.value = customForms.value.find(form => (form.slug === "inquiry-form" || form.slug === "inquiry-form-2")) || {};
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
        const response = await saveMiscellaneous({
            description: description.value,
            inquiryForm: inquiryForm.value,
            button_label: buttonLabel.value,
            button_label_mobile: inquiryFormLabelMobile.value,
            soldOutForm: soldOutForm.value,
            sold_out_button_label: soldOutButtonLabel.value,
            roundOffDiscount: roundOffDiscount.value,
            itineraryToggle: itineraryToggle.value,
            displayWhatsAppInfo: displayWhatsAppInfo.value,
            whatsAppInfo: whatsAppInfo.value,
            bookingButtonLabel: bookingButtonLabel.value,
            selectedInquiryButton: selectedInquiryButton.value,
            inquiryButtonLinkNewTab: inquiryButtonLinkNewTab.value,
            buttonLink: buttonLink.value,
        });
        console.log( {description: description.value,
            inquiryForm: inquiryForm.value,
            button_label: buttonLabel.value,
            button_label_mobile: inquiryFormLabelMobile.value,
            soldOutForm: soldOutForm.value,
            sold_out_button_label: soldOutButtonLabel.value,
            roundOffDiscount: roundOffDiscount.value,
            itineraryToggle: itineraryToggle.value,
            displayWhatsAppInfo: displayWhatsAppInfo.value,
            whatsAppInfo: whatsAppInfo.value,
            bookingButtonLabel: bookingButtonLabel.value,
            selectedInquiryButton: selectedInquiryButton.value,
            inquiryButtonLinkNewTab: inquiryButtonLinkNewTab.value,
            buttonLink: buttonLink.value,});
          // Save include/exclude items
        await Promise.all([
            includeRef.value?.saveIncludeExcludeItems(),
            excludeRef.value?.saveIncludeExcludeItems(),
            faqRef.value?.saveFaqs(),
            saveTravelerLogin()
        ]);
        if (response) {
            toast.success("Saved!");
            validationErrors.value = {};
            travelerLoginErrors.value = {
                title: [],
                description: [],
            };
        }
    } catch (e) {
        submitting.value = false;
        validationErrors.value = e.response.data.errors;
        toast.error("Error submitting form");
    } finally {
        submitting.value = false;
    }
}
async function updateValue(value) {
    description.value = value;
}

async function fetchTravelerLogin() {
    try {
        const response = await getSeoData("account");
        if (response) {
            travelerLogin.value.detail_title = response.data.data.detail_title ?? travelerLogin.value.detail_title;
            travelerLogin.value.detail_description = response.data.data.detail_description ?? travelerLogin.value.detail_description;
        }
    } catch (e) {
        toast.error("Error fetching traveler login data");
    }
};

async function saveTravelerLogin() {
    const data = {
        title: travelerLogin.value.detail_title,
        description: travelerLogin.value.detail_description,
        seo_page_type_identifier: "account",
    };
    try {
        const response = await axios.put("/seo/detail", data);
        return response;
    } catch (error: AxiosError) {
        console.log(error);
        travelerLoginErrors.value = error.response.data.errors;
        throw error; // Re-throw the error so Promise.all can catch it
    }
}

onBeforeMount(async () => {
    await getTripHighlight();
    await fetchInquiryForm();
    await fetchTravelerLogin();
});

</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full overflow-hidden">
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <h2 class="text-3xl text-base-90">Miscellaneous Settings</h2>
                    <div
                        class="border-t border-base-30 mx-[calc(50%_-_50vw)] w-screen my-6"
                    ></div>
                    <form class="space-y-6" @submit.prevent="submitForm">
                        <div class="flex flex-col tablet-md:flex-row gap-4">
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
                        <div class="border-t border-base-30"></div>
                        <div
                            class="flex flex-col items-center tablet-md:flex-row gap-4"
                        >
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                >
                                    Booking Button Label
                                </label>
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="bookingButtonLabel"
                                    type="text"
                                    placeholder="Enter Booking Button Label"
                                />
                            </div>
                        </div>
                        <div class="border-t border-base-30"></div>
                        <div class="">
                            <label
                                class="text-base font-semibold text-base-100 block"
                            >
                                Tour Inquiry Lead Form
                            </label>
                            <subdued>
                                Select the lead form you want to display on tour page. Customer can ask your questions about tours using this form.
                            </subdued>

                        </div>

                        <div class="border-t border-base-30"></div>
                        <div
                                class="flex flex-col items-center tablet-md:flex-row gap-4"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        class="text-sm font-semibold text-base-100 block"
                                        for="email_address"
                                    >
                                    Inquiry Button
                                    </label>
                                </div>
                                <div class=" flex-1">
                                    <v-select
                                        v-model="selectedInquiryButton"
                                        :options="inquiryButton"
                                        label="label"
                                        class="w-full text-sm"
                                        placeholder="Select Inquiry Button"
                                    >
                                        <template #no-options="{}">
                                            This is the no options slot.
                                        </template>
                                    </v-select>
                                </div>
                        </div>
                        <div class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg">
                            <div v-if="selectedInquiryButton.slug === 'inquiry-form'" class="space-y-6" >
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                           Choose Inquiry Form
                                        </label>
                                    </div>
                                    <div v-if="loadEditor" class="flex-1">
                                        <v-select
                                            v-model="inquiryForm"
                                            :options="customForms"
                                            label="title"
                                            class="w-full text-sm"
                                            placeholder="Select Filter"
                                        >
                                            <template #no-options="{}">
                                                This is the no options slot.
                                            </template>
                                        </v-select>
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                            Button Label
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="buttonLabel"
                                            type="text"
                                            placeholder="Enter Button Label"
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                        Inquiry Form Label (Mobile)
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="inquiryFormLabelMobile"
                                            type="text"
                                            placeholder="Enter Inquiry Form Label (Mobile)"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div v-if="selectedInquiryButton.slug === 'link'" class="space-y-6" >
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                            Button Link
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="buttonLink"
                                            type="text"
                                            placeholder="Enter Button Link"
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                        Open in new tab
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <switch-toggle
                                            v-model="inquiryButtonLinkNewTab"
                                        />
                                    </div>
                                </div>
                            </div>

                        </div>
                        <!-- sold out form-->
                        <div class="border-t border-base-30"></div>
                        <div class="">
                            <label
                                class="text-base font-semibold text-base-100 block"
                            >
                                Sold Out Lead Form
                            </label>
                            <subdued>
                                Select the lead form you want to display instead of "Book Now" button when a tour sold. The lead form will replace "Book Now" button.
                            </subdued>

                        </div>
                        <div
                            class="flex flex-col items-center tablet-md:flex-row gap-4"
                        >
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Sold Out  Form
                                </label>
                            </div>
                            <div v-if="loadEditor" class="flex-1">
                                <v-select
                                    v-model="soldOutForm"
                                    :options="customForms"
                                    label="title"
                                    class="w-full text-sm"
                                    placeholder="Select Filter"
                                >
                                    <template #no-options="{}">
                                        This is the no options slot.
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div
                            class="flex flex-col items-center tablet-md:flex-row gap-4"
                        >
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Sold Out Label
                                </label>
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="soldOutButtonLabel"
                                    type="text"
                                    placeholder="Enter Button Label"
                                />
                            </div>
                        </div>
                        <!--end sold out form-->

                        <div class="border-t border-base-30 pb-2"></div>
                        <div class="flex md:items-center flex-col tablet-md:flex-row gap-4">
                            <div
                                class="basis-[248px] inline-flex items-center gap-1.5"
                            >
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    for="email_address"
                                >Discount % Format</label
                                >
                            </div>
                            <div class="basis-1/2 ">
                                <fieldset class=" p-1 rounded flex items-center bg-base-20 space-x-1">
                                <span class="block flex-1">
                                    <input
                                        id="roundoff_discount_true"
                                        v-model="roundOffDiscount"
                                        name="roundoff_discount"
                                        class="hidden peer"
                                        type="radio"
                                        :value="1"
                                    />
                                    <label
                                        for="roundoff_discount_true"
                                        class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                    >
                                        Roundoff
                                    </label>
                                </span>
                                    <span class="block flex-1">
                                    <input
                                        id="roundoff_discount_false"
                                        v-model="roundOffDiscount"
                                        name="roundoff_discount"
                                        class="hidden peer"
                                        type="radio"
                                        :value="0"
                                    />
                                    <label
                                        for="roundoff_discount_false"
                                        class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                    >
                                        Without RoundOff
                                    </label>
                                </span>
                                </fieldset>

                            </div>
                        </div>
                        <div class="border-t border-base-30 pb-2"></div>
                        <div class="flex md:items-center flex-col tablet-md:flex-row gap-4">
                            <div
                                class="basis-[248px] inline-flex items-center gap-1.5"
                            >
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    for="email_address"
                                >Itinerary Display</label
                                >
                            </div>
                            <div class="basis-1/2 ">
                                <fieldset class=" p-1 rounded flex items-center bg-base-20 space-x-1">
                                <span class="block flex-1">
                                    <input
                                        id="itinerary_collapsed"
                                        v-model="itineraryToggle"
                                        name="itinerary-toggle"
                                        class="hidden peer"
                                        type="radio"
                                        :value="0"
                                    />
                                    <label
                                        for="itinerary_collapsed"
                                        class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                    >
                                    Collapsed
                                    </label>
                                </span>
                                    <span class="block flex-1">
                                    <input
                                        id="itinerary_expanded"
                                        v-model="itineraryToggle"
                                        name="itinerary-toggle"
                                        class="hidden peer"
                                        type="radio"
                                        :value="1"
                                    />
                                    <label
                                        for="itinerary_expanded"
                                        class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                    >
                                    Expanded
                                    </label>
                                </span>
                                </fieldset>
                            </div>
                        </div>

                        <!-- whatsapp-->
                        <div class="border-t border-base-30"></div>
                        <div
                            class="flex flex-col items-center tablet-md:flex-row gap-4"
                        >
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Display WhatsApp Info
                                </label>
                            </div>
                            <div class="flex-1">
                                <switch-toggle
                                    v-model="displayWhatsAppInfo"/>
                            </div>
                        </div>

                        <template v-if="displayWhatsAppInfo">
                            <div
                                class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg"
                            >
                                <div>
                                    <span
                                        class="text-base font-semibold text-base-100 block"
                                    >
                                        WhatsApp Quick Help
                                    </span>
                                    <subdued>
                                        These information display below the pricing section display on the right on the tour page.
                                    </subdued>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                             Name
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="whatsAppInfo.name"
                                            type="text"
                                            placeholder="Sophia Reynolds"
                                        />
                                        <ValidationError :errors="validationErrors['whatsAppInfo.name']" />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                            Tagline
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="whatsAppInfo.tagline"
                                            type="text"
                                            placeholder="Need help? Talk to an expert."
                                        />
                                        <span
                                            class="mt-2 inline-block text-xs text-base-70"
                                        >
                                        A short and catchy sentence that introduces or highlights the contact person’s role or availability, designed to grab attention.
                                        </span>
                                        <ValidationError :errors="validationErrors['whatsAppInfo.tagline']" />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                            Greeting Message
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="whatsAppInfo.initial_message"
                                            type="text"
                                            placeholder="Hello, how can I help you?"
                                        />
                                        <span
                                            class="mt-2 inline-block text-xs text-base-70"
                                        >
                                        Here you can add the default greetings message for Whatsapp.
                                        </span>
                                        <ValidationError :errors="validationErrors['whatsAppInfo.initial_message']" />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                            WhatsApp Number
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="whatsAppInfo.number"
                                            type="text"
                                            placeholder="+1-2345678901"
                                        />
                                        <span
                                            class="mt-2 inline-block text-xs text-base-70"
                                        >
                                        Please add the phone number with country code like +1-2345679081
                                        </span>
                                        <ValidationError :errors="validationErrors['whatsAppInfo.number']" />
                                    </div>
                                </div>
                                
                                <div
                                class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="flex items-center gap-1 text-sm font-semibold text-base-100"
                                        >
                                            Make Sticky
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                This feature makes the WhatsApp section sticky along with the pricing widget on your tour page.
                                                </ToolTip>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <switch-toggle
                                            v-model="whatsAppInfo.sticky"/>
                                        <ValidationError :errors="validationErrors['whatsAppInfo.sticky']" />
                                    </div>
                                </div>
                                <div
                                    class="flex flex-col items-center tablet-md:flex-row gap-4"
                                >
                                    <div class="basis-[224px]">
                                        <label
                                            class="text-sm font-semibold text-base-100 block"
                                            for="email_address"
                                        >
                                            Photo
                                        </label>
                                    </div>
                                    <div class="flex-1">
                                        <select-file ref="agentImage" class="!z-[9999999]" @file-selected="selectAgentPhoto" />
                                        <div v-if="!selectedImage && displayWhatsAppInfo">
                                            <div
                                                class="rounded shadow-1 p-4 cursor-pointer text-center border border-base-30 w-full"
                                                 @click="$refs.agentImage.openDialog()">
                                                    <span class="inline-block text-center text-primary-100">
                                                        <UploadSvg />
                                                    </span>
                                                <p class="text-sm">
                                                    <span class="font-semibold text-primary-100">Open Image Gallery</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div v-if="selectedImage && displayWhatsAppInfo" class="flex items-center justify-start gap-3">
                                            <div class="group">
                                                <img :src="selectedImage.path" class="rounded-full w-14 h-14 object-cover object-center aspect-square" />
                                            </div>
                                            <div class="flex items-center justify-center gap-4">
                                                <Button @click="$refs.agentImage.openDialog()">
                                                    Replace
                                                </Button>
                                                <Button :danger="true" @click="removeSelectedImage">
                                                    Delete
                                                </Button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <!--end whats app-->
                        <div class="border-t border-base-30"></div>
                        <div>
                            <h4 class="text-xl">Traveler Login Page</h4>
                            <Subdued>
                                You can configure the details for Traveler Login page here.
                            </Subdued>
                        </div>
                        <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Page Title
                                </label>
                            </div>
                            <div class="w-full">
                                <Input 
                                    v-model="travelerLogin.detail_title"
                                    type="text" 
                                    placeholder="Enter Page Title"
                                />
                                <ValidationError :errors="travelerLoginErrors.title" />
                            </div>
                        </div>
                        <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Page Description
                                </label>
                            </div>
                            <div class="w-full">
                                <textarea
                                    v-model="travelerLogin.detail_description"
                                    class="w-full border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                                    placeholder="Enter Description"
                                ></textarea>
                                <ValidationError :errors="travelerLoginErrors.description" />
                            </div>
                        </div>
                        <div class="border-t border-base-30"></div>
                        <GlobalIncludeExclude ref="includeRef" title="Global Cost Include" type="include" buttonText="Add Cost Inclusion" />
                        <GlobalIncludeExclude ref="excludeRef" title="Global Cost Exclude" type="exclude" buttonText="Add Cost Exclusion" />
                        <div class="border-t border-base-30"></div>
                        <GlobalFaq ref="faqRef" title="Global FAQ" type="faq"  />
                      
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
