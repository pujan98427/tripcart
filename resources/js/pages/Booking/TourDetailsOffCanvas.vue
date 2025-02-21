<script setup lang="ts">
import Offcanvas from "@/components/Offcanvas.vue";
import { UpcomingTour } from "@/services/booking/type";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import { Ref } from "vue";

interface PropsInterface {
    tour: UpcomingTour;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    tour: null,
});

const emits = defineEmits<{
    (e: "close"): void;
}>();
</script>

<template>
    <Offcanvas title="Tour Details" @close="emits('close')">
        <div class="px-4 my-4 space-y-3 bg-white">
            <div class="space-y-4 pb-4 border-b border-base-20">
                <span
                    v-if="tour.image_path"
                    class="w-full rounded-lg overflow-hidden"
                >
                    <img
                        class="w-full rounded-lg object-cover h-[236px]"
                        :src="tour.image_path"
                    />
                </span>
                <span v-else class="w-full block rounded-lg overflow-hidden">
                    <PlaceholderSvg class="w-full h-[236px] bg-[#E9E9E9]" />
                </span>
                <router-link
                    :to="`#`"
                    class="block text-lg text-base-100 leading-7 font-semibold hover:text-primary-100"
                >
                    {{ tour.tour_title }}
                </router-link>
            </div>
            <div
                class="grid grid-cols-2 gap-y-3 text-sm leading-6 pb-4 border-b border-base-20"
            >
                <template v-if="(tour.duration_type == 'multi day' && tour.duration) || (tour.duration_type=='single day' && (tour.hours || tour.minutes))">
                    <span class="text-base-70 mr-8">Duration:</span>
                    <span class="text-base-100 font-semibold">
                        <span v-if="tour.duration_type === 'single day'">
                            <template v-if="tour.hours || tour.minutes">
                                {{ tour.hours ?? 0 }} Hours,
                                {{ tour.minutes ?? 0 }} Minutes
                            </template>
                        </span>
                        <span v-else> {{ tour.duration }} Day(s) </span>
                    </span>
                </template>

                <span class="text-base-70 mr-8">Starts on:</span>
                <span class="text-base-100 font-semibold">
                    <!-- Kathmandu, Nepal<br /> -->
                    {{ tour.starts_at }}</span
                >

                <span class="text-base-70 mr-8">Ends on:</span>
                <span class="text-base-100 font-semibold">
                    <!-- Kathmandu, Nepal<br /> -->
                    {{ tour.ends_at }}</span
                >

                <template v-if="tour.date['time']">
                    <span class="text-base-70 mr-8">Departure Time:</span>
                    <span class="text-base-100 font-semibold">
                        {{ tour.date["time"] }}</span
                    >
                </template>

                <span class="text-base-70 mr-8">No. of Travellers:</span>
                <span class="text-base-100 font-semibold">{{
                    tour.total_travellers
                }}</span>
            </div>
            <div class="space-y-3">
                <h4>Traveller(s) Details:</h4>
                <div
                    class="flex items-center justify-between"
                    v-for="(traveller, index) in tour.travellers"
                    :key="index"
                >
                    <div class="space-x-2">
                        <span class="text-sm">{{
                            traveller.lead_traveller?.full_name
                        }}</span>
                        <span
                            v-if="traveller.travellers_count > 1"
                            class="text-xs font-medium py-0.5 px-3 rounded-[60px] border border-base-30 shadow-1"
                            >{{ traveller.travellers_count }} Traveller(s)</span
                        >
                    </div>
                    <router-link
                        target="_blank"
                        :to="{
                            name: 'single-booking-report',
                            params: {
                                slug: traveller.booking_id,
                            },
                        }"
                        class="text-sm text-primary-100 font-medium underline underline-offset-2 hover:underline-offset-4"
                    >
                        Details
                    </router-link>
                </div>
            </div>
            <div
                class="flex items-center justify-between px-3 py-2 rounded bg-primary-10 font-semibold"
            >
                <span class="text-base"> Total: </span>
                <span class="text-xl">
                    {{ tour.currency }}{{ tour.total_amount }}
                </span>
            </div>
        </div>
    </Offcanvas>
</template>
