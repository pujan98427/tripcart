<script setup lang="ts">

import SelectField from "@/components/SelectField.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ValidationError from "@/components/ValidationError.vue";
import { getCategories } from "@/services/auth";
import { TravelCategoryInterface } from "@/types/CategoryTypes.ts";
import { onMounted, ref } from "vue";


/**
 * Fetch categories
 */

const categories = ref<Array<TravelCategoryInterface>>([]);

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

onMounted(async () => {
    await fetchCategories();
});
</script>

<template>
    <div>
        <h2>Website Information</h2>
        <p>Tell us more about your business so that we understand your needs and serve your better.</p>
        <form class="mt-10">
            <div class="">
                <label class="text-base-100 text-sm font-medium">What stage are you in?
                </label>
                <br>
                <select id="" name="">
                    <option value="">Select</option>
                    <option>I am running a travel business and have a website</option>
                    <option>I want to start a travel business but haven’t started yet.</option>
                    <option>I am running a travel business but don’t have a website</option>
                </select>
            </div>
            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">Select the types of tours you offer
                </label>
                <br>
                <select id="" name="">
                    <option value="">Select</option>
                    <option>Single-Day Tours</option>
                    <option>Multi-Day Tours</option>
                    <option>Both</option>
                </select>
            </div>

            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">Select your travel industry
                </label>
                <br>
                <SelectField
                    :lists="categories"
                    value-key="slug"
                    name-key="title"
                    class="mt-1.5"
                />
            </div>
            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">What is the number of bookings in a year?
                </label>
                <br>
                <select id="" name="">
                    <option value="">Select</option>
                    <option>0-50</option>
                    <option>50-100</option>
                    <option>100-500</option>
                    <option>500-1000</option>
                    <option>1000-5000</option>
                    <option>5000 and more</option>
                    <option>I am not sure</option>
                </select>
            </div>
            <div class=" text-right mt-14">
                <Button button-type="submit" classes="py-[11px] px-6">
                    Next
                </Button>
            </div>
        </form>
    </div>
</template>

<style scoped>

</style>
