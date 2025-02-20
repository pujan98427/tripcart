<script setup lang="ts">
import { onMounted, onUnmounted, ref, watch } from "vue";
import Button from "@/components/Button.vue";
import CarbonReviewSvg from "@/svgs/CarbonReviewSvg.vue";
import CarbonReview2Svg from "@/svgs/CarbonReview2Svg.vue";
import TableLoader from "@/components/TableLoader.vue";
import SearchField from "@/components/SearchField.vue";
import SelectField from "@/components/SelectField.vue";
import Pagination from "@/components/Pagination.vue";
import StarSvg from "@/svgs/StarSvg.vue";
import ChevronFatDownSvg from "@/svgs/ChevronFatDownSvg.vue";
import TripAdvisorFullSvg from "@/svgs/TripAdvisorFullSvg.vue";
import TrustPilotFullSvg from "@/svgs/TrustPilotFullSvg.vue";
import GoogleFullSvg from "@/svgs/GoogleFullSvg.vue";
import { fetchBasicTours } from "@/services/trip";
import { fetchPlatformReviews, storeTripsByReviewId, disableReview, syncPlatformReviews } from "@/services/review";
import { formToJSON } from "axios";
import { useDebounceFn } from "@vueuse/core";
import EmptyCase from "@/components/EmptyCase.vue";
import TripadvisorRating from "./components/TripadvisorRating.vue";
import TrustpilotRating from "./components/TrustpilotRating.vue";
import GoogleRating from "./components/GoogleRating.vue";
import { createToaster } from "@/toast";
import SwitchToggle from "@/components/SwitchToggle.vue";
// import TripadvisorFullSvg from '@/components/svgs/TripadvisorFullSvg.vue';
const showDropdown = ref<number | null>(null); 
const toast = createToaster();
const isLoading = ref(false);
interface Reviews {
    data: any[];
    meta: {
        total: number;
        average_rating: number;
    };
}
const loading = ref(true);
const fetchTours = async () => {
    tripList.value = [];
    try {
        const response = await fetchBasicTours();
        if(response.status){
            tripList.value = response.data.data;
        }
    } catch (error) {
        tripList.value = [];
    }
};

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
    sort_by: null,
    sort_order: null,
    page: null,
    perPage: 20,
});

const tripList = ref([]);
// Close dropdown when clicking outside
const toggleDropdown = async (index: number) => {
    //search the review by id
    if (showDropdown.value === index) {
        const review = reviews.value.data.find((review) => review.id === index);
        const response = await storeTripsByReviewId({
            selected_trips: review.selectedTours,
            rating_review_id: review.id
        });
        showDropdown.value = null;
    } else {
        showDropdown.value = index;

        setTimeout(() => {
            document.addEventListener("click", closeDropdown);
        });
    }
};
const closeDropdown = async (event: Event) => {
    const target = event.target as HTMLElement;
    if (!target.closest(".destinationInput ") && !target.closest(".toursDropdown")) {
        const review = reviews.value.data.find((review) => review.id === showDropdown.value);
        const response = await storeTripsByReviewId({
            selected_trips: review.selectedTours,
            rating_review_id: review.id
        });
        showDropdown.value = null;
        toast.success("Saved");
        document.removeEventListener("click", closeDropdown);
    }
};
const selectedPlatfrom = ref({
    value_type: "select_platform",
    status: "active",
});
onUnmounted(() => {
    document.removeEventListener("click", closeDropdown);
});
onMounted(() => {
    fetchTours();
    fetchReviews();
});

watch(
    filters,
    () => {
        if(filters.value.search_review){
            filters.value.page = 1;
        }
        isLoading.value = true
        debounceFn();
    },
    {
        deep: true,
    },
);

