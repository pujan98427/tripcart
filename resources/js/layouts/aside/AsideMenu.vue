<script setup>
import { ref, getCurrentInstance, watch, shallowRef, onBeforeMount } from "vue";
import { useRoute } from "vue-router";
import BookingSvg from "@/svgs/BookingSvg.vue";
import DashboardSvg from "@/svgs/DashboardSvg.vue";
import IntegrationSvg from "@/svgs/IntegrationSvg.vue";
import MediaSvg from "@/svgs/MediaSvg.vue";
import BuilderSvg from "@/svgs/BuilderSvg.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import PinSvg from "@/svgs/PinSvg.vue";
import FileCheckSvg from "@/svgs/FileCheckSvg.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import EmailOutlineSvg from "@/svgs/EmailOutlineSvg.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";
const { proxy } = getCurrentInstance();

const menuItems = shallowRef([]);
const route = useRoute();
const activeSubmenus = ref({});

const allMenuItems = [
    {
        type: "LEVEL_1",
        label: "Dashboard",
        icon: DashboardSvg,
        to: { name: "dashboard" },
    },
    { type: "DIVIDER", label: "" },
    {
        type: "LEVEL_2",
        label: "Tour",
        icon: TripSvg,
        permission: "travel_admin | manage_tours",
        activeRoutes: [
            "update-destination",
            "create-destination",
            "update-activity",
            "create-activity",
            "trip-extra-services-edit",
            "trip-extra-services-create",
        ],
        submenu: [
            {
                label: "All Tours",
                icon: false,
                to: { name: "tour-listing" },
            },
            {
                label: "Destinations",
                icon: false,
                to: { name: "destination-listing" },
                activeRoutes: ["update-destination", "create-destination"],
            },
            {
                label: "Activities",
                icon: false,
                to: { name: "activity-listing" },
                activeRoutes: ["update-activity", "create-activity"],
            },
            { label: "Tour Info", icon: false, to: { name: "tripinfo" } },
            {
                label: "Difficulty Level",
                icon: false,
                to: { name: "difficulty-level" },
            },
            {
                label: "Add-ons Services",
                icon: false,
                to: { name: "trip-extra-services" },
                activeRoutes: [
                    "trip-extra-services-edit",
                    "trip-extra-services-create",
                ],
            },
            {
                label: "Global Room Settings",
                icon: false,
                to: { name: "trip-global-room-setting" },
            },
        ],
    },
    {
        type: "LEVEL_2",
        label: "Tour Settings",
        icon: SettingSvg,
        permission: "travel_admin | manage_tours",
        submenu: [
            {
                label: "Price Category",
                icon: false,
                to: { name: "trip-pricing-category" },
            },
            {
                label: "Currency",
                icon: false,
                to: { name: "currency-setting" },
            },
            {
                label: "Deposit Payment",
                icon: false,
                to: { name: "deposit-payment" },
             },{
                label: "Block Dates",
                icon: false,
                to: { name: "block-dates" },
            },
            {
                label: "Miscellaneous",
                icon: false,
                to: { name: "miscellaneous" },
            },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Booking",
        icon: BookingSvg,
        to: { name: "booking-report" },
        activeRoutes: ["single-booking-report"],
    },
    { type: "DIVIDER", label: "" },
    {
        type: "LEVEL_2",
        label: "Posts",
        icon: PinSvg,
        permission: "manage_posts | travel_admin",
        activeRoutes: ["post-category-create", "update-post-category"],
        submenu: [
            { label: "All Posts", icon: false, to: { name: "post" } },
            {
                label: "Categories",
                icon: false,
                to: { name: "post-category" },
                activeRoutes: ["post-category-create", "update-post-category"],
            },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Pages",
        icon: FileCheckSvg,
        to: { name: "blog-page" },
        permission: "manage_pages | travel_admin",
    },
    {
        type: "LEVEL_1",
        label: "Media",
        icon: MediaSvg,
        to: { name: "media" },
    },
    { type: "DIVIDER", label: "" },
    {
        type: "LEVEL_2",
        label: "Website Settings",
        icon: BuilderSvg,
        permission: "manage_posts | travel_admin",
        activeRoutes: ["navigation-create", "navigation-update"],
        submenu: [
            { label: "Website Builder", icon: false, to: { name: "editor" } },
            {
                label: "Menu",
                icon: false,
                to: { name: "navigation" },
                activeRoutes: ["navigation-create", "navigation-update"],
            },
            {
                label: "Custom Domain",
                icon: false,
                to: { name: "custom-domain" },
            },
            {
                label: "SEO",
                icon: false,
                to: { name: "seo" },
            },
        ],
    },
    {
        type: "LEVEL_2",
        label: "Apps",
        icon: IntegrationSvg,
        permission: "",
        activeRoutes: [
            "recaptcha",
            "custom-scripts",
            "redirection",
            "custom-css",
        ],
        submenu: [
            {
                label: "Payment Gateways",
                icon: false,
                to: { name: "payment-gateways" },
            },
            {
                label: "Tools",
                icon: false,
                to: { name: "features" },
                activeRoutes: [
                    "recaptcha",
                    "custom-scripts",
                    "redirection",
                    "custom-css",
                ],
            },
            {
                label: "Reviews",
                icon: false,
                to: { name: "reviews" },
                activeRoutes: [
                    "google",
                    "tripadvisor",
                    "trustpilot",
                ],
            },
            { label: "Form Builder", icon: false, to: { name: "form" } },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Email Notifications",
        icon: EmailOutlineSvg,
        to: { name: "notifications" },
    },
    { type: "DIVIDER", label: "" },
    {
        type: "LEVEL_1",
        label: "Account Settings",
        icon: UserCircleSvg,
        to: { name: "personal-info" },
    },
];

const toggleMenu = (item) => {
    activeSubmenus.value[item.label] = !activeSubmenus.value[item.label];
};

const checkActiveRoute = (item) => {
    let activeRoutes = item.activeRoutes ?? [];
    return (
        route.name === item.to?.name ||
        item.submenu?.some((submenu) => route.name === submenu.to?.name) ||
        activeRoutes.includes(route.name)
    );
};

const setActiveSubmenus = () => {
    menuItems.value
        ?.filter((item) => item.type === "LEVEL_2")
        .forEach((item) => {
            activeSubmenus.value[item.label] = checkActiveRoute(item);
        });
};

const initializeMenuItems = async () => {
    menuItems.value = allMenuItems.filter((item) => {
        if (item.type !== "DIVIDER" && item.permission) {
            return proxy.can(item.permission.toString());
        }
        return true;
    });
};

watch(route, setActiveSubmenus, { immediate: true });

const getArrowRotationClass = (item) =>
    activeSubmenus.value[item.label] ? "rotate-0" : "rotate-180";

onBeforeMount(() => {
    initializeMenuItems();
    setActiveSubmenus();
});
</script>

<template>
    <div
        class="aside-overlay w-[282px] bg-[#EEF4F9] fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside
        class="d-menu min-w-[282px] w-[282px] bg-[#EEF4F9] fixed top-0 z-[9998]"
    >
        <div class="h-screen overflow-y-auto small-scroll">
            <ul class="py-24 pb-10 d-menu-list text-sm mx-4 space-y-[2px]">
                <template v-for="(item, index) in menuItems" :key="index">
                    <!-- DIVIDER -->
                    <li v-if="item.type === 'DIVIDER'" class="menu-separator">
                        <div
                            class="layout-menuitem-root-text separator block border-t border-light my-4"
                        ></div>
                    </li>

                    <!-- LEVEL 1 -->
                    <li
                        v-if="item.type === 'LEVEL_1'"
                        class="d-menu-list-content cursor-pointer font-semibold text-base-70 hyphen"
                    >
                        <router-link
                            :to="item.to"
                            :class="
                                checkActiveRoute(item)
                                    ? 'bg-primary-20 text-primary-100 '
                                    : 'layout-root-menuitem'
                            "
                            class="flex items-center gap-4 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
                        >
                            <span class="inline-flex items-center gap-3">
                                <span
                                    class="text-base-50 group-hover:text-primary-100 transition-all duration-300 ease-in-out scale-100 group-hover:scale-110 icon"
                                >
                                    <component
                                        :is="item.icon"
                                        :class="
                                            checkActiveRoute(item)
                                                ? 'text-primary-100'
                                                : ''
                                        "
                                    />
                                </span>
                                <span class="layout-menuitem-text">{{
                                    item.label
                                }}</span>
                            </span>
                        </router-link>
                    </li>

                    <!-- LEVEL 2 -->
                    <li
                        v-if="item.type === 'LEVEL_2'"
                        class="d-menu-list-content cursor-pointer font-semibold text-base-70 hyphen overflow-hidden"
                    >
                        <a
                            href="#"
                            class="flex items-center justify-between transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
                            @click.prevent="toggleMenu(item)"
                        >
                            <span class="inline-flex items-center gap-3">
                                <span
                                    class="text-base-50 group-hover:text-primary-100 transition-all duration-300 ease-in-out scale-100 group-hover:scale-110 icon"
                                >
                                    <component :is="item.icon" />
                                </span>
                                <span class="layout-menuitem-text">{{
                                    item.label
                                }}</span>
                            </span>
                            <span
                                :class="[
                                    'd-menu-toggle layout-submenu-toggler text-base-50 group-hover:text-primary-100 transition-transform duration-300',
                                    getArrowRotationClass(item),
                                ]"
                            >
                                <ChevronDownSvg />
                            </span>
                        </a>
                        <ul
                            :class="{ open: activeSubmenus[item.label] }"
                            class="layout-submenu space-y-[2px]"
                        >
                            <template
                                v-for="(submenu, ind) in item.submenu"
                                :key="ind"
                            >
                                <li
                                    class="d-menu-list-content cursor-pointer font-semibold text-base-70 hyphen"
                                >
                                    <router-link
                                        :to="submenu.to"
                                        :class="
                                            checkActiveRoute(submenu)
                                                ? 'bg-primary-20 text-primary-100 '
                                                : ''
                                        "
                                        class="flex items-center gap-4 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
                                    >
                                        <span class="layout-menuitem-text">{{
                                            submenu.label
                                        }}</span>
                                    </router-link>
                                </li>
                            </template>
                        </ul>
                    </li>
                </template>
            </ul>
        </div>
    </aside>
</template>

<style lang="scss">
.d-menu-list-content:hover .icon {
    animation: pulse 1s infinite;
}
.rotate-0 {
    transform: rotate(0deg) !important;
}

.rotate-180 {
    transform: rotate(180deg) !important;
}

.d-menu-list .layout-root-menuitem > a {
    display: none;
}

.active-menuitem > a {
    @apply text-base-100 bg-primary-20;
}

.d-menu-list .layout-submenu {
    @apply px-4  mx-6 relative;

    &:before {
        @apply absolute content-[''] h-[calc(100%_-_30px)] top-[47%] -left-[4px] -translate-y-2/4 border-l w-1 border-primary-20;
    }

    li {
        @apply relative;

        &:before {
            @apply absolute content-[''] h-5 top-[3px] -left-[20px] rounded-lg border-b-2 w-4 border-primary-20;
        }
    }
}

.d-menu-list .layout-submenu :has(.router-link-exact-active) {
    display: block !important;
}

.layout-submenu {
    max-height: 0 !important;
    padding-top: 0px;
    padding-bottom: 0px;
    opacity: 0;
    visibility: hidden;
    //animation: heightFullToZero 300ms ease-in-out forwards;
    transition:
        max-height 300ms ease-in-out,
        opacity 300ms,
        visibility 0s linear 300ms;
}

.layout-submenu.open {
    max-height: 1500px !important;
    padding-top: 8px;
    padding-bottom: 8px;
    opacity: 1;
    visibility: visible;
    animation: heightZeroToFull 300ms ease-in-out forwards;
    transition:
        max-height 300ms ease-in-out,
        opacity 300ms,
        visibility 0s;
}
@keyframes heightFullToZero {
    from {
        max-height: 1500px; /* Adjust this value as needed */
        padding-top: 8px;
        padding-bottom: 8px;
    }
    to {
        max-height: 0;
        padding-top: 0px;
        padding-bottom: 0px;
    }
}

@keyframes heightZeroToFull {
    from {
        max-height: 0;
        padding-top: 0px;
        padding-bottom: 0px;
    }
    to {
        max-height: 1500px; /* Adjust this value as needed */
        padding-top: 8px;
        padding-bottom: 8px;
    }
}

@keyframes pulse {
    from {
        -webkit-transform: scale3d(1, 1, 1);
        transform: scale3d(1, 1, 1);
    }

    50% {
        -webkit-transform: scale3d(1.05, 1.05, 1.05);
        transform: scale3d(1.05, 1.05, 1.05);
    }

    to {
        -webkit-transform: scale3d(1, 1, 1);
        transform: scale3d(1, 1, 1);
    }
}
</style>
