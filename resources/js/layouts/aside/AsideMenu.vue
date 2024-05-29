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
import GlobeSvg from "@/svgs/GlobeSvg.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import SiteSettingsSvg from "@/svgs/SiteSettingsSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import PinSvg from "@/svgs/PinSvg.vue";
import { shallowRef } from "vue";
import FileCheckSvg from "@/svgs/FileCheckSvg.vue";
import RankSvg from "@/svgs/RankSvg.vue";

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
                label: "Tour",
                icon: TripSvg,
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
            },
            {
                label: "Activities",
                icon: ActivitiesSvg,
                to: "/activities",
                root: false,
            },
        ],
    },
    {
        label: "",
        items: [
            {
                label: "Tour Settings",
                icon: SettingSvg,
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
                label: "Currency",
                icon: DashboardSvg,
                to: "/tour/currency",
            },
            {
                label: "Account Setting",
                icon: SettingSvg,
                to: "/account/personal-info",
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
                label: " Builder",
                icon: BuilderSvg,
                to: "/editor",
            },
            {
                label: "Media",
                icon: MediaSvg,
                to: "/media",
            },
            // {
            //     label: "Domain Settings",
            //     icon: GlobeSvg,
            //     to: "/domain-setting",
            // },

            {
                label: "Pages",
                icon:  FileCheckSvg,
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
