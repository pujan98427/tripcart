<script setup lang="ts">
import { ref, onBeforeMount, computed, watch } from "vue";
import { storeToRefs } from "pinia";
import DashboardSvg from "@/svgs/DashboardSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import MapSvg from "@/svgs/MapSvg.vue";
import AddInsideCircleSvg from "@/svgs/AddInsideCircleSvg.vue";
import DollarSvg from "@/svgs/DollarSvg.vue";
import ShieldPlusSvg from "@/svgs/ShieldPlusSvg.vue";
import TripAsideItems from "./TripAsideItems.vue";
import FileCheckSvg from "@/svgs/FileCheckSvg.vue";
import GridSvg from "@/svgs/GridSvg.vue";
import ShieldCheckSvg from "@/svgs/ShieldCheckSvg.vue";
import { useTripStore } from "@/store/useTripStore";
import BedSvg from "@/svgs/BedSvg.vue";
import CalenderPlusSvg from "@/svgs/CalenderPlusSvg.vue";
import CustomBookingLinkSvg from "@/svgs/CustomBookingLinkSvg.vue";
import { getTourExtraTabs } from "@/services/trip";
import { useAuthStore } from "@/store/useAuthStore";
import { useFeatureStore } from "@/store/useFeatureStore";
const authStore = useAuthStore();
const featureStore = useFeatureStore();
import ReviewSvg from "@/svgs/ReviewSvg.vue";
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);

const props = withDefaults(
    defineProps<{
        active: string;
    }>(),
    {
        active: "GeneralSetting",
    },
);

const emits = defineEmits<{
    (event: "click", menu: string): void;
    (event: "toggleControl"): void;
}>();

function showProfileMenu(menu: string, index: number) {
    emits("click", menu);
    return activeTab;
}
const asideMenus = [
    {
        name: "General",
        icon: DashboardSvg,
        event: "GeneralSetting",
        TripId: "trips_general",
    },
    {
        name: "Itinerary",
        icon: TripSvg,
        event: "ItinerarySetting",
        TripId: "trips_itinerary",
    },

    {
        name: "Includes",
        icon: AddInsideCircleSvg,
        event: "IncludesSetting",
    },

    {
        name: "Tour Info",
        icon: TripSvg,
        event: "TripInfoSetting",
    },

    {
        name: "Price",
        icon: DollarSvg,
        event: "PriceSetting",
        type: "menu",
        divider: true,
    },
    {
        name: "Dates",
        icon: CalenderPlusSvg,
        event: "DateSetting",
        type: "menu",
    },

    {
        name: "Map",
        icon: MapSvg,
        event: "TripMapSetting",
        type: "menu",
        divider: true,
    },
    {
        name: "Reviews",
        icon: ReviewSvg,
        event: "TripReviewSetting",
        type: "menu",
    },
    {
        name: "FAQs",
        icon: FileCheckSvg,
        event: "TripFaqSetting",
        type: "menu",
    },
    {
        name: "Others",
        icon: GridSvg,
        event: "TripOthersSetting",
        type: "menu",
    },
    {
        name: "Tour Tabs",
        icon: GridSvg,
        event: "CustomTourSetting",
        type: "menu",
    },

    {
        name: "Add-ons",
        icon: ShieldPlusSvg,
        event: "ExtraService",
        type: "menu",
        divider: true,
        heading: "INCREASE REVENUE",
    },
    {
        name: "Accommodation",
        icon: BedSvg,
        event: "TripRoomSetting",
        type: "menu",
    },
    {
        name: "Travel Insurance",
        icon: ShieldCheckSvg,
        event: "TravelInsuranceSetting",
        type: "menu",
    },
    {
        name: "Booking Link",
        icon: CustomBookingLinkSvg,
        event: "CustomBookingLinkSetting",
        type: "menu",
        divider: true,
    },
];
const tourTabs = ref([]);
onBeforeMount(async () => {
    const response = await getTourExtraTabs();
    tourTabs.value = response?.data?.data ?? [];
    await featureStore.fetchFeatures();
});

const activeTab = computed(() => {
    return menus.value.findIndex((m) => m.event === props.active);
});

const menus = computed(() => {
    let menus = asideMenus;
    if (!authStore.user.plansAndUsages.booking_link) {
        menus = menus.filter((item) => item.name !== "Booking Link");
    }
    if (generalTrip.value?.type === "single day") {
        menus = menus.filter((item) => item.name !== "Accommodation");
    }

    // Filter out Travel Insurance by checking feature store
    if (!featureStore.enabledFeatures?.travel_insurance) {
        menus = menus.filter((item) => item.name !== "Travel Insurance");
    }

    const tourTabIndex = menus.findIndex((item) => item.name === "Tour Tabs");
    if (tourTabIndex !== -1) {
        const dynamicItems = tourTabs.value.map((info) => ({
            name: info.name,
            icon: GridSvg,
            event: `CustomTourSetting-${info.target_id}`,
            sectionTitle: `${info.target_id}`,
            type: "menu",
        }));
        const before = menus.slice(0, tourTabIndex);
        const after = menus.slice(tourTabIndex + 1);
        menus = [...before, ...dynamicItems, ...after];
    }
    return menus;
});
</script>

<template>
    <ul>
        <template v-for="(menu, index) in menus" :key="index">
            <li
                v-if="menu.divider"
                class="mt-3 mb-2 border-t mx-8 border-[#DCEAFC]"
            ></li>

            <li
                v-if="menu.heading"
                class="mx-8 font-semibold text-base-50 text-xs"
            >
                <span class="py-2 block">
                    {{ menu.heading }}
                </span>
            </li>
            <TripAsideItems
                :label="menu.name"
                :heading="menu.heading"
                :divider="menu.divider"
                :type="menu.type"
                :class="
                    activeTab == index
                        ? ' text-primary-100 bg-primary-20 menu-active'
                        : ''
                "
                @click="
                    !tripCheckerStack.draft_loading &&
                    !tripCheckerStack.save_loading &&
                    !tripCheckerStack.data_loading
                        ? showProfileMenu(menu.event, index)
                        : null
                "
            >
                <component :is="menu.icon"></component>
            </TripAsideItems>
        </template>
    </ul>
</template>
