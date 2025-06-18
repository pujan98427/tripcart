<script setup lang="ts">
import { ref, computed, watch } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Input from "@/components/Input.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";

const props = defineProps({
    customForms: {
        type: Array,
        required: true
    },
    loadEditor: {
        type: Boolean,
        required: true
    },
    modelValue: {
        type: Object,
        default: () => ({})
    }
});

const emit = defineEmits(["update:modelValue"]);

// Tour Inquiry Form
const inquiryButton = ref([{
    label: "Inquiry Form",
    slug: "inquiry-form"
},
{
    label: "Link",
    slug: "link"
}]);

const selectedInquiryButton = ref("inquiry-form");
const inquiryForm = ref({});
const buttonLabel = ref("Ask a Question");
const inquiryFormLabelMobile = ref("Need help with booking?");
const inquiryButtonLinkNewTab = ref(false);
const buttonLink = ref("");

// Booking Button Label
const bookingButtonLabel = ref("Choose Your Date");

// Sold Out Form
const soldOutForm = ref({});
const soldOutButtonLabel = ref("Sold Out");

// Computed property for v-select
const selectedInquiryButtonLabel = computed({
    get: () => {
        return inquiryButton.value.find(btn => btn.slug === selectedInquiryButton.value) || inquiryButton.value[0];
    },
    set: (val) => {
        selectedInquiryButton.value = val.slug;
        emitUpdate();
    }
});

// Computed property for form selection
const selectedForm = computed({
    get: () => {
        return inquiryForm.value.form;
    },
    set: (val) => {
        inquiryForm.value.form = val;
        emitUpdate();
    }
});

function emitUpdate() {
    emit("update:modelValue", {
        selectedInquiryButton: selectedInquiryButton.value,
        inquiryForm: inquiryForm.value,
        buttonLabel: buttonLabel.value,
        inquiryFormLabelMobile: inquiryFormLabelMobile.value,
        inquiryButtonLinkNewTab: inquiryButtonLinkNewTab.value,
        buttonLink: buttonLink.value,
        bookingButtonLabel: bookingButtonLabel.value,
        soldOutForm: soldOutForm.value,
        soldOutButtonLabel: soldOutButtonLabel.value
    });
}

// Watch for changes in form values
watch([
    inquiryForm, 
    buttonLabel, 
    inquiryFormLabelMobile, 
    inquiryButtonLinkNewTab, 
    buttonLink,
    bookingButtonLabel,
    soldOutForm,
    soldOutButtonLabel
], () => {
    emitUpdate();
}, { deep: true });

// Watch for changes in modelValue
watch(() => props.modelValue, (newValue) => {
    console.log('modelValue changed:', newValue);
    if (newValue) {
        setInitialValues(newValue);
    }
}, { deep: true, immediate: true });

// Method to set initial values
function setInitialValues(data) {
    console.log('Setting initial values with data:', data);
    if (data) {
        // Tour Inquiry Form
        selectedInquiryButton.value = data.selectedInquiryButton || "inquiry-form";
        
        // Handle inquiry form data
        if (data.inquiryForm?.form) {
            console.log('Found inquiry form data:', data.inquiryForm.form);
            inquiryForm.value = {
                title: data.inquiryForm.form.title,
                slug: data.inquiryForm.form.slug,
                button_label: data.inquiryForm.form.button_label,
                button_label_mobile: data.inquiryForm.form.button_label_mobile,
                selectedInquiryButton: data.inquiryForm.form.selectedInquiryButton,
                inquiryButtonLinkNewTab: data.inquiryForm.form.inquiryButtonLinkNewTab,
                buttonLink: data.inquiryForm.form.buttonLink
            };
            buttonLabel.value = data.inquiryForm.form.button_label;
            inquiryFormLabelMobile.value = data.inquiryForm.form.button_label_mobile;
            selectedInquiryButton.value = data.inquiryForm.form.selectedInquiryButton || "inquiry-form";
            inquiryButtonLinkNewTab.value = data.inquiryForm.form.inquiryButtonLinkNewTab ?? false;
            buttonLink.value = data.inquiryForm.form.buttonLink ?? "";
        } else {
            console.log('No inquiry form data, looking for default form');
            // Find default form from customForms
            const defaultForm = props.customForms.find(form => 
                form && (form.slug === "inquiry-form" || form.slug === "inquiry-form-2")
            );
            console.log('Found default form:', defaultForm);
            if (defaultForm) {
                inquiryForm.value = {
                    title: defaultForm.title,
                    slug: defaultForm.slug,
                    button_label: buttonLabel.value,
                    button_label_mobile: inquiryFormLabelMobile.value,
                    selectedInquiryButton: selectedInquiryButton.value,
                    inquiryButtonLinkNewTab: inquiryButtonLinkNewTab.value,
                    buttonLink: buttonLink.value
                };
            }
        }

        // Booking Button Label
        bookingButtonLabel.value = data.bookingButtonLabel || "Choose Your Date";

        // Handle sold out form data
        if (data.soldOutForm?.form) {
            console.log('Found sold out form data:', data.soldOutForm.form);
            soldOutForm.value = {
                title: data.soldOutForm.form.title,
                slug: data.soldOutForm.form.slug,
                button_label: data.soldOutForm.form.button_label
            };
            soldOutButtonLabel.value = data.soldOutForm.form.button_label;
        } else {
            console.log('No sold out form data, looking for default form');
            // Find default form from customForms
            const defaultForm = props.customForms.find(form => 
                form && (form.slug === "inquiry-form" || form.slug === "inquiry-form-2")
            );
            console.log('Found default form for sold out:', defaultForm);
            if (defaultForm) {
                soldOutForm.value = {
                    title: defaultForm.title,
                    slug: defaultForm.slug,
                    button_label: soldOutButtonLabel.value
                };
            }
        }
    }
    console.log('Final inquiryForm value:', inquiryForm.value);
}

