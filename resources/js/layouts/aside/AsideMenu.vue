<script setup>
import { ref, getCurrentInstance, watch, shallowRef, onBeforeMount } from "vue";
import { useRoute } from "vue-router";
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
import FileCheckSvg from "@/svgs/FileCheckSvg.vue";
import PuzzlePieceSvg from "@/svgs/PuzzlePieceSvg.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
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
    {
        type: "LEVEL_2",
        label: "Tour",
        icon: TripSvg,
        permission: "travel_admin | manage_tours",
        submenu: [
            { label: "All Tours", icon: false, to: "/tours" },
            { label: "Add New", icon: false, to: "/tours/create" },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Destinations",
        icon: DestinationSvg,
        to: "/destinations",
    },
    {
        type: "LEVEL_1",
        label: "Activities",
        icon: ActivitiesSvg,
        to: "/activities",
    },
    {
        type: "LEVEL_2",
        label: "Tour Settings",
        icon: SettingSvg,
        permission: "travel_admin | manage_tours",
        submenu: [
            { label: "SEO", icon: false, to: "/trip/settings/seo" },
            { label: "Tour Info", icon: false, to: "/tour/settings/info" },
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
    { type: "LEVEL_1", label: "Booking", icon: BookingSvg, to: "/bookings" },
    {
        type: "LEVEL_1",
        label: "Navigation",
        icon: NavigationSvg,
        to: "/navigations",
    },
    {
        type: "LEVEL_1",
        label: "Currency",
        icon: DashboardSvg,
        to: "/tour/currency",
    },
    {
        type: "LEVEL_1",
        label: "Account Setting",
        icon: SettingSvg,
        to: "/account/personal-info",
    },

    { type: "HEADER", label: "Admin Center" },

    {
        type: "LEVEL_1",
        label: "Integration",
        icon: IntegrationSvg,
        to: "/integration",
    },
    { type: "LEVEL_1", label: "Appearance", icon: AppearanceSvg, to: "/" },
    { type: "LEVEL_1", label: "Builder", icon: BuilderSvg, to: "/editor" },
    { type: "LEVEL_1", label: "Media", icon: MediaSvg, to: "/media" },
    {
        type: "LEVEL_2",
        label: "Pages",
        icon: FileCheckSvg,
        permission: "manage_pages | travel_admin",
        submenu: [
            { label: "All Pages", icon: false, to: "/blog-page" },
            { label: "Add New Page", icon: false, to: "/blog-page/create" },
        ],
    },
    {
        type: "LEVEL_2",
        label: "Posts",
        icon: PinSvg,
        permission: "manage_posts | travel_admin",
        submenu: [
            { label: "All Posts", icon: false, to: "/post" },
            { label: "Add New Post", icon: false, to: "/post/create" },
            { label: "Categories", icon: false, to: "/post-category" },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Features",
        icon: PuzzlePieceSvg,
        to: "/features",
    },
    {
        type: "LEVEL_1",
        label: "Forms",
        icon: FileCheckSvg,
        to: "/form/index",
    },
];

const toggleMenu = (item) => {
    activeSubmenus.value[item.label] = !activeSubmenus.value[item.label];
};

const checkActiveRoute = (item) =>
    route.path === item.to ||
    item.submenu?.some((submenu) => route.path === submenu.to);

const setActiveSubmenus = () => {
    menuItems.value.forEach((item) => {
        if (item.type === "LEVEL_2") {
            activeSubmenus.value[item.label] = checkActiveRoute(item);
        }
    });
};

const initializeMenuItems = async () => {
    menuItems.value = allMenuItems.filter((item) => {
        if (item.type !== "HEADER" && item.permission) {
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
                    <!-- HEADER -->
                    <li v-if="item.type === 'HEADER'" class="menu-separator">
                        <div
                            class="layout-menuitem-root-text font-semibold px-3 py-2.5 text-primary-100 uppercase"
                        >
                            {{ item.label }}
                        </div>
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
                                <component
                                    :is="item.icon"
                                    :class="
                                        checkActiveRoute(item)
                                            ? 'text-primary-100'
                                            : ''
                                    "
                                    class="text-base-50 group-hover:text-primary-100"
                                />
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
                                <component
                                    :is="item.icon"
                                    class="text-base-50 group-hover:text-primary-100"
                                />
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
                            class="layout-submenu    space-y-[2px]"
                        >
                        <template  v-for="(submenu, ind) in item.submenu"  :key="ind">
                       
                            <li    class="d-menu-list-content cursor-pointer font-semibold text-base-70 hyphen">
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
                                        <component
                                            :is="submenu.icon"
                                            class="text-base-50 group-hover:text-primary-100"
                                        ></component>
                                        <span class="layout-menuitem-text">{{
                                            submenu.label
                                        }}</span>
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
    animation: heightFullToZero 300ms ease-in-out forwards;
    transition:  max-height 300ms ease-in-out, opacity 300ms, visibility 0s linear 300ms;
}

.layout-submenu.open {
    max-height: 1500px !important;
    padding-top: 8px;
    padding-bottom: 8px;
    opacity: 1;
    visibility: visible;
    animation: heightZeroToFull 300ms ease-in-out forwards;
    transition: max-height 300ms ease-in-out, opacity 300ms, visibility 0s;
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
</style>
