<script setup lang="ts">
import Modal from "@/components/Modal.vue";
import SearchField from "@/components/SearchField.vue";
import SelectField from "@/components/SelectField.vue";
import ReviewList from "@/pages/Trips/TripReview/ReviewList.vue";
import { onMounted, ref, watch } from "vue";
import { fetchPlatformReviews } from "@/services/review";
import ListLoader from "@/components/ListLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { useDebounceFn } from "@vueuse/core";
import Pagination from "@/components/Pagination.vue";
import TripadvisorRating from "@/pages/Reviews/components/TripadvisorRating.vue";
import TrustpilotRating from "@/pages/Reviews/components/TrustpilotRating.vue";
import GoogleRating from "@/pages/Reviews/components/GoogleRating.vue";
import TripAdvisorFullSvg from "@/svgs/TripAdvisorFullSvg.vue";
import TrustPilotFullSvg from "@/svgs/TrustPilotFullSvg.vue";
import GoogleFullSvg from "@/svgs/GoogleFullSvg.vue";
import Button from "@/components/Button.vue";
import CheckBox from "@/components/CheckBox.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

interface Reviews {
    data: any[];
    meta: {
        total: number;
        average_rating: number;
    };
}
const loading = ref(true);
const props = defineProps({
    show: {
        type: Boolean,
        required: true,
    },
    selectedReview: {
        type: Array,
        required: true,
    },
});
const emptyMessage = ref({
    title: "No review available",
});

const reviews = ref<Reviews>({
    data: [],
    meta: {
        total: 0,
        average_rating: 0,
    },
});

const fetchReviews = async () => {
    try {
        const response = await fetchPlatformReviews(filters.value);
        if(response.status){
            reviews.value = response.data;
                if (
                filters.value.page != 1 &&
                response.data.data.length < 1 &&
                filters.value.search_review.length > 0
            ) {
                loading.value = true;
                filters.value.page = 1;
            } else {
                filters.value.page = response.data.meta.current_page;
                loading.value = false;
            }
        }
    } catch (error) {
        reviews.value = {
            data: [],
            meta: {
                total: 0,
                average_rating: 0,
            },
        };
    }
    finally{
        loading.value = false;
        reviewSelected.value = props.selectedReview;
        if (
            reviews.value && reviews.value.data && reviews.value.data.length < 1 &&
            filters.value.search_review.length > 0
        ) {
            emptyMessage.value.title = `${filters.value.search_review} doesn't exist`;
        }
    }
}
const filters = ref({
    search_rating: null,
    search_type: null,
    search_review: null,
    sort_by: 'review_time',
    sort_order: 'desc',
    page: null,
    perPage: 20,
    show_disable_review: false,
});

const emit = defineEmits(["close", "saveReview"]);
const handleClose = () => {
    emit("close");
};
const reviewSelected = ref([]);
onMounted(async () => {
    await fetchReviews();
});

watch(
    filters,
    () => {
        if(filters.value.search_review){
            filters.value.page = 1;
        }
        debounceFn();
    },
    {
        deep: true,
    },
);

const debounceFn = useDebounceFn(() => {
    fetchReviews();
}, 500);

function paginationData(pagination_param, page_no) {
    switch (pagination_param) {
        case "prev":
            filters.value.page = filters.value.page - 1;
            break;
        case "page":
            filters.value.page = page_no;
            break;
        case "next":
            filters.value.page = filters.value.page + 1;
            break;
        default:
            break;
    }
}
const handleAddReviews = () => {
    emit("saveReview", reviewSelected.value);
    handleClose();
}