// Method to get form data
function getFormData() {
    return {
        selectedInquiryButton: selectedInquiryButton.value,
        inquiryForm: inquiryForm.value,
        buttonLabel: buttonLabel.value,
        inquiryFormLabelMobile: inquiryFormLabelMobile.value,
        inquiryButtonLinkNewTab: inquiryButtonLinkNewTab.value,
        buttonLink: buttonLink.value,
        bookingButtonLabel: bookingButtonLabel.value,
        soldOutForm: soldOutForm.value,
        soldOutButtonLabel: soldOutButtonLabel.value
    };
}

// Add saveFormSettings method
async function saveFormSettings() {
    try {
        const formData = getFormData();
        // Emit the form data to parent
        emit("update:modelValue", formData);
        return true;
    } catch (error) {
        console.error("Error saving form settings:", error);
        return false;
    }
}

defineExpose({
    setInitialValues,
    getFormData,
    saveFormSettings
});
</script>

<template>
    <div>
        <!-- Booking Button Label -->
        <div class="flex flex-col items-center tablet-md:flex-row gap-4">
            <div class="basis-[248px]">
                <label class="text-sm font-semibold text-base-100 block">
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

        <div class="border-t border-base-30 my-6"></div>

        <!-- Tour Inquiry Lead Form -->
        <div class="">
            <label class="text-base font-semibold text-base-100 block">
                Tour Inquiry Lead Form
            </label>
            <subdued>
                Select the lead form you want to display on tour page. Customer can ask your questions about tours using this form.
            </subdued>
        </div>

        <div class="border-t border-base-30 my-6"></div>
        <div class="flex flex-col items-center tablet-md:flex-row gap-4">
            <div class="basis-[248px]">
                <label class="text-sm font-semibold text-base-100 block" for="email_address">
                    Inquiry Button
                </label>
            </div>
            <div class="flex-1">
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
        <div class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg mt-6">
            <div v-if="selectedInquiryButton === 'inquiry-form'" class="space-y-6">
                <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                    <div class="basis-[224px]">
                        <label class="text-sm font-semibold text-base-100 block" for="email_address">
                            Choose Inquiry Form
                        </label>
                    </div>
                    <div v-if="loadEditor" class="flex-1">
                        <v-select
                            v-model="inquiryForm"
                            :options="customForms"
                            label="title"
                            class="w-full text-sm"
                            placeholder="Select Form"
                            @input="(val) => {
                                console.log('Form selected:', val);
                                emitUpdate();
                            }"
                        >
                            <template #no-options>
                                No forms available
                            </template>
                        </v-select>
                    </div>
                </div>
                <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                    <div class="basis-[224px]">
                        <label class="text-sm font-semibold text-base-100 block" for="email_address">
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
                <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                    <div class="basis-[224px]">
                        <label class="text-sm font-semibold text-base-100 block" for="email_address">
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
            <div v-if="selectedInquiryButton === 'link'" class="space-y-6">
                <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                    <div class="basis-[224px]">
                        <label class="text-sm font-semibold text-base-100 block" for="email_address">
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
                <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                    <div class="basis-[224px]">
                        <label class="text-sm font-semibold text-base-100 block" for="email_address">
                            Open in new tab
                        </label>
                    </div>
                    <div class="flex-1">
                        <switch-toggle v-model="inquiryButtonLinkNewTab" />
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-base-30 my-6"></div>

        <!-- Sold Out Form -->
        <div class="">
            <label class="text-base font-semibold text-base-100 block">
                Sold Out Lead Form
            </label>
            <subdued>
                Select the lead form you want to display instead of "Book Now" button when a tour sold. The lead form will replace "Book Now" button.
            </subdued>
        </div>

        <div class="flex flex-col items-center tablet-md:flex-row gap-4 mt-6">
            <div class="basis-[248px]">
                <label class="text-sm font-semibold text-base-100 block" for="email_address">
                    Sold Out Form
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
        <div class="flex flex-col items-center tablet-md:flex-row gap-4 mt-6">
            <div class="basis-[248px]">
                <label class="text-sm font-semibold text-base-100 block" for="email_address">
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
    </div>
</template> 