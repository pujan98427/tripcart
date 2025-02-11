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
import { fetchPlatformReviews } from "@/services/review";
import { formToJSON } from "axios";
import { useDebounceFn } from "@vueuse/core";
import EmptyCase from "@/components/EmptyCase.vue";
// import TripadvisorFullSvg from '@/components/svgs/TripadvisorFullSvg.vue';
const showDropdown = ref<number | null>(null); 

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

const reviews = ref([]);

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
        reviews.value = [];
    }
    finally{
        loading.value = false;
        if (
            reviews.value.data.length < 1 &&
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
    perPage: null,
});

const selectedTours = ref([]);
const tripList = ref([]);
// Close dropdown when clicking outside
const toggleDropdown = (index: number) => {
    if (showDropdown.value === index) {
        showDropdown.value = null;
    } else {
        showDropdown.value = index;
        
        setTimeout(() => {
            document.addEventListener("click", closeDropdown);
        });
    }
};
const closeDropdown = (event: Event) => {
    const target = event.target as HTMLElement;
    if (!target.closest(".destinationInput ") && !target.closest(".toursDropdown")) {
        showDropdown.value = null;
        document.removeEventListener("click", closeDropdown);
    }
};
const selectedPlatfrom = ref({
    value_type: "select_platform",
    status: "active",
});
const testimonials = ref([
    {
        title: "Easy and Stress-Free Vacation Planning",
        description: [
            "TripCart made our vacation planning so easy and stress-free. We found the best deals and had an amazing time! Highly recommend using TripCart for all your travel needs.",
        ],
        image: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        name: "Emily Johnson",
        date: "July 15, 2023",
        platform: "tripadvisor",
        selectedTours: []
    },
    {
        title: "Discovering Hidden Gems", 
        description: [
            "Thanks to TripCart, we discovered hidden gems we would have never found on our own. The customer service was exceptional and very responsive.",
        ],
        image: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        name: "Michael Brown",
        date: "August 10, 2023",
        platform: "google",
        selectedTours: []
    },
    {
        title: "Spot-On Recommendations",
        description: [
            "TripCart's recommendations were spot on. We had the best vacation ever! The booking process was seamless and very user-friendly.",
        ],
        image: "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        name: "Sarah Wilson", 
        date: "September 5, 2023",
        platform: "trustpilot",
        selectedTours: []
    },
    {
        title: "Time and Money Saver",
        description: [
            "We saved so much money and time using TripCart. Everything was perfectly organized. Will definitely use TripCart again for our next trip.",
        ],
        image: "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        name: "David Lee",
        date: "October 20, 2023",
        platform: "tripadvisor",
        selectedTours: []
    },
    {
        title: "Unforgettable Travel Experience",
        description: [
            "TripCart provided us with an unforgettable travel experience. The itinerary was perfect. The app is very intuitive and easy to use.",
        ],
        image: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        name: "Laura Martinez",
        date: "November 12, 2023",
        platform: "google",
        selectedTours: []
    },
    {
        title: "Successful Family Trip",
        description: [
            "Our family trip was a huge success thanks to TripCart. Everything went smoothly. The travel tips and guides were very helpful.",
        ],
        image: "https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        name: "James Anderson",
        date: "December 1, 2023",
        platform: "trustpilot",
        selectedTours: []
    },
]);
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
        filters.value.page = 1;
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

</script>
<template>
    <div class="">
        <div
            class="border flex divide-x-[1px] divide-solid divide-base-20 border-base-20 rounded-lg"
        >
            <div class="flex justify-between grow p-4">
                <div class="">
                    <label class="text-sm block text-base-100 font-medium"
                        >Average Score</label
                    >
                    <strong class="text-2xl block mt-2 font-bold">4.8</strong>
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
                    <strong class="text-2xl block mt-2 font-bold">732</strong>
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
                                value: 'select_platform',
                                label: 'Select Platform',
                            },
                            {
                                value: 'google',
                                label: 'Google Reviews',
                            },
                            {
                                value: 'tripadvisor',
                                label: 'TripAdvisor Reviews',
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
                                value: 'all',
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
        <div class="-mt-6" v-if="loading">
            <TableLoader />
        </div>

        <div class="mt-8" v-else>
            <EmptyCase
                v-if="reviews.data?.length < 1 && !loading"
                :title="emptyMessage.title"
            >
            </EmptyCase>
            <div class="space-y-5 gap-6" v-else>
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
                                            <span
                                                class="whitespace-nowrap space-x-[2px]"
                                            >
                                                <span
                                                    v-for="i in 5"
                                                    :key="i"
                                                    class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
                                                ></span>
                                            </span>
                                            <span
                                                class="absolute top-0 left-0 space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                                style="
                                                    width: calc(4 / 5 * 100%);
                                                "
                                            >
                                                <span
                                                    v-for="i in 5"
                                                    :key="i"
                                                    class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"
                                                ></span>
                                            </span>
                                        </span>
                                        <div
                                            class="text-tc_sm inline-flex text-[rgb(var(--base-color-70))] pl-2"
                                        >
                                            {{ review.review_time }}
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
                                            <span class="" :class="review.trips && review.trips.length > 0 ? 'text-alert-yellow' : 'text-base-50'">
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
                                            class="overflow-y-auto toursDropdown max-w-[480px]  overflow-x-hidden shadow-[0px_3px_6px_0px_rgba(0,_0,_0,_.15)] select-dropdown small-scroll absolute top-full right-0 max-h-[332px] bg-white mt-1 w-max rounded-lg z-[9999]"
                                        >
                                            <div v-for="(trip, index) in tripList" :key="index" class="">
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
                    </div>
                </div>
            </div>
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
