<script setup>
import { ref, computed, watch, onMounted } from "vue";
import { useRoute } from "vue-router";

// Import SVG components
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

// Menu items data
const menuItems = ref([
    // Level 1 items
    { type: "LEVEL_1", label: "Dashboard", icon: DashboardSvg, to: "/dashboard", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_2", label: "Tour", icon: TripSvg, permission: "travel_admin | manage tours", submenu: [
        { label: "All Tours", icon: false, to: "/tours" },
        { label: "Add New", icon: false, to: "/tours/create" },
    ]},
    { type: "LEVEL_1", label: "Destinations", icon: DestinationSvg, to: "/destinations", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_1", label: "Activities", icon: ActivitiesSvg, to: "/activities", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_2", label: "Tour Settings", icon: SettingSvg, permission: "travel_admin | manage tours", submenu: [
        { label: "SEO", icon: false, to: "/trip/settings/seo" },
        { label: "Tour Info", icon: false, to: "/tour/settings/info" },
        { label: "Difficulty Level", icon: false, to: "/trip/settings/difficulties" },
        { label: "Pricing Category", icon: false, to: "/trip/settings/price-categories" },
        { label: "Add-ons", icon: false, to: "/trip/settings/extra-services/index" },
        { label: "Notifications", icon: false, to: "/trip/settings/notifications" },
        { label: "Miscellaneous", icon: false, to: "/trip/settings/miscellaneous" },
    ]},
    { type: "LEVEL_1", label: "Booking", icon: BookingSvg, to: "/bookings", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_1", label: "Navigation", icon: NavigationSvg, to: "/navigations", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_1", label: "Currency", icon: DashboardSvg, to: "/tour/currency", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_1", label: "Account Setting", icon: SettingSvg, to: "/account/personal-info", permission: "travel_admin | travel_agent" },
    // Header
    { type: "HEADER", label: "Admin Center" },

    { type: "LEVEL_1", label: "Integration", icon: IntegrationSvg, to: "/integration", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_1", label: "Appearance", icon: AppearanceSvg, to: "/", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_1", label: "Builder", icon: BuilderSvg, to: "/editor", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_1", label: "Media", icon: MediaSvg, to: "/media", permission: "travel_admin | travel_agent" },
    { type: "LEVEL_2", label: "Pages", icon: FileCheckSvg, permission: "manage pages | travel_admin", submenu: [
        { label: "All Pages", icon: false, to: "/blog-page" },
        { label: "Add New Page", icon: false, to: "/blog-page/create" },
    ]},
    { type: "LEVEL_2", label: "Posts", icon: PinSvg, permission: "manage pages | travel_admin", submenu: [
        { label: "All Posts", icon: false, to: "/post" },
        { label: "Add New Post", icon: false, to: "/post/create" },
        { label: "Categories", icon: false, to: "/post-category" },
    ]},
    { type: "LEVEL_1", label: "Features", icon: PuzzlePieceSvg, to: "/features", permission: "travel_admin | travel_agent" },
]);

const route = useRoute();
const activeSubmenus = ref({});

// Toggle submenu visibility
const toggleMenu = (item) => {
    activeSubmenus.value[item.label] = !activeSubmenus.value[item.label];
};

// Check if a route is active
const checkActiveRoute = (item) => route.path === item.to || item.submenu?.some(submenu => route.path === submenu.to);

// Set active submenus based on the current route
const setActiveSubmenus = () => {
    menuItems.value.forEach(item => {
        if (item.type === "LEVEL_2") {
            activeSubmenus.value[item.label] = checkActiveRoute(item);
        }
    });
};

// Watch for route changes to update active submenus
watch(route, setActiveSubmenus, { immediate: true });

// Get the rotation class for the arrow icon
const getArrowRotationClass = (item) => activeSubmenus.value[item.label] ? "rotate-180" : "rotate-0";

// Set initial active submenus when component is mounted
onMounted(setActiveSubmenus);
</script>

<template>
    <div class="aside-overlay w-[282px] bg-[#EEF4F9] fixed top-0 z-[1] left-0 bottom-0"></div>
    <aside class="d-menu min-w-[282px] w-[282px] bg-[#EEF4F9] fixed top-0 z-[9998]">
        <div class="h-screen overflow-y-auto small-scroll">
            <ul class="py-28 pb-10 d-menu-list mx-4">
                <template v-for="(item, index) in menuItems" :key="index">
                    <!-- HEADER -->
                    <li v-if="item.type === 'HEADER'" class="menu-separator">
                        <div class="layout-menuitem-root-text font-semibold px-3 py-2.5 text-sm text-primary-100 uppercase">
                            {{ item.label }}
                        </div>
                    </li>

                    <!-- LEVEL 1 -->
                    <li v-if="item.type === 'LEVEL_1'" class="d-menu-list-content cursor-pointer font-semibold text-sm text-base-70 hyphen">
                        <router-link
                            :to="item.to"
                            :class="checkActiveRoute(item) ? 'bg-primary-20 text-primary-100 ' : 'layout-root-menuitem'"
                            class="flex items-center gap-4 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group">
              <span class="inline-flex items-center gap-3">
                <component :is="item.icon" class="text-base-50 group-hover:text-primary-100" />
                <span class="layout-menuitem-text">{{ item.label }}</span>
              </span>
                        </router-link>
                    </li>

                    <!-- LEVEL 2 -->
                    <li v-if="item.type === 'LEVEL_2'" class="d-menu-list-content cursor-pointer font-semibold text-sm text-base-70 hyphen">
                        <a
                            href="#"
                            class="flex items-center justify-between transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
                            @click.prevent="toggleMenu(item)">
              <span class="inline-flex items-center gap-3">
                <component :is="item.icon" class="text-base-50 group-hover:text-primary-100" />
                <span class="layout-menuitem-text">{{ item.label }}</span>
              </span>
                            <span :class="['d-menu-toggle layout-submenu-toggler text-base-50 group-hover:text-primary-100 transition-transform duration-300', getArrowRotationClass(item)]">
                <ChevronDownSvg />
              </span>
                        </a>
                        <ul :class="{'open': activeSubmenus[item.label]}" class="layout-submenu">
                            <li v-for="(submenu, ind) in item.submenu" :key="ind" class="d-menu-list-content cursor-pointer font-semibold text-sm text-base-70 hyphen">
                                <router-link
                                    :to="submenu.to"
                                    :class="checkActiveRoute(submenu) ? 'bg-primary-20 text-primary-100 ' : ''"
                                    class="flex items-center gap-4 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group">
                  <span class="inline-flex items-center gap-3 ml-8">
                    <component :is="submenu.icon" class="text-base-50 group-hover:text-primary-100"></component>
                    <span class="layout-menuitem-text">{{ submenu.label }}</span>
                  </span>
                                </router-link>
                            </li>
                        </ul>
                    </li>
                </template>
            </ul>
        </div>
    </aside>
</template>

<style scoped>
.layout-submenu {
    display: none;
}

.layout-submenu.open {
    display: block;
}

.rotate-0 {
    transform: rotate(0deg);
}

.rotate-180 {
    transform: rotate(180deg);
}
</style>
