<script setup lang="ts">
import SwitchToggle from "@/components/SwitchToggle.vue";
import Pagination from "@/components/Pagination.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import TripadvisorRating from "@/pages/Reviews/components/TripadvisorRating.vue";
import TrustpilotRating from "@/pages/Reviews/components/TrustpilotRating.vue";
import GoogleRating from "@/pages/Reviews/components/GoogleRating.vue";
import TripAdvisorFullSvg from "@/svgs/TripAdvisorFullSvg.vue";
import TrustPilotFullSvg from "@/svgs/TrustPilotFullSvg.vue";
import GoogleFullSvg from "@/svgs/GoogleFullSvg.vue";
import { ref, watch } from "vue";

const props = defineProps({
    reviews: {
        type: Array,
        required: true,
    },
});

const filterOptions = ref([
    {
        value: "all",
        label: "All",
    },
    {
        value: "tripadvisor",
        label: "Tripadvisor",
    },
    {
        value: "google",
        label: "Google",
    },
    {
        value: "trustpilot",
        label: "Trustpilot",
    },
]);

//filter the reviews based on the selected platform
const filteredReviews = ref(props.reviews);

const handleFilterChange = (value: string) => {
    if (value === "all") {
        filteredReviews.value = props.reviews;
    } else {
        filteredReviews.value = props.reviews.filter((review) => review.type === value);
    }
};

const handleDeleteReview = (id: string) => {
    emit("deleteReview", id);
};
const emit = defineEmits(["deleteReview"]);
</script>
<template>
    <div class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg">
        <div class="space-y-5">
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="tablet-md:basis-[280px] inline-flex items-center gap-1.5">
                    <label class="text-sm font-semibold text-base-100">
                        Choose Platform
                    </label>
                </div>
                <div class="flex-1">
                    <div
                        class="flex items-center rounded border border-base-30 overflow-hidden w-fit"
                    >
                        <label
                            v-for="(option, index) in filterOptions"
                            :key="option.value"
                            class="cursor-pointer border-r border-base-30 last:border-r-0"
                        >
                            <input
                                type="radio"
                                :value="option.value"
                                name="upcoming-tours-filter"
                                :checked="index === 0"
                                class="sr-only peer"
                                @change.prevent="handleFilterChange(option.value)"
                            />
                            <span
                                class="flex items-center text-center py-1.5 px-3 leading-5 text-sm font-medium whitespace-nowrap text-base-70 bg-white peer-checked:bg-primary-100 peer-checked:text-white peer-hover:bg-primary-100 peer-hover:text-white peer-focus:ring-2 peer-focus-visible:ring-primary-100 transition-colors"
                            >
                                {{ option.label }}
                            </span>
                        </label>
                    </div>
                </div>
            </div>
            <div
                v-for="review in filteredReviews"
                :key="review.id"
                class="sm:inline-block sm:w-full"
            >
                <div
                    class="rounded-2xl border border-[rgb(var(--base-color-30))] p-6 bg-white"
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
                            <button
                                class="inline-block relative group text-[#E84B4B] hover:text-alert-red cursor-pointer"
                                @click="handleDeleteReview(review.id)"
                            >
                                <DeleteSvg />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                >
                                    <span
                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                    ></span>
                                    Delete
                                </span>
                            </button>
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
</template>
