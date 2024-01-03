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
    <Header />
    <Gallery />
<div class="">
    
    <div class="container-1320 mx-auto">
        <Breadcrumb class="mt-8 hidden lg:block " />
        <div class="lg:mt-4 flex flex-col lg:flex-row gap-10 ">
            <div class="">
                <h1 class="text-6xl">Everest Base Camp Trek: See the Majestic Mt. Everest - 7 Days</h1>
                
                <div class="">
                    <div class="bg-base-10 border border-base-30 pt-6 px-6 pb-24 lg:px-8 lg:py-10 rounded-3xl flex flex-wrap gap-10 mt-8">
                        <div class="flex gap-3 flex-[1_0_30%]" v-for="items in 12">
                            <div>
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8.5 19.9158V22.1158C8.5 22.3958 8.5 22.5358 8.4455 22.6428C8.39757 22.7368 8.32108 22.8133 8.227 22.8613C8.12004 22.9158 7.98003 22.9158 7.7 22.9158H5.8C5.51997 22.9158 5.37996 22.9158 5.273 22.8613C5.17892 22.8133 5.10243 22.7368 5.0545 22.6428C5 22.5358 5 22.3958 5 22.1158V19.9158M19 19.9158V22.1158C19 22.3958 19 22.5358 18.9455 22.6428C18.8976 22.7368 18.8211 22.8133 18.727 22.8613C18.62 22.9158 18.48 22.9158 18.2 22.9158H16.3C16.02 22.9158 15.88 22.9158 15.773 22.8613C15.6789 22.8133 15.6024 22.7368 15.5545 22.6428C15.5 22.5358 15.5 22.3958 15.5 22.1158V19.9158M3 12.9158H21M3 6.41577H21M6.5 16.4158H8M16 16.4158H17.5M7.8 19.9158H16.2C17.8802 19.9158 18.7202 19.9158 19.362 19.5888C19.9265 19.3012 20.3854 18.8422 20.673 18.2777C21 17.636 21 16.7959 21 15.1158V7.71577C21 6.03561 21 5.19554 20.673 4.5538C20.3854 3.98931 19.9265 3.53037 19.362 3.24275C18.7202 2.91577 17.8802 2.91577 16.2 2.91577H7.8C6.11984 2.91577 5.27976 2.91577 4.63803 3.24275C4.07354 3.53037 3.6146 3.98931 3.32698 4.5538C3 5.19554 3 6.03561 3 7.71577V15.1158C3 16.7959 3 17.636 3.32698 18.2777C3.6146 18.8422 4.07354 19.3012 4.63803 19.5888C5.27976 19.9158 6.11984 19.9158 7.8 19.9158Z"
                                        stroke="#B9C0D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="">
                                <p class="text-base-50 text-sm">Transportation</p>
                                <p class="text-base-100 font-semibold mt-0.5">Bus, Airlines</p>
                            </div>

                        </div>
                    </div>
                    
                    <TripBookingWidget class="lg:hidden mt-6  "/>
                </div>
                <section id="tripNav" class=" mt-10 sticky top-0 bg-white scroll-mt-14 z-[9999]">
                    <TripDetailNav />
                </section>
                <section id="overview" class="mt-8">
                    <TripDetailOverview />
                </section>
                <section id="itinerary" class="mt-8">
                    <TripDetailItinerary />
                </section>
                <section id="includeExclude" class="mt-16">
                    <TripIncludeExclude />
                </section>
                <section id="availability" class="mt-16">
                    <DepartureAvailability />
                </section>
                <section id="map" class="mt-16">
                    <TripMap />
                </section>
                <section id="faq" class="mt-16">
                    <TripFaq />
                </section>
            </div>
            <div class="flex-[0_0_380px] hidden lg:block ">
                <TripBookingWidget />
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
