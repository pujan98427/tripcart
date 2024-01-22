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
    <div class="shadow-11" >

        <Header />
    </div>
    <div class="container-1320 mx-auto">
        <Breadcrumb class="mt-8 hidden lg:block  " />
        <div class="pt-10 pb-10 lg:pt-14 lg:pb-24 ">
            <h2 class="text-6xl text-center">Destinations</h2>
            <p class="text-center max-w-[864px] mx-auto mt-4">Welcome to the gateway of unforgettable journeys! Discover a curated selection of meticulously crafted tour packages designed to fulfill every traveler's wanderlust dreams.</p>
        </div>

    </div>
    <div class="container-1320 mx-auto">
        <div class="grid grid-cols-3 gap-5">
            <div class="relative group overflow-hidden" v-for="items in 12">
                <figure >
                    <img src="https://placehold.co/426x550" alt="" class="rounded-lg" >
                </figure>
                <div class="absolute bottom-0 text-center left-0 right-0  ">
                    <div class="pb-8 rounded-b-lg  pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]">
                        <div class=" group-hover:translate-y-0 translate-y-[64px] duration-300 transition-all ease-in-out">
                            <h3 class="text-2xl text-white"><a href="" class="hover:text-primary-100">Destinations</a> </h3>
                            <p class=" text-white mt-2 text-lg">2,117 tours</p>
                        </div>
                        <!-- <div class=" mt-4  absolute left-2/4 -translate-x-2/4  translate-y-[calc(100%_+_40px)] group-hover:left-auto group-hover:translate-x-0  group-hover:translate-y-0 group-hover:static  duration-300 transition-all ease-in-out">
                            <Button class="py-[7px] px-6">View All Tours</Button>
                        </div> -->
                         <div class="relative mt-4  translate-y-[97px]  opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out">
                            <Button class="py-[7px] px-6">View All Tours</Button>
                        </div> 
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>
