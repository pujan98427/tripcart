<script setup>
import AppMenuItem from "@/layouts/aside/components/AppMenuItem.vue";
import ActivitiesSvg from "@/svgs/ActivitiesSvg.vue";
import AppearanceSvg from "@/svgs/AppearanceSvg.vue";
import BookingSvg from "@/svgs/BookingSvg.vue";
import DashboardSvg from "@/svgs/DashboardSvg.vue";
import NavigationSvg from "@/svgs/NavigationSvg.vue";
import DestinationSvg from "@/svgs/DestinationSvg.vue";
import IntegrationSvg from "@/svgs/IntegrationSvg.vue";
import MediaSvg from "@/svgs/MediaSvg.vue";
import GlobeSvg from "@/svgs/GlobeSvg.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import SiteSettingsSvg from "@/svgs/SiteSettingsSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import { shallowRef } from "vue";

const model = shallowRef([
    {
        items: [
            {
                label: "Dashboard",
                icon: DashboardSvg,
                to: "/dashboard",
                root: false,
            },
            {
                label: "Trip",
                icon: TripSvg,
                items: [
                    {
                        label: "All Trips",
                        icon: false,
                        to: "/trips",
                    },
                    {
                        label: "Add New",
                        icon: false,
                        to: "/trips/create",
                    },
                ],
            },
        ],
    },
    {
        items: [
            {
                label: "Destinations",
                icon: DestinationSvg,
                to: "/trip-destinations",
                root: false,
            },
            {
                label: "Activities",
                icon: ActivitiesSvg,
                to: "/trip-activities",
                root: false,
            },
        ],
    },
    {
        label: "",
        items: [
            {
                label: "Trip Settings",
                icon: SettingSvg,
                items: [
                    {
                        label: "SEO",
                        icon: false,
                        to: "/trip/settings/seo",
                    },
                    {
                        label: "Trip Info",
                        icon: false,
                        to: "/trip/settings/info",
                    },
                    {
                        label: "Difficulty Level",
                        icon: false,
                        to: "/trip/settings/difficulties",
                    },
                    {
                        label: "Pricing Category",
                        icon: false,
                        to: "/trip/settings/price-categories",
                    },
                    {
                        label: "Extra Services",
                        icon: false,
                        to: "/trip/settings/extra-services/index",
                    },
                ],
            },

            {
                label: "Booking",
                icon: BookingSvg,
                to: "/bookings",
            },
            {
                label: "Navigation",
                icon: NavigationSvg,
                to: "/navigations",
            },
            {
                label: "Trip Detail",
                icon: DashboardSvg,
                to: "/trip/trip-name",
            },
            {
                label: "Trip Listing",
                icon: DashboardSvg,
                to: "/trip/list",
            },
            {
                label: "Destination",
                icon: DashboardSvg,
                to: "/trip/destination",
            },
            {
                label: "Activities",
                icon: DashboardSvg,
                to: "/trip/activities",
            },
            {
                label: "Currency",
                icon: DashboardSvg,
                to: "/trip/currency",
            },
        ],
    },
    {
        label: "Admin Center",
        icon: DashboardSvg,
        items: [
            {
                label: "Integration",
                icon: IntegrationSvg,
                to: "/integration",
            },

            {
                label: "Appearance",
                icon: AppearanceSvg,
            },
            {
                label: "checkout",
                icon: AppearanceSvg,
                to: "/checkout",
            },
            {
                label: "Media",
                icon: MediaSvg,
                to: "/media",
            },
            {
                label: "Domain Settings",
                icon: GlobeSvg,
                to: "/domain-setting",
            },
        ],
    },
]);
</script>

<template>
    <div
        class="aside-overlay w-[282px] bg-white fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside class="d-menu min-w-[282px] w-[282px] bg-white fixed top-0 z-[9998]">
        <div class="h-screen overflow-y-auto small-scroll">
            <ul class="py-28 pb-10 d-menu-list mx-4">
                <template v-for="(item, i) in model" :key="item">
                    <app-menu-item
                        v-if="!item.separator"
                        :index="i"
                        :item="item"
                    ></app-menu-item>
                    <li v-if="item.separator" class="menu-separator"></li>
                </template>
            </ul>
        </div>
    </aside>
</template>
