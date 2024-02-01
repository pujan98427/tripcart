<script setup >
import { ref } from 'vue';
import Accordion from '@/components/Accordion.vue'
import SwitchToggle from '@/components/SwitchToggle.vue';
const itineraryAccordion = ref([1, 2, 3, 4]);
const expandItinerary = ref(false);

</script>
<template>
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-5xl ">Trip Itinerary</h2>
        <div class="flex items-center gap-2">
            <span class="text-base-70 text-sm font-medium">Expand all</span>
            <SwitchToggle v-model="expandItinerary" />
        </div>
    </div>

    <div
        class="space-y-4  itineraryAccordion [&>*:not(:last-child)]:before:content-[''] [&>*:not(:last-child)]:before:absolute [&>*:not(:last-child)]:before:top-3 [&>*:not(:last-child)]:before:h-[calc(100%_+_10px)] [&>*:not(:last-child)]:before:border-l [&>*:not(:last-child)]:before:border-dashed [&>*:not(:last-child)]:before:border-base-30 [&>*:not(:last-child)]:before:w-[1px] [&>*:not(:last-child)]:before:left-6">
        <template v-for="(items, index) in itineraryAccordion" :key="index">
            
            <div class="pl-16 relative">
                <Accordion :is-active="expandItinerary">
                    <template #AccodionTitle>
                        <h3
                            class="relative"
                            :class="index === 0 || (index === itineraryAccordion.length - 1) ? 'location-icon' : ' before:h-3 before:w-3 before:rounded-full before:bg-base-30 before:-left-[46px] before:absolute before:top-1.5'"
                            >
                            Day 1: Kathmandu to Pokhara (By flight or Bus), the city of Lakes, adventures and
                            serenity.
                           
                        </h3>
                    </template>

                    <div class="mt-6 md:pr-8">
                        <div class="space-y-6">
                            <p>Arrive at Tribhuwan International Airport, Kathmandu, you are welcomed by the team and then
                                you
                                will
                                be transferred to your hotel. This trail goes through Ghorepani Poon Hill. Normally, the
                                trek
                                starts
                                like Pokhara to Nayapul and ends like Phedi to Pokhara. While early travel tended to be
                                slower,
                                more
                                dangerous, and more dominated by trade and migration, cultural and technological advances
                                over
                                many
                                years have tended to mean that travel has become easier and more accessible. The evolution
                                of
                                technology in such diverse fields as horse tack and bullet trains has contributed to this
                                trend.
                            </p>
                            <div>
                                <div class="relative">
                                    <div class="grid grid-cols-3 gap-2   ">
                                        <figure class=" relative hoverElementCenter   max-h-[150px] "
                                            @click="toggler = !toggler" v-for="items in 3">

                                            <img class="w-full h-full object-cover cursor-pointer rounded-2xl "
                                                srcset="https://fakeimg.pl/600x400 480w, https://fakeimg.pl/600x400 800w"
                                                sizes="(max-width: 600px) 480px,
                                            800px" src="https://fakeimg.pl/600x400" alt="Elva dressed as a fairy" />
                                            <span
                                                class="absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 bg-white hoveringElement w-16 h-16 rounded-full flex items-center justify-center opacity-0 visibility-0 z-[1]">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                                        stroke="currentcolor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </span>
                                        </figure>

                                    </div>
                                    <button
                                        class="absolute bottom-4 right-4  bg-white inline-flex text-base-100 items-center gap-1 text-sm rounded-2xl px-3 py-2 hover:text-white hover:bg-primary-100 "
                                        @click="toggler = !toggler">
                                        <span>
                                            +10
                                        </span>
                                        photos
                                    </button>
                                </div>
                            </div>
                            <div class="bg-[#F8F8F8] space-y-4  px-8 py-10 rounded-3xl  mt-6">
                                <div class="flex items-center gap-6">
                                    <span class="">
                                        <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.8335 18.6666C12.0468 18.6666 13.8335 16.88 13.8335 14.6666C13.8335 12.4533 12.0468 10.6666 9.8335 10.6666C7.62016 10.6666 5.8335 12.4533 5.8335 14.6666C5.8335 16.88 7.62016 18.6666 9.8335 18.6666ZM9.8335 13.3333C10.5668 13.3333 11.1668 13.9333 11.1668 14.6666C11.1668 15.4 10.5668 16 9.8335 16C9.10016 16 8.50016 15.4 8.50016 14.6666C8.50016 13.9333 9.10016 13.3333 9.8335 13.3333ZM25.8335 9.33329H15.1668V20H4.50016V6.66663H1.8335V26.6666H4.50016V22.6666H28.5002V26.6666H31.1668V14.6666C31.1668 11.72 28.7802 9.33329 25.8335 9.33329ZM28.5002 20H17.8335V12H25.8335C27.3002 12 28.5002 13.2 28.5002 14.6666V20Z"
                                                fill="#018BFF" />
                                        </svg>

                                    </span>
                                    <span>
                                        Overnight stay at Hotel Everest View
                                    </span>
                                </div>
                                <div class="flex items-center gap-6">
                                    <span class="">
                                        <svg width="33" height="32" viewBox="0 0 33 32" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M8.5 3C8.5 2.73478 8.39464 2.48043 8.20711 2.29289C8.01957 2.10536 7.76522 2 7.5 2C7.23478 2 6.98043 2.10536 6.79289 2.29289C6.60536 2.48043 6.5 2.73478 6.5 3V9C6.49976 10.1527 6.89778 11.27 7.62669 12.1629C8.3556 13.0558 9.37064 13.6695 10.5 13.9V29C10.5 29.2652 10.6054 29.5196 10.7929 29.7071C10.9804 29.8946 11.2348 30 11.5 30C11.7652 30 12.0196 29.8946 12.2071 29.7071C12.3946 29.5196 12.5 29.2652 12.5 29V13.9C13.6294 13.6695 14.6444 13.0558 15.3733 12.1629C16.1022 11.27 16.5002 10.1527 16.5 9V3C16.5 2.73478 16.3946 2.48043 16.2071 2.29289C16.0196 2.10536 15.7652 2 15.5 2C15.2348 2 14.9804 2.10536 14.7929 2.29289C14.6054 2.48043 14.5 2.73478 14.5 3V9C14.5003 9.62065 14.3081 10.2261 13.9499 10.733C13.5917 11.2398 13.0852 11.6231 12.5 11.83V3C12.5 2.73478 12.3946 2.48043 12.2071 2.29289C12.0196 2.10536 11.7652 2 11.5 2C11.2348 2 10.9804 2.10536 10.7929 2.29289C10.6054 2.48043 10.5 2.73478 10.5 3V11.83C9.91484 11.6231 9.40826 11.2398 9.05006 10.733C8.69186 10.2261 8.49967 9.62065 8.5 9V3ZM22.5 29V16H19.5C19.2348 16 18.9804 15.8946 18.7929 15.7071C18.6054 15.5196 18.5 15.2652 18.5 15V7C18.5 5.674 19.152 4.434 20.042 3.542C20.934 2.652 22.174 2 23.5 2C23.7652 2 24.0196 2.10536 24.2071 2.29289C24.3946 2.48043 24.5 2.73478 24.5 3V29C24.5 29.2652 24.3946 29.5196 24.2071 29.7071C24.0196 29.8946 23.7652 30 23.5 30C23.2348 30 22.9804 29.8946 22.7929 29.7071C22.6054 29.5196 22.5 29.2652 22.5 29Z"
                                                fill="#018BFF" />
                                        </svg>


                                    </span>
                                    <span>
                                        Included standard meals (breakfast + Lunch + Dinner)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </Accordion>
                <div class="border-b border-base-20 pt-4"></div>
        </div>

    </template>
</div>
</template>
<style lang="scss">
.itineraryAccordion .location-icon {
    &:after {
        @apply content-[''] absolute  top-1.5  lg:top-0.5 w-5 h-5 lg:w-6 lg:h-6 bg-center text-primary-100  bg-white  z-[1] -left-[49px] lg:-left-[51px];
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12 12.5C13.6569 12.5 15 11.1569 15 9.5C15 7.84315 13.6569 6.5 12 6.5C10.3431 6.5 9 7.84315 9 9.5C9 11.1569 10.3431 12.5 12 12.5Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M12 22C14 18 20 15.4183 20 10C20 5.58172 16.4183 2 12 2C7.58172 2 4 5.58172 4 10C4 15.4183 10 18 12 22Z' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        -webkit-mask-size:contain;
        mask-size:contain;
    }
   
}

.itineraryAccordion .location-icon {
    @apply before:content-[''] before:absolute before:top-0 lg:before:-top-2.5 before:w-8  before:h-8 lg:before:w-12 lg:before:h-12 before:bg-center before:bg-no-repeat before:rounded-full before:bg-primary-100 before:bg-contain before:z-[1] before:-left-[55px] lg:before:-left-[63px];
}
</style>

