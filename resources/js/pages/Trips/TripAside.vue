<script setup lang="ts">
import { ref } from "vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import ItinerarySvg from "@/svgs/ItinerarySvg.vue";
import AddInsideCircleSvg from "@/svgs/AddInsideCircleSvg.vue";
import DollarSvg from "@/svgs/DollarSvg.vue";
import DateSvg from "@/svgs/DateSvg.vue";
import TripAsideItems from "./TripAsideItems.vue";
const ProfileControl  = ref(true)
const emits = defineEmits(["click","toggleControl"]);
function showProfileMenu(menu) {
    emits("click", menu);
}

const asideMenus = [
    {
        name: "GeneralSetting",
        icon: SettingSvg,
        event: "GeneralSetting",
        cpId: "trips_general",
    },
    {
        name: "ItinerarySetting",
        icon: ItinerarySvg,
        event: "ItinerarySetting",
        cpId: "trips_itinerary",
    },

    {
        name: "IncludesSetting",
        icon: AddInsideCircleSvg,
        event: "IncludesSetting",
        cpId: "trips_includes",
    },
    {
        name: "PriceSetting",
        icon: DollarSvg,
        event: "PriceSetting",
        cpId: "trip_price",
    },
    {
        name: "DateSetting",
        icon: DateSvg,
        event: "DateSetting",
        cpId: "trip_date",
    },
];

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
