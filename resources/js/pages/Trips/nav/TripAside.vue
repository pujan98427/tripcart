<script setup lang="ts">
import { ref, computed } from 'vue';
import { storeToRefs } from "pinia";
import SettingSvg from '@/svgs/SettingSvg.vue';
import TripSvg from '@/svgs/TripSvg.vue';
import MapSvg from '@/svgs/MapSvg.vue';
import MarkerPinSvg from '@/svgs/MarkerPinSvg.vue';
import AddInsideCircleSvg from '@/svgs/AddInsideCircleSvg.vue';
import DollarSvg from '@/svgs/DollarSvg.vue';
import DateSvg from '@/svgs/DateSvg.vue';
import ShieldPlusSvg from '@/svgs/ShieldPlusSvg.vue';
import TripAsideItems from './TripAsideItems.vue';
import FileCheckSvg from '@/svgs/FileCheckSvg.vue';
import GridSvg from '@/svgs/GridSvg.vue';
import { useTripStore } from "@/store/useTripStore";
import BedSvg from '@/svgs/BedSvg.vue';
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);
interface PropsInterface {
    active: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    active: 'GeneralSetting'
});

const emits = defineEmits<{
    (event: 'click', menu: string): void;
    (event: 'toggleControl'): void
}>();

function showProfileMenu(menu: string, index: number) {
    emits('click', menu);
    return activeTab;
}

const asideMenus = [
    {
        name: 'General',
        icon: SettingSvg,
        event: 'GeneralSetting',
        TripId: 'trips_general',
    },
    {
        name: 'Itinerary',
        icon: MarkerPinSvg,
        event: 'ItinerarySetting',
        TripId: 'trips_itinerary',
    },

    {
        name: 'Includes',
        icon: AddInsideCircleSvg,
        event: 'IncludesSetting',

    },
    {
        name: 'Price',
        icon: DollarSvg,
        event: 'PriceSetting',
    },
    {
        name: 'Date',
        icon: DateSvg,
        event: 'DateSetting',
    },
    {
        name: 'Add-ons',
        icon: ShieldPlusSvg,
        event: 'ExtraService',
    },
    {
        name: 'Tour Info',
        icon: TripSvg,
        event: 'TripInfoSetting',
    },
    {
        name: 'Map',
        icon: MapSvg,
        event: 'TripMapSetting',
    },
    {
        name: 'FAQs',
        icon: FileCheckSvg,
        event: 'TripFaqSetting',

    },
    {
        name: 'Others',
        icon: GridSvg,
        event: 'TripOthersSetting',
    },

    {
        name: 'Accomodation',
        icon: BedSvg,
        event: 'TripRoomSetting',
    },
];

const activeTab = computed(() => {
    return asideMenus.findIndex((m) => m.event === props.active);
});

const menus = computed(() => {
    if (generalTrip.value?.type === 'single day') {
        return asideMenus.filter(item => item.name !== 'Accomodation');
    }
    return asideMenus;
});
</script>

<template>
        <ul >
            <template v-for="(menu, index) in menus" :key="index">
                <TripAsideItems
                    :label="menu.name" :class="activeTab == index ? ' text-primary-100 bg-primary-20' : ''"
                    @click="showProfileMenu(menu.event, index)">
                        <component :is="menu.icon"></component>
                </TripAsideItems>
            </template>
        </ul>
</template>