const debounceFn = useDebounceFn(async () => {
    try {
        await fetchReviews();
    } finally {
        isLoading.value = false; // Reset loading state after fetch completes
    }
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
const sortedTripList = (selectedTours, trips) => {
    return [...trips].sort((a, b) => {
        const aSelected = selectedTours.includes(a.slug);
        const bSelected = selectedTours.includes(b.slug);
        if (aSelected === bSelected) return 0;
        return aSelected ? -1 : 1;
    });
};

const disableRatingReview = async (reviewSlug) => {
    const response = await disableReview(reviewSlug);
    if (response.status) {
        reviews.value.data.find((review) => review.slug === reviewSlug).disable_review = true;
    }
}

const syncReviews = async () => {
    try {
        loading.value = true;
        const response = await syncPlatformReviews();
        if (response.status) {
            toast.success("Sync in progress");
            await fetchReviews();
        }
    } catch (error) {
        console.log(error);
        
    } finally {
        loading.value = false;
    }
};
</script>
<template>
    <div class="">
        <div class="mb-4 flex justify-end">
            <Button
                @click="syncReviews"
                class="inline-flex items-center gap-2"
                :loading="syncLoading"
            >
                <svg 
                    class="w-4 h-4"
                    xmlns="http://www.w3.org/2000/svg" 
                    fill="none" 
                    viewBox="0 0 24 24" 
                    stroke="currentColor"
                >
                    <path 
                        stroke-linecap="round" 
                        stroke-linejoin="round" 
                        stroke-width="2" 
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" 
                    />
                </svg>
                Sync Reviews
            </Button>
        </div>
        <div
            class="border flex divide-x-[1px] divide-solid divide-base-20 border-base-20 rounded-lg"
        >
            <div class="flex justify-between grow p-4">
                <div class="">
                    <label class="text-sm block text-base-100 font-medium"
                        >Average Score</label
                    >
                    <strong class="text-2xl block mt-2 font-bold">{{ reviews.meta.average_rating }}</strong>
                </div>
                <div
                    class="bg-primary-100/[0.08] text-primary-100 w-12 rounded-full flex items-center justify-center h-12"
                >
                    <CarbonReviewSvg />
                </div>
            </div>
            <div class="flex justify-between grow p-4">
                <div class="">
                    <label class="text-sm block text-base-100 font-medium"
                        >Total Reviews</label
                    >
                    <strong class="text-2xl block mt-2 font-bold">{{ reviews.meta.total }}</strong>
                </div>
                <div
                    class="bg-alert-error/[0.08] text-alert-error w-12 rounded-full flex items-center justify-center h-12"
                >
                    <CarbonReview2Svg />
                </div>
            </div>
        </div>

        <!-- filter -->
        <div class="mt-5">
            <form class="flex gap-5">
                <fieldset class="flex-1">
                    <label class="text-sm block text-base-100 font-medium"
                        >Search Reviews</label
                    >
                    <SearchField class="mt-2 !w-full" v-model="filters.search_review"/>
                </fieldset>
                <fieldset class="grow max-w-[256px]">
                    <label class="text-sm block text-base-100 font-medium"
                        >Choose Platform</label
                    >
                    <SelectField
                        :lists="[
                            {
                                value: null,
                                label: 'All Platforms',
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
                <fieldset class="grow max-w-[256px]">
                    <label class="text-sm block text-base-100 font-medium"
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
        <div class="-mt-6" v-if="loading || isLoading">
            <TableLoader />
        </div>

        <div class="mt-8" v-else>
            <div class="space-y-5 gap-6" v-if="reviews.data && reviews.data.length > 0">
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
                            <div class=" flex items-center gap-4 justify-end flex-1">
                                <div class="  relative">
                                    <button
                                        class="w-full border  px-4 py-3 flex items-center border-base-30 destinationInput rounded text-left customFocus pr-8"
                                        type="button"
                                        @click="toggleDropdown(review.id)"
                                    >
                                        <p class="text-base-70 text-sm inline-flex items-center gap-2 font-semibold">
                                            <span class="" :class="review.selectedTours && review.selectedTours.length > 0 ? 'text-alert-yellow' : 'text-base-50'">
                                                <StarSvg />
                                            </span>
                                            Add To Tours
                                        </p>
                                        <span
                                            :class="
                                                showDropdown
                                                    ? '[transform:rotate(180deg)_scale(0.75)] '
                                                    : '[transform:rotate(0deg)_scale(0.75)] '
                                            "
                                            class="absolute transition-all duration-300  ease-in-out right-[14px] inline-block top-[18px] text-base-50"
                                        >
                                            <ChevronFatDownSvg />
                                        </span>
                                    </button>
                                    <transition
                                        enter-active-class="transition ease-out duration-100"
                                        enter-from-class="transform opacity-0 scale-95"
                                        enter-to-class="transform opacity-100 scale-100"
                                        leave-active-class="transition ease-in duration-75"
                                        leave-from-class="transform opacity-100 scale-100"
                                        leave-to-class="transform opacity-0 scale-95"
                                    >
                                        <div
                                           v-if="showDropdown === review.id"
                                            class="overflow-y-auto toursDropdown max-w-[480px]  overflow-x-hidden shadow-[0px_3px_6px_0px_rgba(0,_0,_0,_.15)] select-dropdown small-scroll absolute top-full right-0 max-h-[332px] bg-white mt-1 w-max rounded-lg z-[9998]"
                                        >
                                            <div v-for="(trip, index) in sortedTripList(review.selectedTours, tripList)" :key="index" class="">
                                                <label
                                                    class="flex items-center p-4 hover:bg-gray-50 rounded-t-lg cursor-pointer"
                                                    :for="trip.slug"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            :id="trip.slug"
                                                            v-model="review.selectedTours"
                                                            :value="trip.slug"
                                                            class="hidden simple-checkbox2"
                                                            type="checkbox"
                                                        />
                                                        <span
                                                            :for="trip.slug"
                                                            class="rounded-[3px] border border-base-30 w-4 h-4 cursor-pointer checkbox-toggle"
                                                        ></span>
                                                    </span>
                                                    <span
                                                        :for="trip.slug"
                                                        class="text-base-100 line-clamp-1 ml-2 text-sm cursor-pointer font-medium checkbox-toggle"
                                                    >
                                                        {{ trip.name }}
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    </transition>
                                </div>
                                <figure class="inline-block max-w-[110px] " :class="review.type === 'google' ? 'max-w-[80px]' : 'max-w-[110px]'">
                                    <TripAdvisorFullSvg class="w-full" v-if="review.type === 'tripadvisor'" />
                                    <GoogleFullSvg class="w-full" v-if="review.type === 'google'" />
                                    <TrustPilotFullSvg class="w-full" v-if="review.type === 'trustpilot'" />
                                </figure>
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
                        <div class="flex items-center gap-2 mt-4 border-t border-base-20 pt-4">
                            <SwitchToggle :model-value="review.disable_review" @update:model-value="disableRatingReview(review.id)"/>
                            <span class="text-sm text-base-70">Hide Review</span>
                        </div>
                    </div>
                </div>
            </div>
            <EmptyCase
                v-else
                :title="emptyMessage.title"
            >
            </EmptyCase>
        </div>
    </div>
    <Pagination
        v-if="
            reviews.meta && reviews.meta.total > filters.perPage
        "
        :meta="reviews.meta"
        :class="'pb-0'"
        :links="reviews.links"
        @buttonClicked="paginationData"
    ></Pagination>
</template>