const toggleReview = (reviewId) => {
    if (reviewSelected.value.includes(reviewId)) {
        reviewSelected.value = reviewSelected.value.filter(id => id !== reviewId);
    } else {
        reviewSelected.value.push(reviewId);
    }
}
</script>
<template>
    <div v-if="props.show">
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                :max-height="'max-height-auto'"
                :max-width="'max-w-[920px]'"
                :title="'Select Reviews to Display'"
                
                :smallPadding="true"
                @close-modal="handleClose"
            >
                <!-- filter -->
                <div class="pt-4 pb-4 mt-4  border-t border-base-20 sticky top-0 bg-white z-10">
                    <form class="flex gap-5">
                        <fieldset class="flex-1">
                            <label
                                class="text-sm block text-base-100 font-medium"
                                >Search Reviews</label
                            >
                            <SearchField class="mt-2 !w-full" v-model="filters.search_review"/>
                        </fieldset>
                        <fieldset class="grow max-w-[216px]">
                            <label
                                class="text-sm block text-base-100 font-medium"
                                >Choose Platform</label
                            >
                            <SelectField
                                :lists="[
                                    {
                                        value: null,
                                        label: 'All Platform',
                                    },
                                    {
                                        value: 'google',
                                        label: 'Google Reviews',
                                    },
                                    {
                                        value: 'tripadvisor',
                                        label: 'Tripadvisor Reviews',
                                    },
                                    {
                                        value: 'trustpilot',
                                        label: 'Trustpilot Reviews',
                                    },
                                ]"
                                v-model="filters.search_type"
                                valueKey="value"
                                nameKey="label"
                                class="mt-2 font-medium"
                                listClass="font-medium"
                            />
                        </fieldset>
                        <fieldset class="grow max-w-[216px]">
                            <label
                                class="text-sm block text-base-100 font-medium"
                                >Filter By Score</label
                            >
                            <SelectField
                                :lists="[
                                    {
                                        value: null,
                                        label: 'All Ratings',
                                    },
                                    {
                                        value: '5',
                                        label: '5 Stars',
                                    },
                                    {
                                        value: '4',
                                        label: '4 Stars',
                                    },
                                    {
                                        value: '3',
                                        label: '3 Stars',
                                    },
                                    {
                                        value: '2',
                                        label: '2 Stars',
                                    },
                                    {
                                        value: '1',
                                        label: '1 Star',
                                    },
                                ]"
                                v-model="filters.search_rating"
                                valueKey="value"
                                nameKey="label"
                                class="mt-2 font-medium"
                                listClass="font-medium"
                            />
                        </fieldset>
                    </form>
                </div>
                <div v-if="loading" class="flex justify-center items-center h-full">
                    <ListLoader />
                </div>
                <template v-else>
                    <div class="" v-if="reviews.data && reviews.data.length > 0">
                        <div class="space-y-3 gap-6">
                            <div
                                v-for="(review, index) in reviews.data"
                                :key="review.id"
                                class="sm:inline-block sm:w-full"
                            >
                                <div
                                    class="rounded-2xl border border-[rgb(var(--base-color-30))] p-6"
                                >
                                    <div class="flex items-center justify-between">
                                        <figure class="flex items-center gap-x-4 max-w-[480px]">
                                            <img
                                                class="size-16 rounded-full"
                                                :src="review.user_avatar"
                                                :alt="review.username"
                                            />
                                            <figcaption>
                                                <div
                                                    class="font-semibold text-[rgb(var(--base-color-100))]"
                                                >
                                                    {{ review.username }}
                                                </div>
                                                <div
                                                    class="flex items-center mt-0.5 space-x-2 divide-x-[1px] divide-solid divide-base-30"
                                                >
                                                    <span class="relative">
                                                        <GoogleRating v-if="review.type === 'google'" :rating="parseFloat(review.rating)"/>
                                                        <TripadvisorRating v-if="review.type === 'tripadvisor'" :rating="parseFloat(review.rating)"/>
                                                        <TrustpilotRating v-if="review.type === 'trustpilot'" :rating="parseFloat(review.rating)"/>
                                                    </span>
                                                    <div
                                                        class="text-tc_sm inline-flex text-[rgb(var(--base-color-70))] pl-2"
                                                    >
                                                        {{ review.review_time_formatted }}
                                                    </div>
                                                </div>
                                            </figcaption>
                                        </figure>
                                        <div class="flex items-center gap-4 justify-end flex-1">
                                            <figure
                                                class="inline-block max-w-[110px]"
                                                :class="
                                                    review.type === 'google'
                                                        ? 'max-w-[80px]'
                                                        : 'max-w-[110px]'
                                                "
                                            >
                                                <TripAdvisorFullSvg
                                                    class="w-full"
                                                    v-if="review.type === 'tripadvisor'"
                                                />
                                                <GoogleFullSvg
                                                    class="w-full"
                                                    v-if="review.type === 'google'"
                                                />
                                                <TrustPilotFullSvg
                                                    class="w-full"
                                                    v-if="review.type === 'trustpilot'"
                                                />
                                            </figure>
                                            <CheckBox
                                                class="w-5 h-5"
                                                :checked="reviewSelected.includes(review.id)"
                                                @click.prevent="toggleReview(review.id)"
                                            />
                                        </div>
                                    </div>

                                    <h3 class="text-lg font-semibold mt-4">
                                        {{ review.title }}
                                    </h3>
                                    <blockquote
                                        class="text-[rgb(var(--base-color-70))] reset mt-2"
                                    >
                                        <p
                                        >
                                            {{ review.description }}
                                        </p>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else>
                        <EmptyCase :message="emptyMessage" />
                    </div>
                    <div class="relative">
                        <div class="before:absolute before:top-[-64px] before:left-0 before:right-0 before:h-[64px] before:bg-[linear-gradient(180deg,rgba(255,255,255,0)_14.06%,#FFFFFF_100%)]"></div>
                        <Pagination
                            v-if="
                                reviews.meta && reviews.meta.total > filters.perPage
                            "
                            :class="'!px-0'"
                            :meta="reviews.meta"
                            :links="reviews.links"
                            @buttonClicked="paginationData"
                        ></Pagination>
                    </div>
                    <div class="sticky bottom-0 bg-white pb-4">
                        <div class="border-t border-base-20 pt-4">
                            <Button @click="handleAddReviews">Add Reviews</Button>
                        </div>
                    </div>
                </template>
            </Modal>
        </transition>
    </div>
</template>
