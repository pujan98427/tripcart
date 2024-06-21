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
import BuilderSvg from "@/svgs/BuilderSvg.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import PinSvg from "@/svgs/PinSvg.vue";
import { shallowRef } from "vue";
import FileCheckSvg from "@/svgs/FileCheckSvg.vue";
import PuzzlePieceSvg from "@/svgs/PuzzlePieceSvg.vue";

const model = shallowRef([
    {
        items: [
            {
                label: "Dashboard",
                icon: DashboardSvg,
                to: "/dashboard",
                root: false,
                permission: "travel_admin | travel_agent",
            },
            {
                label: "Tour",
                icon: TripSvg,
                permission: "travel_admin | manage_tours",
                items: [
                    {
                        label: "All Tours",
                        icon: false,
                        to: "/tours",
                    },
                    {
                        label: "Add New",
                        icon: false,
                        to: "/tours/create",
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
                to: "/destinations",
                root: false,
                permission: "travel_admin | travel_agent"
            },
            {
                label: "Activities",
                icon: ActivitiesSvg,
                to: "/activities",
                root: false,
                permission: "travel_admin | travel_agent"
            },
        ],
    },
    {
        label: "",
        items: [
            {
                label: "Tour Settings",
                icon: SettingSvg,
                permission: "travel_admin | manage_tours",
                items: [
                    {
                        label: "SEO",
                        icon: false,
                        to: "/trip/settings/seo",
                    },
                    {
                        label: "Tour Info",
                        icon: false,
                        to: "/tour/settings/info",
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
                        label: "Add-ons",
                        icon: false,
                        to: "/trip/settings/extra-services/index",
                    },
                    {
                        label: "Notifications",
                        icon: false,
                        to: "/trip/settings/notifications",
                    },
                    {
                        label: "Miscellaneous",
                        icon: false,
                        to: "/trip/settings/miscellaneous",
                    },
                ],
            },

            {
                label: "Booking",
                icon: BookingSvg,
                to: "/bookings",
                permission: "travel_admin | travel_agent"
            },
            {
                label: "Navigation",
                icon: NavigationSvg,
                to: "/navigations",
                permission: "travel_admin | travel_agent"
            },
            {
                label: "Currency",
                icon: DashboardSvg,
                to: "/tour/currency",
                permission: "travel_admin | travel_agent"
            },
            {
                label: "Account Setting",
                icon: SettingSvg,
                to: "/account/personal-info",
                permission: "travel_admin | travel_agent"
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
                permission: "travel_admin | travel_agent"
            },

            {
                label: "Appearance",
                icon: AppearanceSvg,
                permission: "travel_admin | travel_agent",
            },
            {
                label: " Builder",
                icon: BuilderSvg,
                to: "/editor",
                permission: "travel_admin |travel_agent",
            },
            {
                label: "Media",
                icon: MediaSvg,
                to: "/media",
                permission: "travel_admin | travel_agent",
            },
            {
                label: "Pages",
                icon:  FileCheckSvg,
                permission: "manage_pages | travel_admin",
                items: [
                    {
                        label: "All Pages",
                        icon: false,
                        to: "/blog-page",
                    },
                    {
                        label: "Add New Page",
                        icon: false,
                        to: "/blog-page/create",
                    },

                ],
            },

            {
                label: "Posts",
                icon:  PinSvg,
                permission: "manage_posts | travel_admin",
                items: [

                    {
                        label: "All Posts",
                        icon: false,
                        to: "/post",
                    },
                    {
                        label: "Add New Post",
                        icon: false,
                        to: "/post/create",
                    },
                    {
                        label: "Categories",
                        icon: false,
                        to: "/post-category",
                    },
                ],
            },
            {
                label: "Features",
                icon: PuzzlePieceSvg,
                to: "/features",
                permission: "travel_admin | travel_agent",
            },



        ],
    },
]);
</script>

<template>
    <div
        class="aside-overlay w-[282px] bg-[#EEF4F9] fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside class="d-menu min-w-[282px] w-[282px] bg-[#EEF4F9] fixed top-0 z-[9998]">
        <div class="h-screen overflow-y-auto small-scroll">
            <ul class="py-28 pb-10 d-menu-list mx-4 text-sm">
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
