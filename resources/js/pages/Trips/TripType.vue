<script setup lang="ts">
import Modal from "@/components/Modal.vue";
import CalendarPageSvg from "@/svgs/CalendarPageSvg.vue";
import CalendarSvg from "@/svgs/CalendarSvg.vue";
</script>
<template>
    <div>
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
                <fieldset class="mt-4 flex  gap-4">
                    <span class="block relative  flex-1">
                        <input
                            id="tour_type_single"
                            name="tour_type_single"
                            class="opacity-0 w-full h-full z-10 peer absolute"
                            type="radio"
                        />
                        <label
                            class="block  px-5 pt-7 pb-9 text-center cursor-pointer peer-checked:border-primary-100 border border-base-30 rounded-lg"
                            for="tour_type_single"
                        >
                            <span
                                class="w-20 h-20 mx-auto bg-primary-10 flex items-center justify-center rounded-full"
                            >
                                <CalendarSvg />
                            </span>
                            <span class="text-base-lg mt-6 block font-semibold"
                                >Activity/Single-Day</span
                            >
                            <p class="mt-2 text-center">
                                For single-day tours or activities that don’t
                                require overnight accommodations. Perfect for day
                                trips, excursions, or single-event bookings.
                            </p>
                        </label>

                    </span>
                    <span class="block relative  flex-1">
                        <input
                            id="tour_type_multiple"
                            name="tour_type_single"
                            class="opacity-0 w-full h-full z-10  peer absolute"
                            type="radio"
                        />
                        <label
                            class="block  px-5 pt-7 pb-9 text-center cursor-pointer  peer:border-primary-100 border border-base-30 rounded-lg"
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
                            <p class="mt-2 text-center">
                                For tours that span multiple days and include overnight stays or multiple destinations.
                            </p>
                        </label>

                    </span>
                
                </fieldset>
            </Modal>
        </transition>
    </div>
</template>

<style scoped></style>
