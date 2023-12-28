<script setup lang="ts">
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import SelectField from '@/components/SelectField.vue';
import AuthContainer from '@/components/auth/AuthContainer.vue';
import Card from '@/components/auth/Card.vue';
import ValidationError from '@/components/ValidationError.vue';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { TravelCategoryInterface } from '@/types/CategoryTypes.ts';
import { ref } from 'vue';
import { useAuthStore } from '@/store/useAuthStore';

const router = useRouter();
const useAuth = useAuthStore();

/**
 * Agency
 */
interface AgencyInterface {
    name: string;
    category: string;
}

const agency = ref<AgencyInterface>({
    name: '',
    category: '',
});

interface AgencyErrorInterface {
    title?: Array<string>;
    category?: Array<string>;
}

const agencyError = ref<AgencyErrorInterface>({});

function storeAgency(): void {
    axios
        .post('/api/v1/travel/agency', {
            title: agency.value.name,
            category: agency.value.category,
        })
        .then((response: AxiosResponse) => {
            router.push({
                name: 'dashboard',
            });
            useAuth.fetchUser();
        })
        .catch((error: AxiosError) => {
            if (error.response.status === 422) {
                // @ts-expect-error
                agencyError.value = error.response.data.errors;
            }
            console.log(error);
        });
}

/**
 * Fetch categories
 */

const categories = ref<Array<TravelCategoryInterface>>([]);

async function fetchCategories() {
    try {
        const response = await axios.get('/api/v1/travel/categories');
        categories.value = response.data.data;
        categories.value.unshift({
            title: 'Select a category',
            slug: ''
        });
    } catch (error) {
        console.log(error);
    }
}

onMounted(fetchCategories);
</script>

<template>
    <AuthContainer>
        <Card
            title="What would you like to name your agency?"
            subTitle="You can always change this later on"
        >
            <form class="mt-10" @submit.prevent="storeAgency">
                <div class="login-form__item">
                    <label class="text-base-100 text-sm font-medium"
                        >Your Agency Name
                        <span class="text-alert-red">*</span></label
                    >
                    <Input
                        type="text"
                        class="mt-1.5"
                        placeholder="eg: Explore Himalaya"
                        v-model="agency.name"
                    />
                    <ValidationError :errors="agencyError.title ?? []" />
                </div>
                <div class="login-form__item mt-4">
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

                <div class="login-form__item text-right mt-14">
                    <Button button-type="submit" classes="py-[11px] px-6">
                        Next
                    </Button>
                </div>
            </form>
        </Card>
    </AuthContainer>
</template>
