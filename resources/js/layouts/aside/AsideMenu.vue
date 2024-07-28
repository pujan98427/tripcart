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
        to: "/dashboard",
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
            { label: "All Tours", icon: false, to: "/tours/all" },
            {
                label: "Destinations",
                icon: false,
                to: "/tours/destinations",
                activeRoutes: ["update-destination", "create-destination"],
            },
            {
                label: "Activities",
                icon: false,
                to: "/tours/activities",
                activeRoutes: ["update-activity", "create-activity"],
            },
            { label: "Tour Info", icon: false, to: "/tours/info/settings" },
            {
                label: "Difficulty Level",
                icon: false,
                to: "/tours/difficulties/settings",
            },
            {
                label: "Add-ons Services",
                icon: false,
                to: "/tours/extra-services/settings",
                activeRoutes: [
                    "trip-extra-services-edit",
                    "trip-extra-services-create",
                ],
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
                label: "Pricing Category",
                icon: false,
                to: "/tours/settings/price-categories",
            },
            { label: "Currency", icon: false, to: "/tours/settings/currency" },
            {
                label: "Miscellaneous",
                icon: false,
                to: "/tours/settings/miscellaneous",
            },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Booking",
        icon: BookingSvg,
        to: "/bookings/all",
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
            { label: "All Posts", icon: false, to: "/posts/all" },
            {
                label: "Categories",
                icon: false,
                to: "/posts/categories",
                activeRoutes: ["post-category-create", "update-post-category"],
            },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Pages",
        icon: FileCheckSvg,
        to: "/pages/all",
        permission: "manage_pages | travel_admin",
    },
    { type: "LEVEL_1", label: "Media", icon: MediaSvg, to: "/media/all" },
    { type: "DIVIDER", label: "" },
    {
        type: "LEVEL_2",
        label: "Website Settings",
        icon: BuilderSvg,
        permission: "manage_posts | travel_admin",
        activeRoutes: ["navigation-create", "navigation-update"],
        submenu: [
            { label: "Website Builder", icon: false, to: "/site/builder" },
            {
                label: "Menu",
                icon: false,
                to: "/site/navigations",
                activeRoutes: ["navigation-create", "navigation-update"],
            },
            {
                label: "Custom Domain",
                icon: false,
                to: "/account/custom-domain",
            },
            { label: "SEO", icon: false, to: "/site/seo/settings" },
        ],
    },
    {
        type: "LEVEL_2",
        label: "Apps",
        icon: IntegrationSvg,
        permission: "",
        submenu: [
            {
                label: "Payment Gateways",
                icon: false,
                to: "/app/payment-gateways",
            },
            { label: "Tools", icon: false, to: "/app/tools" },
            { label: "Form Builder", icon: false, to: "/app/form/builder" },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Email Notifications",
        icon: EmailOutlineSvg,
        to: "/notifications/settings",
    },
    { type: "DIVIDER", label: "" },
    {
        type: "LEVEL_1",
        label: "Account Settings",
        icon: UserCircleSvg,
        to: "/account/personal-info",
    },
];

const toggleMenu = (item) => {
    activeSubmenus.value[item.label] = !activeSubmenus.value[item.label];
};

const checkActiveRoute = (item) => {
    let activeRoutes = item.activeRoutes ?? [];
    return (
        route.path === item.to ||
        item.submenu?.some((submenu) => route.path === submenu.to) ||
        activeRoutes.includes(route.name)
    );
};

const setActiveSubmenus = () => {
    menuItems.value.forEach((item) => {
        if (item.type === "LEVEL_2") {
            activeSubmenus.value[item.label] = checkActiveRoute(item);
        }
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
            <ul class="py-28 pb-10 d-menu-list text-sm mx-4 space-y-[2px]">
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
                                        <span
                                            class="inline-flex items-center gap-3"
                                        >
                                            <span
                                                class="text-base-50 group-hover:text-primary-100 transition-all duration-300 ease-in-out scale-100 group-hover:scale-110 icon"
                                            >
                                                <component
                                                    :is="submenu.icon"
                                                ></component>
                                            </span>
                                            <span
                                                class="layout-menuitem-text"
                                                >{{ submenu.label }}</span
                                            >
                                        </span>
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
