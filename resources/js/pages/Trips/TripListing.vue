<script setup >
import { ref } from "vue";
import Breadcrumb from "./frontend/component/Breadcrumb.vue";
import Pagination from "@/components/Pagination.vue";
import TripFilter from "./frontend/component/TripFilter.vue";
import Header from "./frontend/component/Header.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import StarSvg from "@/svgs/StarSvg.vue";
import FilterSvg from "@/svgs/FilterSvg.vue";
import CheckedSmallSvg from "@/svgs/CheckedSmallSvg.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
const chooseXtraServices = ref([
    {
        label: "latest",
    },
    {
        label: "Most Reviewed",
    },
    {
        label: "Departure Dates",
    },
    {
        label: "Low to High",
    },
    {
        label: "High to Low",
    },
    {
        label: "A - Z",
    },
    {
        label: "Z - A",
    },
]);
const paginationDummyLinks = ref([1, 2]);
</script>
<template>
    <div class="border-b border-base-30">
        <Header class="" />
    </div>
    <div class="">
        <div class="container-1320 mx-auto">
            <Breadcrumb class="mt-8 hidden lg:block " />
        </div>
        <div class="lg:max-w-[1352px] lg:px-4 lg:mx-auto">
            <div class="mt-6  flex flex-col lg:flex-row gap-10 ">
                <div class="flex-[0_0_313px] hidden lg:block ">
                    <TripFilter />
                </div>
                <div class="">
                    <div class="max-[1024px]:px-4 ">

                        <div class="flex items-center justify-between">
                            <h1 class="text-5xl">Discover the Hidden Gems</h1>
                            <v-select
class="w-full hidden lg:block max-w-[260px]" :options="chooseXtraServices" clearable
                                select-on-tab placeholder="Sort (Popularity)">
                                <template #no-options>
                                    <span></span>
                                </template>
                            </v-select>
                        </div>
                        <p class="mt-4">Welcome to the gateway of unforgettable journeys! Discover a curated selection of
                            meticulously crafted tour packages designed to fulfill every traveler's wanderlust dreams. Browse
                            through our collection of tour packages and embark on an adventure of a lifetime. Let Travel Engine
                            be your companion in crafting remarkable travel experiences... Read More.</p>
                        <div class="border-b border-base-20 mt-6"></div>
                        <div class="flex gap-4 lg:hidden items-center justify-between py-4">
                            <ButtonOutline class="py-[7px] gap-2 inline-flex  px-6  text-sm">
                                <span>
                                    <FilterSvg />
                                </span>Filter
                            </ButtonOutline>
                            <v-select
class="w-full  max-w-[260px]" :options="chooseXtraServices" clearable select-on-tab
                                placeholder="Sort (Popularity)">
                            </v-select>
                        </div>
                    </div>
                    <div class="max-[1024px]:bg-primary-10 max-[1024px]:px-5 max-[1024px]:py-4">
                        <p class="text-center lg:text-left lg: mt-6 mt-4 ">480 trips found</p>
                        <div class="mt-4 space-y-6 shadow-2  bg-white py-6 rounded-3xl ">
                            <div v-for="items in 3" class="bg-white">
                                <div class="px-6 ">
                                    <div class="flex md:flex-row flex-col gap-6">
                                        <figure class="relative z-10">
                                            <img class="rounded-2xl " src="https://placehold.co/321x250" alt="">

                                            <span
                                                class="bg-[#FF754C] absolute top-5 font-semibold -left-1  text-white text-center text-sm inline-block max-w-[79px] px-2 py-1 rounded-r-lg rounded-bl-lg before:content-[''] before:-top-[7px] before:left-0 before:absolute before:-z-[1] before:block before:border-[5px] before:rounded-full before:border-[#B44828] before:box-content">15%
                                                OFF TODAY</span>
                                        </figure>
                                        <div class="md:max-w-[340px]">
                                            <h3 class="text-3xl">Everest Base Camp Trek</h3>
                                            <div class="flex gap-2 items-center mt-2">
                                                <strong class="text-lg font-semibold">4.9</strong>
                                                <span class="inline-block text-[#FBB040]">
                                                    <StarSvg />
                                                </span>
                                                <span>(12 reviews)</span>
                                            </div>
                                            <p class="mt-2     ">Highly recommended Everest Base Camp Trek via Gokyo Ri - 12
                                                days...</p>
                                            <div class="space-y-2 mt-4">
                                                <div class="flex justify-between text-sm">
                                                    <strong class="font-semibold flex-[0_0_110px] ">Destination:</strong>
                                                    <span>Makalu Region, Nepal</span>
                                                </div>
                                                <div class="flex justify-between text-sm">
                                                    <strong class="font-semibold flex-[0_0_110px] ">Activities:</strong>
                                                    <span>Trekking, Historic Sites <button
                                                            class="text-primary-100 font-normal">+3
                                                            more</button> </span>
                                                </div>
                                                <div class="flex justify-between text-sm">
                                                    <strong class="font-semibold flex-[0_0_110px] ">Grade:</strong>
                                                    <span>Challenging </span>
                                                </div>
                                                <div class="flex justify-between text-sm">
                                                    <strong class="font-semibold flex-[0_0_110px] ">Age Range:</strong>
                                                    <span>16-60 years </span>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="">
                                            <div class="flex justify-between gap-8">
                                                <div class="  ">
                                                    <p>Price/day</p>
                                                    <strong class=" ">$106 </strong>
                                                    <p class="mt-2">Days</p>
                                                    <strong class="font-semibold">14</strong>
                                                </div>
                                                <div class="">
                                                    <p class="  ">From <del class="text-[#DE2D2D]">$1,175</del></p>
                                                    <strong class="text-2xl ">USD $1,116 </strong>
                                                    <p>You save $58</p>
                                                </div>
                                            </div>
                                            <Button class="mt-4 w-full py-2.5">View Details</Button>
                                            <div class="">
                                                <p class="text-sm mt-2">Next Departures</p>
                                                <ul class="list-none mt-1 text-sm">
                                                    <li v-for="items in 2" class=" flex items-center gap-1.5">
                                                        <span class="text-[#58C27D]">
                                                            <CheckedSmallSvg />
                                                        </span> 02 Jan (10 seats available)
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="border-dashed border-b border-base-30 mt-6"></div>
                            </div>
                        </div>
                        <div class="mt-8">
                            <Pagination
v-if="paginationDummyLinks[0] < paginationDummyLinks[1]
                                " :meta="paginationDummyLinks[0]" :links="paginationDummyLinks[1]" />
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <footer class="bg-base-70 text-white text-center py-6 mt-8 px-4">
            <p>Copyright © WP Travel Engine. All Rights Reserved.</p>
        </footer>
    </div></template>
