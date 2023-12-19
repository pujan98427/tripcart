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
const ProfileControl  = ref(true)
const emits = defineEmits(["click","toggleControl"]);
function showProfileMenu(menu) {
    emits("click", menu);
}

const asideMenus = [
    {
        name: "General",
        icon: SettingSvg,
        event: "GeneralSetting",
        cpId: "trips_general",
    },
    {
        name: "Itinerary",
        icon: ItinerarySvg,
        event: "ItinerarySetting",
        cpId: "trips_itinerary",
    },

    {
        name: "Includes",
        icon: AddInsideCircleSvg,
        event: "IncludesSetting",
        cpId: "trips_includes",
    },
    {
        name: "Price",
        icon: DollarSvg,
        event: "PriceSetting",
        cpId: "trip_price",
    },
    {
        name: "Date",
        icon: DateSvg,
        event: "DateSetting",
        cpId: "trip_date",
    },
    {
        name: "Trip Info",
        icon: TripSvg,
        event: "TripInfoSetting",
        cpId: "trip_Info",
    },
    {
        name: "Map",
        icon: ItinerarySvg,
        event: "TripMapSetting",
        cpId: "trip_Map",
    },
    {
        name: "FAQs",
        icon: FileCheckSvg,
        event: "TripFaqSetting",
        cpId: "trip_Faq",
    },
    {
        name: "Others",
        icon: GridSvg,
        event: "TripOthersSetting",
        cpId: "trip_Others",
    },
];

</script>

<template>
    <GoBackButtton  class="mt-5 ml-8"/>
    <ul class="pt-[58px]">
        <template v-for="(menu, index) in asideMenus" :key="index">
            <TripAsideItems :label="menu.name" :scrollLink="menu.cpId" @click="showProfileMenu(menu.event)">
                <component :is="menu.icon"></component>
            </TripAsideItems>
           
        </template>
    
    </ul>
</template>
