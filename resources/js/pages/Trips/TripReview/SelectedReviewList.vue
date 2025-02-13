<script setup lang="ts">
import SwitchToggle from "@/components/SwitchToggle.vue";
import ReviewSingle from "./ReviewSingle.vue";
import Pagination from "@/components/Pagination.vue";

import { ref } from "vue";
type Platform = "tripadvisor" | "google" | "trustpilot";

interface Testimonial {
    title: string;
    description: string[];
    image: string;
    name: string;
    date: string;
    platform: Platform;
    selectedTours: any[];
}

interface FilterOption {
    value: string;
    label: string;
}

const filterOptions: FilterOption[] = [
    { value: "all", label: "All" },
    { value: "tripadvisor", label: "TripAdvisor" },
    { value: "google", label: "Google" },
    { value: "trustpilot", label: "Trustpilot" },
];
const testimonials = ref<Testimonial[]>([
    {
        title: "Easy and Stress-Free Vacation Planning",
        description: [
            "TripCart made our vacation planning so easy and stress-free. We found the best deals and had an amazing time! Highly recommend using TripCart for all your travel needs.",
        ],
        image: "https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
        name: "Emily Johnson",
        date: "July 15, 2023",
        platform: "tripadvisor",
        selectedTours: [],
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
        selectedTours: [],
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
        selectedTours: [],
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
        selectedTours: [],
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
        selectedTours: [],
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
        selectedTours: [],
    },
]);
</script>
<template>
    <div class="space-y-5">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[280px] inline-flex items-center gap-1.5">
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
            v-for="testimonial in testimonials"
            :key="testimonial.name"
            class="sm:inline-block sm:w-full"
        >
            <ReviewSingle
                :testimonial="testimonial"
                :selectable="false"
                :deletable="true"
            />
        </div>
        <Pagination class="!px-0" :meta="{}" :links="{}" />
    </div>
</template>
