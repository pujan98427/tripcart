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
            slug: ""
        });
    } catch (error) {
        console.log(error);
    }
}

const stage = [
    "I am running a travel business and have a website",
    "I want to start a travel business but haven’t started yet.",
    "I am running a travel business but don’t have a website"
];

const tourType = ["Single-Day Tours", "Multi-Day Tours", "Both"];
const bookingNumber = ["0-50", "50-100", "100-500", "500-1000", "1000-5000", "5000 and more", "I am not sure"];
const formData = ref({
    stage: "",
    customDomain: "",
    tourType: "",
    categories: [],
    bookingNumber: ""
});
const showCustomDomain = ref(false);

const onChange = () => {
    if(formData.value.stage === 0){
        showCustomDomain.value = true;
    }else{
        showCustomDomain.value = false;
    }
};

onMounted(async () => {
    await fetchCategories();
});

const saveWebsiteInfo = async () => {
    submitting.value = true;
    try{
        const response = await store.dispatchStoreWebsiteInfo(formData.value);
        if(response.data.status === "success"){
            await router.push({ name: "agency-address" });
        }
    }catch (error){
        console.log(error);
    }finally {
        submitting.value = false;
    }
};
</script>

<template>
    <div>
        <h2>Website Information</h2>
        <p>Tell us more about your business so that we understand your needs and serve your better.</p>
        <form class="mt-10" @submit.prevent="saveWebsiteInfo">
            <div class="">
                <label class="text-base-100 text-sm font-medium">What stage are you in?</label>
                <br>
                <select id="" v-model="formData.stage" @change="onChange">
                    <option value="">Select</option>
                    <option v-for="(value, index) in stage" :key="index" :value="value">{{value}}</option>
                </select>
            </div>
            <div v-if="showCustomDomain" class="mt-4">
                <label class="text-base-100 text-sm font-medium">Enter your website link</label>
                <br>
                <Input v-model="formData.customDomain" type="text"  class="mt-1.5"/>
            </div>
            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">Select the types of tours you offer</label>
                <br>
                <select id="" v-model="formData.tourType" name="">
                    <option value="">Select</option>
                    <option v-for="(value, index) in tourType" :key="index" :value="value">{{value}}</option>
                </select>
            </div>

            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">Select your travel industry</label>
                <br>
                <v-select
                    v-model="formData.categories"
                    select-on-tab
                    :options="categories"
                    class="w-full text-[12px] "
                    clearable
                    multiple
                    placeholder="Select Trip Activities"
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
            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">What is the number of bookings in a year?</label>
                <br>
                <select id="" v-model="formData.bookingNumber" name="">
                    <option value="">Select</option>
                    <option v-for="(value, index) in bookingNumber" :key="index" :value="value">{{value}}</option>
                </select>
            </div>
            <div class="flex gap-10 text-right mt-14">
                <Button button-type="button" classes="py-[11px] px-6" @click.prevent="router.push({name: 'agency-info'})">
                    Back
                </Button>
                <Button button-type="button" classes="py-[11px] px-6" @click.prevent="router.push({name: 'agency-address'})">
                    Skip
                </Button>
                <Button button-type="submit" classes="py-[11px] px-6 flex">
                    <SpinnerSvg1 v-if="submitting" class="mt-0.5 mr-1"/>Next
                </Button>
            </div>
        </form>
    </div>
</template>

<style scoped>

</style>
