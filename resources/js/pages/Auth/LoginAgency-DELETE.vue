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
    <AuthContainer>
        <Card
            title="What would you like to name your agency?"
            subTitle="You can always change this later on"
        >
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
                        placeholder="eg: Explore Himalaya"
                        v-model="agency.subdomain"
                    />
                    <ValidationError :errors="agencyError.subdomain ?? []" />
                </div>
                <div class=" mt-4">
                    <label class="text-base-100 text-sm font-medium"
                        >Travel Category
                        <span class="text-alert-red">*</span></label
                    >
                    <SelectField
                        :lists="categories"
                        valueKey="slug"
                        nameKey="title"
                        v-model="agency.category"
                        class="mt-1.5"
                    />
                    <ValidationError :errors="agencyError.category ?? []" />
                </div>

                <div class=" text-right mt-14">
                    <Button button-type="submit" classes="py-[11px] px-6">
                        Next
                    </Button>
                </div>
            </form>
        </Card>
    </AuthContainer>
</template>
