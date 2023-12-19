<script setup lang="ts">
import { ref } from "vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import ItinerarySvg from "@/svgs/ItinerarySvg.vue";
import AddInsideCircleSvg from "@/svgs/AddInsideCircleSvg.vue";
import DollarSvg from "@/svgs/DollarSvg.vue";
import DateSvg from "@/svgs/DateSvg.vue";
import TripAsideItems from "./TripAsideItems.vue";
import FileCheckSvg from "@/svgs/FileCheckSvg.vue";
import GridSvg from "@/svgs/GridSvg.vue";
import GoBackButtton from "./GoBackButtton.vue";
const ActiveTab = ref(0);


const emits = defineEmits(["click","toggleControl"]);
function showProfileMenu(menu , index) {
    
    ActiveTab.value =  index;
    emits("click", menu);
    return ActiveTab;
}
console.log( ActiveTab.value);

const asideMenus = [
    {
        name: "General",
        icon: SettingSvg,
        event: "GeneralSetting",
        TripId: "trips_general",
    },
    {
        name: "Itinerary",
        icon: ItinerarySvg,
        event: "ItinerarySetting",
        TripId: "trips_itinerary",
    },

    {
        name: "Includes",
        icon: AddInsideCircleSvg,
        event: "IncludesSetting",
        
    },
    {
        name: "Price",
        icon: DollarSvg,
        event: "PriceSetting",
    },
    {
        name: "Date",
        icon: DateSvg,
        event: "DateSetting",
    },
    {
        name: "Trip Info",
        icon: TripSvg,
        event: "TripInfoSetting",
    },
    {
        name: "Map",
        icon: ItinerarySvg,
        event: "TripMapSetting",
    },
    {
        name: "FAQs",
        icon: FileCheckSvg,
        event: "TripFaqSetting",
       
    },
    {
        name: "Others",
        icon: GridSvg,
        event: "TripOthersSetting",
    },
];

</script>

<template>
    <GoBackButtton  class="mt-5 ml-8"/>
    <ul class="pt-[58px]">
        <template v-for="(menu, index) in asideMenus" :key="index">
            <TripAsideItems :label="menu.name"  :class="ActiveTab == index ? 'bg-white text-primary-100' : ''" @click="showProfileMenu(menu.event, index)">
                <component :is="menu.icon"></component>
            </TripAsideItems>
           
        </template>
    
    </ul>
</template>
