<script setup lang="ts">
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import SelectField from '@/components/SelectField.vue';
import AuthContainer from '@/components/auth/AuthContainer.vue';
import Card from '@/components/auth/Card.vue';
import ValidationError from '@/components/ValidationError.vue';
import { onMounted } from 'vue';
import { TravelCategoryInterface } from '@/types/CategoryTypes.ts';
import { ref } from 'vue';
import { storeUserAgency, getCategories } from '@/services/auth';
import useAuthHelper from "@/composables/useAuthHelper";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";

const { redirectIfAuthenticated } = useAuthHelper();
/**
 * Agency
 */
interface AgencyInterface {
    name: string;
    subdomain: string;
    category: string;
}

const agency = ref<AgencyInterface>({
    name: '',
    subdomain: '',
    category: '',
});

interface AgencyErrorInterface {
    title?: Array<string>;
    subdomain?: Array<string>;
    category?: Array<string>;
}

const agencyError = ref<AgencyErrorInterface>({});
async function storeAgency(){
    try{
        const response = await storeUserAgency(agency.value);
        window.location.href='/dashboard';
    }catch (error){
        if (error.response.status === 422) {
            agencyError.value = error.response.data.errors;
        }
    }
}

/**
 * Fetch categories
 */

const categories = ref<Array<TravelCategoryInterface>>([]);

async function fetchCategories() {
    try {
        const response = await getCategories();
        categories.value = response.data.data;
        categories.value.unshift({
            title: 'Select a category',
            slug: ''
        });
    } catch (error) {
    }
}

onMounted(async () => {
    await redirectIfAuthenticated();
    await fetchCategories();
});
</script>

<template>
    <div>
        <h2>Website Information</h2>
        <form class="mt-10" @submit.prevent="storeAgency">
            <div class="">
                <label class="text-base-100 text-sm font-medium">Company Name
                    <span class="text-alert-red">*</span>
                </label>
                <Input
                    type="text"
                    class="mt-1.5"
                    placeholder="eg: Explore Himalaya"
                    v-model="agency.name"
                />
                <ValidationError :errors="agencyError.title ?? []" />
            </div>
            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">Subdomain Name
                    <span class="text-alert-red">*</span>
                </label>
                <Input
                    type="text"
                    class="mt-1.5"
                    placeholder=""
                    v-model="agency.subdomain"
                /> .tripcart.site
                <br>
                <span class="flex"><CheckedCircleSvg class="text-green-700"/> Website available</span>
                <span class="flex"><CrossSvg class="text-gray-500"/>This subdomain is already taken</span>
                <ValidationError :errors="agencyError.subdomain ?? []" />
            </div>

            <p>
                This is the URL to live preview your website. You can use
                your custom domain like yourwebsite.com and connect it to
                this website
            </p>
            <div class=" text-center mt-14">
                <Button button-type="submit" classes="">
                    Create My Website
                </Button>
            </div>
        </form>
    </div>
</template>
