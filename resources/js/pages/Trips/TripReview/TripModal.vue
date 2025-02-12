<script setup lang="ts">
import Modal from "@/components/Modal.vue";
import SearchField from "@/components/SearchField.vue";
import SelectField from "@/components/SelectField.vue";
import ReviewList from "@/pages/Trips/TripReview/ReviewList.vue";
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

const props = defineProps({
    show: {
        type: Boolean,
        required: true,
    },
});

const selectedPlatform = ref({
    value_type: "select_platform",
    status: "active",
});

const selectedScore = ref({
    value_type: "select_score",
    status: "active",
});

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

const emit = defineEmits(["close"]);
const handleClose = () => {
    emit("close");
};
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
                :overflow-true="'overflow-y-hidden'"
                :max-width="'max-w-[920px]'"
                :title="'Select Reviews to Display'"
                @close-modal="handleClose"
            >
                <!-- filter -->
                <div class="pt-4 mt-4 mb-10 border-t border-base-20">
                    <form class="flex gap-5">
                        <fieldset class="flex-1">
                            <label
                                class="text-sm block text-base-100 font-medium"
                                >Search Reviews</label
                            >
                            <SearchField class="mt-2 !w-full" />
                        </fieldset>
                        <fieldset class="grow max-w-[256px]">
                            <label
                                class="text-sm block text-base-100 font-medium"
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
                                v-model="selectedPlatform"
                                valueKey="value"
                                nameKey="label"
                                class="mt-2 font-medium"
                                listClass="font-medium"
                            />
                        </fieldset>
                        <fieldset class="grow max-w-[256px]">
                            <label
                                class="text-sm block text-base-100 font-medium"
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
                                v-model="selectedScore"
                                valueKey="value"
                                nameKey="label"
                                class="mt-2 font-medium"
                                listClass="font-medium"
                            />
                        </fieldset>
                    </form>
                </div>
                <ReviewList :testimonials="testimonials" />
            </Modal>
        </transition>
    </div>
</template>
