<script setup lang="ts">
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import { getCategories } from "@/services/auth";
import { TravelCategoryInterface } from "@/types/CategoryTypes.ts";
import { onMounted, ref } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useRouter } from "vue-router";
import SelectField from "@/components/SelectField.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useAccountStore } from "@/store/account.store.ts";
import ValidationError from "@/components/ValidationError.vue";
import { WebsiteInfo } from "@/services/account/types";

/**
 * Fetch categories
 */

const categories = ref<Array<TravelCategoryInterface>>([]);
const router = useRouter();
const store = useAccountStore();
const submitting = ref(false);
async function fetchCategories() {
    try {
        const response = await getCategories();
        categories.value = response.data.data;
    } catch (error) {
        // console.log(error);
    }
}

const stage = [
    {
        id: 1,
        title: "I am running a travel business and have a website.",
    },
    {
        id: 2,
        title: "I want to start a travel business but haven't started yet.",
    },
    {
        id: 3,
        title: "I am running a travel business but don't have a website.",
    },
];

const tourType = ["Single-Day Tours", "Multi-Day Tours", "Both"];
const bookingNumber = [
    "0-50",
    "50-100",
    "100-500",
    "500-1000",
    "1000-5000",
    "5000 and more",
    "I am not sure",
];
const formData = ref<WebsiteInfo>({
    stage: "",
    customDomain: "https://",
    tourType: "",
    categories: [],
    bookingNumber: "",
    otherCategory: "",
});

const websiteInfo = ref({
    id: null,
    title: "",
});
const showOtherCategory = ref(false);
const showCustomDomain = ref(false);

const onChange = () => {
    if (websiteInfo.value.id === 1) {
        // Add https to the custom domain\
        formData.value.customDomain = withHttps(formData.value.customDomain);
        showCustomDomain.value = true;
    } else {
        showCustomDomain.value = false;
        formData.value.customDomain = "";
    }
    formData.value.stage = websiteInfo.value.title;
};
const onChangeCategory = (value) => {
    if (Array.isArray(value)) {
        const isAaaGeneralPresent = value.some((item) => item.slug === "other");
        showOtherCategory.value = isAaaGeneralPresent;
    }
};
const onDeselectCategory = (value) => {
    if (value && value.slug === "other") {
        showOtherCategory.value = false;
        formData.value.otherCategory = "";
    }
};

onMounted(async () => {
    await fetchCategories();
    // set the form data
    if (store.companyProfile.website_info) {
        formData.value = store.companyProfile.website_info;
    }

    // set the stage
    websiteInfo.value = stage.find(
        (item) => item.title === formData.value.stage,
    );

    // If custom domain is added
    if (store.companyProfile.website_info?.customDomain) {
        showCustomDomain.value = true;
    }

    // If otherCategory is added
    if (store.companyProfile.website_info?.otherCategory) {
        showOtherCategory.value = true;
    }
});

const saveWebsiteInfo = async () => {
    submitting.value = true;
    try {
        const response = await store.dispatchStoreWebsiteInfo(formData.value);
        if (response.data.status === "success") {
            await router.push({ name: "agency-address" });
        }
    } catch (error) {
        validationError.value = error.response.data.errors;
    } finally {
        submitting.value = false;
    }
};
const withHttps = (url) => {
    if (!url) return "https://";
    return url.replace(
        /^(?:(.*:)?\/\/)?(.*)/i,
        (match, schemma, nonSchemmaUrl) => {
            return schemma ? match : `https://${nonSchemmaUrl}`;
        },
    );
};

interface ErrorInterface {
    stage?: Array<string>;
    customDomain?: Array<string>;
    tourType?: Array<string>;
    categories?: Array<string>;
    bookingNumber?: Array<string>;
    otherCategory?: Array<string>;
}
const validationError = ref<ErrorInterface>({});
</script>

