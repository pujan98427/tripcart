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
    saveTourHighlight,
    getFormData,
} from "@/services/trip";
import List from "@editorjs/list";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { OutputData } from "@editorjs/editorjs";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Input from "@/components/Input.vue";
import ArticleLoader from "@/components/ArticleLoader.vue";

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
            roundOffDiscount.value = response.data.data?.roundOffDiscount;
            itineraryToggle.value = response.data.data?.itineraryToggle;
            const inquiryData = response.data.data?.inquiryForm.form;
            if (inquiryData) {
                inquiryForm.value = {
                    title: inquiryData.title,
                    slug: inquiryData.slug
                };
                buttonLabel.value = inquiryData.button_label;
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
        const response = await saveTourHighlight({
            description: description.value,
            inquiryForm: inquiryForm.value,
            button_label: buttonLabel.value,
            soldOutForm: soldOutForm.value,
            sold_out_button_label: soldOutButtonLabel.value,
            roundOffDiscount: roundOffDiscount.value,
            itineraryToggle: itineraryToggle.value,
        });
        if (response) {
            toast.success("Saved!");
        }
    } catch (e) {
        submitting.value = false;
        toast.error("Error submitting form");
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
                            <ArticleLoader :editor="true" v-if="loader" />
                            <div
                                v-if="loadEditor"
                                class="mic-editor rounded-lg border w-full border-base-30 misc-editor"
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
                        <label
                            class="text-base font-semibold text-base-100 block"
                        >
                            Tour Inquiry Lead Form
                        </label>
                        <subdued>
                            Select the lead form you want to display on tour page. Customer can ask your questions about tours using this form.
                        </subdued>
                        <div
                            class="flex flex-col items-center tablet-md:flex-row gap-4"
                        >
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Inquiry Form
                                </label>
                            </div>
                            <div v-if="loadEditor" class="w-full">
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
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Button Label
                                </label>
                            </div>
                            <div class=" w-full">
                                <Input
                                    type="text"
                                    placeholder="Enter Button Label"
                                    v-model="buttonLabel"
                                />
                            </div>
                        </div>
                        <div class="border-t border-base-30"></div>
                        <label
                            class="text-base font-semibold text-base-100 block"
                        >
                            Sold Out Lead Form
                        </label>
                        <subdued>
                            Select the lead form you want to display instead of "Book Now" button when a tour sold. The lead form will replace "Book Now" button.
                        </subdued>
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
                            <div v-if="loadEditor" class="w-full">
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
                            <div class=" w-full">
                                <Input
                                    v-model="soldOutButtonLabel"
                                    type="text"
                                    placeholder="Enter Button Label"
                                />
                            </div>
                        </div>
                        <div class="border-t border-base-30 pb-2"></div>
                        <div class="flex md:items-center flex-col tablet-md:flex-row gap-4">
                            <div
                                class="basis-[200px] inline-flex items-center gap-1.5"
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
                                        name="roundoff_discount"
                                        class="hidden peer"
                                        type="radio"
                                        :value="1"
                                        v-model="roundOffDiscount"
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
                                        name="roundoff_discount"
                                        class="hidden peer"
                                        type="radio"
                                        :value="0"
                                        v-model="roundOffDiscount"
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
                                class="basis-[200px] inline-flex items-center gap-1.5"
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
                                        name="itinerary-toggle"
                                        class="hidden peer"
                                        type="radio"
                                        :value="0"
                                        v-model="itineraryToggle"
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
                                        name="itinerary-toggle"
                                        class="hidden peer"
                                        type="radio"
                                        :value="1"
                                        v-model="itineraryToggle"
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
