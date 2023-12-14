<script setup lang="ts">

import SettingSvg from "@/svgs/SettingSvg.vue";
import ItinerarySvg from "@/svgs/ItinerarySvg.vue";
import AddInsideCircleSvg from "@/svgs/AddInsideCircleSvg.vue";
import DollarSvg from "@/svgs/DollarSvg.vue";
import DateSvg from "@/svgs/DateSvg.vue";
import { ref } from "vue";
import TripAsideItems from "./TripAsideItems.vue";
const ProfileControl  = ref(true)
const emits = defineEmits(["click","toggleControl"]);
function showProfileMenu(menu) {
    emits("click", menu);
}

const asideMenus = [
    {
        name: "General",
        icon: SettingSvg,
        event: "general",
        cpId: "trips_general",
    },
    {
        name: "Itinerary",
        icon: ItinerarySvg,
        event: "Itinerary",
        cpId: "trips_itinerary",
    },

    {
        name: "Includes",
        icon: AddInsideCircleSvg,
        event: "Includes",
        cpId: "trips_includes",
    },
    {
        name: "Price",
        icon: DollarSvg,
        event: "price",
        cpId: "trip_price",
    },
    {
        name: "Date",
        icon: DateSvg,
        event: "date",
        cpId: "trip_date",
    },
];

const toggleControls = () => {
    return emits("toggleControl");
};
</script>

<template>
    <ul class="pt-[58px]">
        <template v-for="(menu, index) in asideMenus" :key="index">
            <TripAsideItems :label="menu.name" :scrollLink="menu.cpId" @click="showProfileMenu(menu.event)">
                <component :is="menu.icon"></component>
            </TripAsideItems>
            <div class="border-b border-light" v-if="index !== asideMenus.length - 1"></div>
        </template>
    
    </ul>
</template>