<template>
    <div>
        <h2 class="text-3xl">Website Information</h2>
        <div class="border-t-[3px] mt-4 border-secondary-100 w-16"></div>
        <p class="text-base-90 text-sm mt-6">
            Tell us more about your business so that we understand your needs
            and serve your better.
        </p>
        <form
            class="mt-8 space-y-6 xl:space-y-8"
            @submit.prevent="saveWebsiteInfo"
        >
            <div class="">
                <label class="text-base-100 text-sm font-medium"
                    >What stage are you in?</label
                >
                <v-select
                    v-model="websiteInfo"
                    select-on-tab
                    :options="stage"
                    class="w-full mt-1.5 text-sm font-medium onboarding"
                    label="title"
                    value="title"
                    :clearable="false"
                    :searchable="false"
                    :placeholder="'Select your answer'"
                    @option:selected="onChange"
                >
                </v-select>
                <ValidationError :errors="validationError.stage ?? []" />
            </div>
            <div class=" " v-if="showCustomDomain">
                <label class="text-base-100 text-sm font-medium"
                    >Enter your website link
                </label>
                <Input
                    type="text"
                    class="mt-1.5 openInput focus:border-secondary-100"
                    placeholder="Enter your website link"
                    v-model="formData.customDomain"
                />
                <p class="text-base-90 text-xs mt-1.5">
                    We will pull some data from your current website to help you
                    build the website faster and better.
                </p>
                <ValidationError :errors="validationError.customDomain ?? []" />
            </div>
            <div class=" ">
                <label class="text-base-100 text-sm font-medium"
                    >Select the types of tours you offer
                </label>
                <v-select
                    v-model="formData.tourType"
                    select-on-tab
                    :options="tourType"
                    class="w-full mt-1.5 text-sm font-medium onboarding"
                    :clearable="false"
                    :placeholder="'Select your answer'"
                    :searchable="false"
                    label="title"
                >
                </v-select>
                <ValidationError :errors="validationError.tourType ?? []" />
            </div>
            <div class=" ">
                <label class="text-base-100 text-sm font-medium"
                    >Select your travel industry
                </label>
                <v-select
                    v-model="formData.categories"
                    select-on-tab
                    :options="categories"
                    class="w-full mt-1.5 text-sm font-medium onboarding"
                    multiple
                    label="title"
                    :clearable="false"
                    :placeholder="'Select your answer'"
                    :searchable="false"
                    @option:selected="onChangeCategory"
                    @option:deselected="onDeselectCategory"
                >
                </v-select>
                <ValidationError :errors="validationError.categories ?? []" />
            </div>
            <div class=" " v-if="showOtherCategory">
                <label class="text-base-100 text-sm font-medium"
                    >Other Category</label
                >
                <Input
                    type="text"
                    class="mt-1.5 openInput focus:border-secondary-100"
                    placeholder="Enter your answer"
                    v-model="formData.otherCategory"
                />
                <ValidationError
                    :errors="validationError.otherCategory ?? []"
                />
            </div>
            <div class=" ">
                <label class="text-base-100 text-sm font-medium"
                    >What is the number of bookings in a year?
                </label>
                <v-select
                    v-model="formData.bookingNumber"
                    select-on-tab
                    :options="bookingNumber"
                    class="w-full mt-1.5 text-sm font-medium onboarding"
                    label="title"
                    :clearable="false"
                    :placeholder="'Select your answer'"
                    :searchable="false"
                >
                </v-select>
                <ValidationError
                    :errors="validationError.bookingNumber ?? []"
                />
            </div>
            <div class="flex items-center justify-between gap-10 text-right">
                <Button
                    button-type="button"
                    :primary-outline="true"
                    classes="py-[11px] px-6 !border-secondary-100 !text-secondary-100  hover:border-secondary-100 hover:!text-white hover:!bg-secondary-100"
                    @click.prevent="router.push({ name: 'agency-info' })"
                >
                    Back
                </Button>
                <div class="flex items-center gap-4">
                    <!-- <Button
                        button-type="button"
                        classes="py-[11px] px-6 !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                        @click.prevent="router.push({ name: 'agency-address' })"
                    >
                        Skip
                    </Button> -->
                    <Button
                        button-type="submit"
                        classes="py-[11px] px-6 flex !border-secondary-100 !text-secondary-100  hover:border-secondary-100 hover:!text-white hover:!bg-secondary-100"
                        :primary-outline="true"
                    >
                        <SpinnerSvg1
                            v-if="submitting"
                            class="mr-1 mt-0.5"
                        />Next
                    </Button>
                </div>
            </div>
        </form>
    </div>
</template>

<style>
.onboarding.vs--open .vs__dropdown-toggle {
    outline: 1px solid #0ab451;
    box-shadow: none !important;
}
.onboarding .vs__dropdown-menu {
    max-height: 266px;
}
</style>
