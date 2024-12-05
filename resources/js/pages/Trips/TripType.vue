<script setup lang="ts">
import {  ref } from "vue";
import { storeToRefs } from "pinia";
import Button from "@/components/Button.vue";
import Modal from "@/components/Modal.vue";
import CalendarPageSvg from "@/svgs/CalendarPageSvg.vue";
import CalendarSvg from "@/svgs/CalendarSvg.vue";
import { useTripStore } from "@/store/useTripStore";
import { useRouter } from "vue-router";
const router = useRouter();
const showTripType = ref(true);

const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);

function closeModal() {
    router.push({ name: "tour-listing" });
}
function createTrip() {
    showTripType.value = false;
}
</script>
<template>
    <div v-if="showTripType">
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
                title="Select Tour Type"
                @close-modal="closeModal"
            >
                <fieldset class="mt-6 flex  gap-4">
                    <span class="block relative  flex-1">
                        <input
                            id="tour_type_single"
                            name="tour_type"
                            class="opacity-0 w-full cursor-pointer h-full z-10 peer absolute"
                            type="radio"
                            value="single day"
                            v-model="generalTrip.type"
                        />
                        <label
                            class="block  px-5 pt-7 pb-9 peer-checked:shadow-[0px_1px_2px_0px_rgba(42,_133,_255,_0.05),_0px_0px_0px_4px_#DCEAFC]  text-center cursor-pointer peer-checked:border-primary-100 border border-base-30 rounded-lg"
                            for="tour_type_single"
                        >
                            <span
                                class="w-20 h-20 mx-auto  bg-primary-10 flex items-center justify-center rounded-full"
                            >
                                <CalendarSvg />
                            </span>
                            <span class="text-base-lg mt-6 block font-semibold"
                                >Activity/Single-Day</span
                            >
                            <p class="mt-2 text-center text-base-70 text-sm max-w-[290px] mx-auto leading-[1.7]">
                                For single-day tours or activities that don’t
                                require overnight accommodations. Perfect for day
                                trips, excursions, or single-event bookings.
                            </p>
                        </label>

                    </span>
                    <span class="block relative  flex-1">
                        <input
                            id="tour_type_multiple"
                            name="tour_type"
                            class="opacity-0 w-full h-full z-10 cursor-pointer peer absolute"
                            type="radio"
                            value="multi day"
                            v-model="generalTrip.type"
                        />
                        <label
                            class="block  px-5 pt-7 pb-9 h-full text-center cursor-pointer peer-checked:shadow-[0px_1px_2px_0px_rgba(42,_133,_255,_0.05),_0px_0px_0px_4px_#DCEAFC] peer-checked:border-primary-100 border border-base-30 rounded-lg"
                            for="tour_type_multiple"
                        >
                            <span
                                class="w-20 h-20 mx-auto bg-primary-10 flex items-center justify-center rounded-full"
                            >
                                <CalendarPageSvg />
                            </span>
                            <span class="text-base-lg mt-6 block font-semibold"
                                >Multiday Tour</span
                            >
                            <p class="mt-2 text-sm max-w-[290px] mx-auto leading-[1.7] text-center text-base-70">
                                For tours that span multiple days and include overnight stays or multiple destinations.
                            </p>
                        </label>

                    </span>
                
                </fieldset>
                
                <Button class="mt-6" @button-clicked="createTrip">Continue</Button>
            </Modal>
        </transition>
    </div>
</template>

<style scoped></style>
