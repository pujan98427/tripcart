<script setup >
import { ref } from "vue";
import Gallery from './frontend/component/Gallery.vue';
import Breadcrumb from './frontend/component/Breadcrumb.vue';
import TripDetailNav from "./frontend/component/TripDetailNav.vue";
import TripDetailOverview from "./frontend/component/TripDetailOverview.vue";
import TripDetailItinerary from "./frontend/component/TripDetailItinerary.vue";
import TripIncludeExclude from "./frontend/component/TripIncludeExclude.vue";
import DepartureAvailability from "./frontend/component/DepartureAvailability.vue";
import TripMap from "./frontend/component/TripMap.vue";
import TripFaq from "./frontend/component/TripFaq.vue";
import TripBookingWidget from "./frontend/component/TripBookingWidget.vue";
import Header from "./frontend/component/Header.vue";
import Button from '@/components/Button.vue'

</script>
<template>
    <div class="border-b border-base-30">
        <Header class=""/>
    </div>
<div class="">

    <div class="container-1320 mx-auto">
        <Breadcrumb class="mt-8 hidden lg:block " />
        <div class="lg:mt-6 flex flex-col lg:flex-row gap-10 ">
            <div class="flex-[0_0_313px] hidden lg:block ">
                <TripBookingWidget />
            </div>
            <div class="">
                <h1 class="text-5xl">Discover the Hidden Gems</h1>
                <p class="mt-4">Welcome to the gateway of unforgettable journeys! Discover a curated selection of meticulously crafted tour packages designed to fulfill every traveler's wanderlust dreams. Browse through our collection of tour packages and embark on an adventure of a lifetime. Let Travel Engine be your companion in crafting remarkable travel experiences... Read More.</p>
                <div class="border-b border-base-20 my-6"></div>
                <span>480 trips found</span>

                <div class="shadow-7 rounded-2xl border border-base-30">
                    <div class="flex gap-6">
                        <figure>
                            <img class="rounded-2xl" src="https://placehold.co/321x250" alt="">
                        </figure>
                        <div class="">
                            <h3 class="">Everest Base Camp Trek</h3>
                            <p>Highly recommended Everest Base Camp Trek via Gokyo Ri - 12 days...</p>
                            <div class="space-y-2">
                                <div class="flex text-sm">
                                    <strong class="font-semibold flex-[0_0_110px] ">Destination:</strong>
                                    <span>Makalu Region, Nepal</span>
                                </div>
                                <div class="flex text-sm">
                                    <strong class="font-semibold flex-[0_0_110px] ">Activities:</strong>
                                    <span>Trekking, Historic Sites <button class="text-primary-100 font-normal">+3 more</button> </span>
                                </div>
                                <div class="flex text-sm">
                                    <strong class="font-semibold flex-[0_0_110px] ">Grade:</strong>
                                    <span>Challenging </span>
                                </div>
                                <div class="flex text-sm">
                                    <strong class="font-semibold flex-[0_0_110px] ">Age Range:</strong>
                                    <span>16-60 years </span>
                                </div>
                            
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>

    </div>
    <div class="border-base-30 lg:hidden border rounded-tl-[32px] rounded-tr-[32px]  sticky bottom-0 w-full shadow-7 z-[9999] bg-white">
        <div class="flex py-4 px-5 items-center justify-between ">
            <div class="">
                <span class="text-sm font-semibold mb-1"> From <del class="text-base-40">US$3000</del></span>
                <strong class="text-xl block">US$ 2,700</strong>
            </div>
            <div class="">
                <Button class="rounded-lg py-2.5 px-4 z-[9999]  ">Choose Your Date</Button>
            </div>

        </div>
    </div>
</div>


</template>
