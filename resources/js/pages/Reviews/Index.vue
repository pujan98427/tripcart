<script setup lang="ts">
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { onMounted, ref } from "vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import TableLoader from "@/components/TableLoader.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { fetchReview,storeReview } from "@/services/review";
import { createToaster } from "@/toast";
import ValidationError from "@/components/ValidationError.vue";
import Subdued from "@/components/Subdued.vue";

const toast = createToaster();
const submitting = ref(false);
const loading = ref(true);

interface ReviewDataInterface {
    review_label: string;
    rapid_api_key: string;
    show_tripadvisor_review: boolean;
    tripadvisor_business_url: string;
    show_google_review: boolean;
    google_place_id: string;
    show_trustpilot_review: boolean;
    trustpilot_business_url: string;
}

interface ReviewDataErrorInterface {
    review_label: Array<string>;
    rapid_api_key: Array<string>;
    tripadvisor_business_url: Array<string>;
    google_place_id: Array<string>;
    trustpilot_business_url: Array<string>;
}

const validationErrors = ref<ReviewDataErrorInterface>({
    review_label: [],
    rapid_api_key: [],
    tripadvisor_business_url: [],
    google_place_id: [],
    trustpilot_business_url: [],
});

const review = ref<ReviewDataInterface>({
    review_label: "",
    rapid_api_key: "",
    show_tripadvisor_review: false,
    tripadvisor_business_url: "",
    show_google_review: false,
    google_place_id: "",
    show_trustpilot_review: false,
    trustpilot_business_url: "",
});

const storeReviewData = async () => {
    try {
        submitting.value = true;
        const response = await storeReview({...review.value});
        if (response.status === 200) {
            toast.success(response.data.message);
        }
        validationErrors.value= {} as ReviewDataErrorInterface;
    } catch (error) {
        validationErrors.value = error.response.data.errors;
        toast.error(error.response.data.message);
    } finally {
        submitting.value = false;
    }
};

onMounted(async () => {
    fetchReviewData();
});

const fetchReviewData = async () => {
    try {
        const response = await fetchReview();
        review.value = response.data;
    } catch (error) {
        toast.error("Failed to fetch review data");
    }finally{
        loading.value = false;
    }
};
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Reviews</h2>
                <Subdued>
                    Configure review information on the trip detail page, allowing customers to view reviews from various platforms.
                </Subdued>
                <div class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"></div>
                <div class="bg-blue-50 border border-blue-500 px-6 py-4 rounded-2xl mb-6">
                    <div class="space-y-1">
                        <p class="text-sm pl-9 relative text-base-100">
                            <span
                                class=" inline-block mr-4 align-text-bottom absolute left-0 top-0"
                            >
                                <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"></path>
                                </svg>
                            </span>
                            Get your api key from
                            <a class="text-primary-100" href="https://docs.rapidapi.com/docs/keys-and-key-rotation#creating-or-rotating-a-rapid-api-key" target="_blank" rel="noopener noreferrer nofollow">here</a> 
                            and The documenation link for the RapidApi to enable the review integrations for 
                            <a class="text-primary-100" href="https://rapidapi.com/apidojo/api/travel-advisor/playground/apiendpoint_7999f2e7-a2ad-4414-b257-add960a4a7ed" target="_blank" rel="noopener noreferrer nofollow">Tripadvisor</a>,
                            <a class="text-primary-100" href="https://rapidapi.com/alexanderxbx/api/maps-data/playground/apiendpoint_2f487f1c-3516-49b6-87e4-b45a5d05e2e4" target="_blank" rel="noopener noreferrer nofollow">Google</a> 
                            and <a class="text-primary-100" href="https://rapidapi.com/letscrape-6bRBa3QguO5/api/trustpilot-company-and-reviews-data/playground/apiendpoint_1d7284de-3d6f-400a-a94e-2c08b8fce60f" target="_blank" rel="noopener noreferrer nofollow">Trustpilot</a>.
                        </p>
                    </div>
                </div> 
                <template v-if="loading">
                    <TableLoader />
                </template>
                <form class="space-y-6" @submit.prevent="storeReviewData" v-else>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                            <label class="text-sm font-semibold text-base-100">
                                Review Label</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="review.review_label"
                                class="w-full"
                                placeholder="Traveller's Review"
                                type="text"
                            />
                            <ValidationError :errors="validationErrors.review_label" />
                        </div>
                    </div>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                            <label class="text-sm font-semibold text-base-100">
                                RapidAPI Key</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="review.rapid_api_key"
                                class="w-full"
                                placeholder="Rapid API Key"
                                type="text"
                            />
                            <ValidationError :errors="validationErrors.rapid_api_key" />
                        </div>
                    </div>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[248px] gap-1.5">
                            <label class="text-sm font-semibold text-base-100">
                                Tripadvisor Reviews</label
                            >
                        </div>
                        <div class="flex-1">
                            <SwitchToggle v-model="review.show_tripadvisor_review"/>
                        </div>
                    </div>
                    <template v-if="review.show_tripadvisor_review">
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label class="text-sm font-semibold text-base-100">
                                    Tripadvisor Business URL</label
                                >
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="review.tripadvisor_business_url"
                                    class="w-full"
                                    placeholder="Tripadvisor Business URL"
                                    type="text"
                                />
                                <ValidationError :errors="validationErrors.tripadvisor_business_url" />
                            </div>
                        </div>
                    </template>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[248px] gap-1.5">
                            <label class="text-sm font-semibold text-base-100">
                                Google Reviews</label
                            >
                        </div>
                        <div class="flex-1">
                            <SwitchToggle v-model="review.show_google_review"/>
                        </div>
                    </div>
                    <template v-if="review.show_google_review">
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label class="text-sm font-semibold text-base-100">
                                    Google Place ID</label
                                >
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="review.google_place_id"
                                    class="w-full"
                                    placeholder="Google Palce ID"
                                    type="text"
                                />
                                <p class="text-xs mt-2">
                                    You can get the place id from <a class="text-primary-100" href="https://developers.google.com/maps/documentation/places/web-service/place-id#find-id" target="_blank" rel="noopener noreferrer">here</a>
                                </p>
                                <ValidationError :errors="validationErrors.google_place_id" />
                            </div>
                        </div>
                    </template>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[248px] gap-1.5">
                            <label class="text-sm font-semibold text-base-100">
                                Trustpilot Reviews</label
                            >
                        </div>
                        <div class="flex-1">
                            <SwitchToggle v-model="review.show_trustpilot_review"/>
                        </div>
                    </div>
                    <template v-if="review.show_trustpilot_review">
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px] inline-flex items-center gap-1.5">
                                <label class="text-sm font-semibold text-base-100">
                                    Trustpilot Business URL</label
                                >
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="review.trustpilot_business_url"
                                    class="w-full"
                                    placeholder="Trustpilot Business URL"
                                    type="text"
                                />
                                <ValidationError :errors="validationErrors.trustpilot_business_url" />
                            </div>
                        </div>
                    </template>
                    <div class="border-t border-base-20 mt-6 mb-8"></div>

                    <Button
                        :loading="submitting"
                        type="submit"
                        classes=" block  inline-flex"
                    >
                        Save
                    </Button>
                </form>
            </section>
        </main>
    </Layout>
</template>
