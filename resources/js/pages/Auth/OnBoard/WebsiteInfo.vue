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
        categories.value.unshift({
            title: "Select a category",
            slug: "",
        });
    } catch (error) {
        console.log(error);
    }
}

const stage = [
    "I am running a travel business and have a website",
    "I want to start a travel business but haven’t started yet.",
    "I am running a travel business but don’t have a website",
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
const formData = ref({
    stage: "",
    customDomain: "",
    tourType: "",
    categories: [],
    bookingNumber: "",
});
const showCustomDomain = ref(false);

const onChange = () => {
    alert('pujan');
    if (formData.value.stage === 0) {
        showCustomDomain.value = true;
    } else {
        showCustomDomain.value = false;
    }
};

onMounted(async () => {
    await fetchCategories();
});

const saveWebsiteInfo = async () => {
    submitting.value = true;
    try {
        const response = await store.dispatchStoreWebsiteInfo(formData.value);
        if (response.data.status === "success") {
            await router.push({ name: "agency-address" });
        }
    } catch (error) {
        console.log(error);
    } finally {
        submitting.value = false;
    }
};
</script>

<template>
    <div>
        <h2 class="text-3xl">Website Information</h2>
        <div class="border-t-[3px] mt-4 border-[#0AB451] w-16"></div>
        <p class="text-base-90 text-sm mt-6">
            Tell us more about your business so that we understand your needs
            and serve your better.
        </p>
        <form class="mt-8 space-y-6 xl:space-y-8" @submit.prevent="saveWebsiteInfo">
            <div class="">
                <label class="text-base-100 text-sm font-medium"
                    >What stage are you in?
                </label>
                <!-- <select
                    class="sass-ui mt-1.5 font-medium w-full text-sm border border-base-30 pl-4 py-2 pr-10 rounded-lg"
                    v-model="formData.stage"
                    @change="onChange"
                >
                    <option
                        v-for="(value, index) in stage"
                        :key="index"
                        :value="value"
                    >
                        {{ value }}
                    </option>
                </select> -->
                <v-select
                    v-model="formData.stage"
                    select-on-tab
                    :options="stage"
                    class="w-full mt-1.5 text-sm font-medium onboarding"
                    clearable
                    label="title"
                     @input="onChange"
                >
                    <template #search="{ attributes, events }">
                        <input
                            v-bind="attributes"
                            
                            placeholder="search"
                            class="vs__search !bg-white"
                            v-on="events"
                        />
                    </template>
                </v-select>
            </div>
            <div class=" " v-if="showCustomDomain">
                <label class="text-base-100 text-sm font-medium"
                    >Enter your website link
                </label>
                <Input
                    type="text"
                    class="mt-1.5 openInput focus:border-[#0AB451]"
                    placeholder=""
                    v-model="formData.customDomain"
                />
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
                    clearable
                    label="title"
                >
                    <template #search="{ attributes, events }">
                        <input
                            v-bind="attributes"
                            placeholder="search"
                            class="vs__search !bg-white"
                            v-on="events"
                        />
                    </template>
                </v-select>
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
                    clearable
                    multiple
                    label="title"
                >
                    <template #no-options>
                        <span></span>
                    </template>
                    <template #search="{ attributes, events }">
                        <input
                            v-bind="attributes"
                            placeholder="search"
                            class="vs__search !bg-white"
                            v-on="events"
                        />
                    </template>
                </v-select>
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
                    clearable
                    label="title"
                >
                    <template #search="{ attributes, events }">
                        <input
                            v-bind="attributes"
                            placeholder="search"
                            class="vs__search !bg-white"
                            v-on="events"
                        />
                    </template>
                </v-select>
            </div>
            <div class="flex items-center justify-between gap-10 text-right ">
                <Button
                    button-type="button"
                    :primary-outline="true"
                    classes="py-[11px] px-6 !border-[#0AB451] !text-[#0AB451]  hover:border-[#0AB451] hover:!text-white hover:bg-[#0AB451]"
                    @click.prevent="router.push({ name: 'agency-info' })"
                >
                    Back
                </Button>
                <div class="flex items-center gap-4">
                    <Button
                        button-type="button"
                        classes="py-[11px] px-6 !border-[#0AB451] bg-[#0AB451] hover:border-[#0AB451] hover:text-[#0AB451]"
                        @click.prevent="router.push({ name: 'agency-address' })"
                    >
                        Skip
                    </Button>
                    <Button button-type="submit" classes="py-[11px] px-6 flex !border-[#0AB451] !text-[#0AB451]  hover:border-[#0AB451] hover:!text-white hover:bg-[#0AB451]"  :primary-outline="true">
                        <SpinnerSvg1 v-if="submitting" class="mr-1" />Next
                    </Button>
                </div>
            </div>
        </form>
    </div>
</template>

<style>

.onboarding.vs--open .vs__dropdown-toggle {

    outline: 1px solid #0AB451;
    box-shadow:none !important;
}
</style>
