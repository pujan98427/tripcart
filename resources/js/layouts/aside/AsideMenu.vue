<script setup>
import {
    ref,
    getCurrentInstance,
    computed,
    watch,
    shallowRef,
    onBeforeMount,
    onUnmounted,
    onMounted,
} from "vue";
import { useRoute, useRouter } from "vue-router";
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
import { useOnBoardingStore } from "@/store/useOnBoarding";
import OnboardingToolTip from "@/components/OnboardingToolTip.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import LayoutAltSvg from "@/svgs/LayoutAltSvg.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { switchAgency } from "@/services/auth";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useAccountStore } from "@/store/account.store";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import useAuthHelper from "@/composables/useAuthHelper";
import FileSvg from "@/svgs/FileSvg.vue";
import PieChartSvg from "@/svgs/PieChartSvg.vue";
import CouponSvg from "@/svgs/CouponSvg.vue";
import ReusableBlockSvg from "@/svgs/ReusableBlockSvg.vue";
import { useFeatureStore } from "@/store/useFeatureStore";
import { useEventBus } from "@/eventBus.js";
const { proxy } = getCurrentInstance();

const menuItems = shallowRef([]);
const route = useRoute();
const activeSubmenus = ref({});
const agenciesToggler = ref(false);
const useOnBoarding = useOnBoardingStore();
const authStore = useAuthStore();
const accountStore = useAccountStore();
const featureStore = useFeatureStore();
const switch_agency_submitting = ref(false);
const add_agency_submitting = ref(false);
const { redirectIfAuthenticated } = useAuthHelper();
const agencies = ref([]);
const userAgency = ref("");
const router = useRouter();

const onboardingAside = ref(
    localStorage.getItem("showOnboardingModal") == "true" ? true : false,
);

function AgencyToggler() {
    agenciesToggler.value = !agenciesToggler.value;
}
const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".agencies-toggler") &&
        !event.target.closest(".agency-toggle-button")
    ) {
        agenciesToggler.value = false;
    }
};

const handleOnboardingAsideChange = (value) => {
    onboardingAside.value = value;
};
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
                icon: true,
                to: { name: "tour-listing" },
                title: "Create Tours",
                description:
                    "Add and edit the details of all your tours. You can include itineraries, maps, FAQs, difficulty levels, extra services, and room settings. You can also add activities and destinations to use as tags in your tour info.",
                onboarding: true,
            },
            {
                label: "Destinations",
                icon: false,
                to: { name: "destination-listing" },
                activeRoutes: ["update-destination", "create-destination"],
                title: "Destinations",
                description: "Manage destinations",
                onboarding: false,
            },
            {
                label: "Activities",
                icon: false,
                to: { name: "activity-listing" },
                activeRoutes: ["update-activity", "create-activity"],
                title: "Activities",
                description: "Manage activities",
                onboarding: false,
            },
            {
                label: "Tour Info",
                icon: false,
                to: { name: "tripinfo" },
                title: "Tour Info",
                description: "View tour information",
                onboarding: false,
            },
            {
                label: "Difficulty Level",
                icon: false,
                to: { name: "difficulty-level" },
                title: "Difficulty Level",
                description: "Set difficulty levels",
                onboarding: false,
            },
            {
                label: "Add-ons Services",
                icon: false,
                to: { name: "trip-extra-services" },
                activeRoutes: [
                    "trip-extra-services-edit",
                    "trip-extra-services-create",
                ],
                title: "Add-ons Services",
                description: "Manage add-on services",
                onboarding: false,
            },
            {
                label: "Accommodation",
                icon: false,
                to: { name: "trip-global-room-setting" },
                title: "Global Room Settings",
                description: "Set global room settings",
                onboarding: false,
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
                title: "Price Category",
                description: "Set price categories",
                onboarding: false,
            },
            {
                label: "Currency",
                icon: false,
                to: { name: "currency-setting" },
                title: "Currency",
                description: "Manage currencies",
                onboarding: false,
            },
            {
                label: "Deposit Payment",
                icon: false,
                to: { name: "deposit-payment" },
                title: "Deposit Payment",
                description: "Configure deposit payments",
                onboarding: false,
            },
            {
                label: "Block Dates",
                icon: false,
                to: { name: "block-dates" },
                title: "Block Dates",
                description: "Manage block dates",
                onboarding: false,
            },
            {
                label: "Tour Tabs",
                icon: false,
                to: { name: "tour-tabs" },
                title: "Tour Tabs",
                description: "Manage tour tabs",
                onboarding: false,
            },
            {
                label: "Miscellaneous",
                icon: false,
                to: { name: "miscellaneous" },
                title: "Miscellaneous",
                description: "Miscellaneous settings",
                onboarding: false,
            },
            {
                label: "Custom Filters",
                icon: false,
                to: { name: "custom-category" },
                title: "Custom Filters",
                description: "Custom Filters settings",
                onboarding: false,
            },
        ],
    },
    {
        type: "LEVEL_2",
        label: "Booking",
        icon: BookingSvg,
        permission: "travel_admin | manage_tours",
        activeRoutes: [
            "single-booking-report",
            "custom-booking",
            "booking-report",
            "custom-booking-show",
            "upcoming-tours",
            "booking-create",
        ],
        submenu: [
            {
                label: "All Bookings",
                icon: false,
                to: { name: "booking-report" },
                title: "All Bookings",
                description: "View all bookings",
                onboarding: false,
                activeRoutes: [
                    "booking-report",
                    "single-booking-report",
                    "booking-create",
                ],
            },
            {
                label: "Custom Booking",
                icon: false,
                to: { name: "custom-booking" },
                onboarding: false,
                activeRoutes: ["custom-booking-show"],
            },
            {
                label: "Upcoming Tours",
                icon: false,
                to: { name: "upcoming-tours" },
                title: "Upcoming Departures",
                description: "View upcoming tours",
                onboarding: false,
            },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Customers",
        icon: UserSvg,
        to: { name: "customers" },
    },
    {
        type: "LEVEL_1",
        label: "Custom Payment",
        icon: PieChartSvg,
        to: { name: "custom-payment" },
        activeRoutes: ["custom-payment-create", "custom-payment-update"],
    },
    {
        type: "LEVEL_1",
        label: "Leads",
        icon: FileSvg,
        to: { name: "leads" },
    },
    {
        type: "LEVEL_1",
        label: "Coupons",
        icon: CouponSvg,
        to: { name: "coupons" },
        activeRoutes: ["create-coupon", "edit-coupon"],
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
        label: "Reusable Blocks",
        icon: ReusableBlockSvg,
        to: { name: "reusable-block" },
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
            {
                label: "Website Builder",
                icon: false,
                to: { name: "editor" },
                title: "Website Builder",
                description:
                    "A drag-and-drop interface to visually create your website. Access a variety of customization settings and configure your site's SEO settings. You also get access to a predefined library of layouts for every section of your website. You can edit the contents of these layouts as you see fit or add additional blocks to your website.",
                onboarding: true,
            },
            {
                label: "Customization",
                icon: false,
                to: { name: "customization" },
                title: "Customization",
                description: "Manage website menus",
                onboarding: false,
            },
            {
                label: "Menu",
                icon: false,
                to: { name: "navigation" },
                activeRoutes: ["navigation-create", "navigation-update"],
                title: "Menu",
                description: "Manage website menus",
                onboarding: false,
            },
            {
                label: "Custom Domain",
                icon: false,
                to: { name: "custom-domain" },
                title: "Custom Domain",
                description:
                    "You can edit this subdomain to your preferred name. You also have the option to add your own domain with a few clicks.",
                onboarding: true,
            },
            {
                label: "SEO",
                icon: false,
                to: { name: "seo" },
                title: "SEO",
                description: "Manage SEO settings",
                onboarding: false,
            },

            {
                label: "Translation",
                icon: false,
                to: { name: "translation" },
                onboarding: false,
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
            "import",
            "altitude-chart",
            "itinerary-info",
            "travel-insurance-create",
        ],
        submenu: [
            {
                label: "Payment Gateways",
                icon: false,
                to: { name: "payment-gateways" },
                title: "Payment Gateways",
                description:
                    "Integrate popular payment gateways like PayPal and Stripe on your website. You can also request the gateway you prefer or choose the option to receive payments later. Add a default gateway, terms & conditions, and a privacy policy. Also, add an option to show booking fees.",
                onboarding: true,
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
                    "altitude-chart",
                    "itinerary-info",
                    "travel-insurance-create",

                ],
            },
            {
                label: "Reviews",
                icon: false,
                to: { name: "reviews" },
                title: "Tools",
                description: "Manage tools and features",
                onboarding: false,
            },
            {
                label: "Checkout Form Editor",
                icon: false,
                to: { name: "checkout-create" },
                title: "Checkout",
                description: "Manage checkout settings",
                onboarding: false,
            },
            {
                label: "Form Builder",
                icon: false,
                to: { name: "form" },
                title: "Tools",
                description: "Manage tools and features",
                onboarding: false,
            },
            {
                label: "Webhooks",
                icon: false,
                to: { name: "webhooks" },
                title: "Webhooks",
                description: "",
                onboarding: false,
            },
            {
                label: "API Keys",
                icon: false,
                to: { name: "api-keys" },
                title: "API Keys",
                description: "",
                onboarding: false,
            },
            {
                label: "Import",
                icon: false,
                to: { name: "import" },
                title: "Import",
                description: "",
                onboarding: false,
            },
            {
                label: "Travel Insurance",
                icon: false,
                to: { name: "travel-insurance-create" },
                title: "Travel Insurance",
                description: "Manage travel insurance settings",
                onboarding: false,
            },
        ],
    },
    {
        type: "LEVEL_1",
        label: "Email Notifications",
        icon: EmailOutlineSvg,
        to: { name: "notifications" },
        title: "Email Notifications",
        description:
            "Send custom confirmation, payment pending, and reminder emails automatically to customers and admins. You can use Tripcart's SMTP or configure your own. Provide the SMTP host, port, username, and password. Customize emails with custom headers and footers.",
        onboarding: true,
    },
    { type: "DIVIDER", label: "" },
    {
        type: "LEVEL_1",
        label: "Account Settings",
        icon: UserCircleSvg,
        to: { name: "personal-info" },
        title: "Account Settings",
        description:
            "Upload a profile picture, username, email, bio, and up to 5 popular social media links. You can select from various time zones to match your location. You also get the option for account deletion.",
        onboarding: true,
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
    function filterMenu(items) {
        return items
            .map((item) => {
                // Recursively filter submenus if present
                if (Array.isArray(item.submenu)) {
                    item.submenu = filterMenu(item.submenu);
                }

                // Filter out Travel Insurance anywhere in the tree
                if (item.label === "Travel Insurance") {
                    return featureStore.enabledFeatures?.travel_insurance ==
                        true
                        ? item
                        : null;
                }

                // Permission check for non-divider items
                if (item.type !== "DIVIDER" && item.permission) {
                    return proxy.can(item.permission.toString()) ? item : null;
                }

                // Special case for Reusable Blocks
                if (item.label === "Reusable Blocks") {
                    return featureStore.enabledFeatures?.reusable_blocks ==
                        true
                        ? item
                        : null;
                }

                return item;
            })
            .filter(Boolean); // Remove nulls
    }

    menuItems.value = filterMenu(allMenuItems);
    setActiveSubmenus();
    setOnboardingSteps();
};
const setOnboardingSteps = () => {
    const onboardingSteps = [];
    allMenuItems.forEach((item) => {
        if (item.onboarding) {
            onboardingSteps.push(item);
        }
        if (item.submenu) {
            item.submenu.forEach((submenu) => {
                if (submenu.onboarding) {
                    onboardingSteps.push(submenu);
                }
            });
        }
    });
    useOnBoarding.setOnboardingSteps(onboardingSteps);
};
const currentOnboardingItem = computed(() => {
    const onboardingSteps = [];
    if (onboardingAside.value == false) {
        return null;
    }
    allMenuItems.forEach((item) => {
        if (item.onboarding) {
            onboardingSteps.push(item);
        }
        if (item.submenu) {
            item.submenu.forEach((submenu) => {
                if (submenu.onboarding) {
                    onboardingSteps.push(submenu);
                }
            });
        }
    });
    return onboardingSteps[useOnBoarding.activeWizardIndex];
});
const nextWizard = () => {
    useOnBoarding.clickNext();
    setActiveSubmenus();
};

const previousWizard = () => {
    useOnBoarding.clickPrevious();
    setActiveSubmenus();
};

watch(route, setActiveSubmenus, { immediate: true });

const getArrowRotationClass = (item) =>
    activeSubmenus.value[item.label] ? "rotate-0" : "rotate-180";

const setAgencies = () => {
    agencies.value = authStore.user.agencies;
    userAgency.value = authStore.user.agency;
};

const switchUserAgency = async (agency, index) => {
    switch_agency_submitting.value = index;
    const payload = {
        agency_id: agency.id,
    };
    const response = await switchAgency(payload);
    const userResponse = await authStore.fetchUser();
    switch_agency_submitting.value = false;

    // Check if trial expired and not subscribed from the API response
    if (
        userResponse?.data?.data?.is_trial_expired &&
        !userResponse?.data?.data?.is_subscribed
    ) {
        window.location.href = "/account/plans";
    } else {
        window.location.href = "/dashboard";
    }
};

const addNewAgency = async () => {
    add_agency_submitting.value = true;
    const payload = {};
    const response = await switchAgency(payload);
    await authStore.fetchUser();
    accountStore.companyProfile = {};
    redirectIfAuthenticated();
    add_agency_submitting.value = false;
};
const { onEvent } = useEventBus();

onMounted(() => {
    onEvent("feature-updated", () => {
        featureStore.fetchFeatures();
        initializeMenuItems();
    });
    window.addEventListener("click", emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});

onBeforeMount(() => {
    featureStore.fetchFeatures();
    initializeMenuItems();
    setActiveSubmenus();
    setAgencies();
});
</script>

<template>
    <div
        class="aside-overlay w-[282px] bg-[#EEF4F9] fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside
        class="d-menu min-w-[282px] w-[282px] bg-[#EEF4F9] top-0 z-[9998]"
        :class="onboardingAside ? 'absolute' : 'fixed'"
    >
        <div
            class="h-screen small-scroll relative"
            :class="onboardingAside ? '' : 'overflow-y-auto'"
        >
            <ul
                class="pb-20 d-menu-list text-sm mx-4 space-y-[2px]"
                :class="onboardingAside ? 'py-12' : ' pt-24 '"
            >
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
                        class="d-menu-list-content relative cursor-pointer font-semibold text-base-70 hyphen"
                    >
                        <router-link
                            :to="item.to"
                            :class="[
                                checkActiveRoute(item)
                                    ? 'bg-primary-20 text-primary-100 '
                                    : 'layout-root-menuitem',
                                item === currentOnboardingItem
                                    ? 'bg-primary-20'
                                    : '',
                            ]"
                            class="flex items-center gap-4 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
                        >
                            <span class="inline-flex items-center gap-3">
                                <span
                                    class="min-w-5 text-base-50 group-hover:text-primary-100 transition-all duration-300 ease-in-out scale-100 group-hover:scale-110 icon"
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
                        <OnboardingToolTip
                            v-if="
                                (item === currentOnboardingItem) &
                                useOnBoarding.isAsideMenuOnboarding
                            "
                            :previous="useOnBoarding.showPrevious"
                            :next="useOnBoarding.showNext"
                            :title="item.title"
                            :description="item.description"
                            @nextClick="nextWizard"
                            @prevClick="previousWizard"
                            @onboardingAsideChange="handleOnboardingAsideChange"
                        />
                    </li>

                    <!-- LEVEL 2 -->
                    <li
                        v-if="item.type === 'LEVEL_2'"
                        class="d-menu-list-content relative cursor-pointer font-semibold text-base-70 hyphen"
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
                            class="layout-submenu space-y-[2px]"
                            :class="{
                                open:
                                    activeSubmenus[item.label] ||
                                    item.submenu.some(
                                        (submenu) =>
                                            submenu.onboarding &&
                                            submenu === currentOnboardingItem,
                                    ),
                            }"
                            v-if="
                                activeSubmenus[item.label] ||
                                item.submenu.some(
                                    (submenu) =>
                                        submenu.onboarding &&
                                        submenu === currentOnboardingItem,
                                )
                            "
                            transition:enter="transition-all duration-300 ease-out"
                            transition:enter-start="opacity-0 max-h-0 transform -translate-y-2"
                            transition:enter-end="opacity-100 max-h-[10000px] transform translate-y-0"
                            transition:leave="transition-all duration-200 ease-in"
                            transition:leave-start="opacity-100 max-h-[10000px] transform translate-y-0"
                            transition:leave-end="opacity-0 max-h-0 transform -translate-y-2"
                        >
                            <template
                                v-for="(submenu, ind) in item.submenu"
                                :key="ind"
                            >
                                <li
                                    class="d-menu-list-content relative cursor-pointer font-semibold text-base-70 hyphen"
                                >
                                    <router-link
                                        :to="submenu.to"
                                        :class="[
                                            checkActiveRoute(submenu)
                                                ? 'bg-primary-20 text-primary-100 '
                                                : '',
                                            submenu === currentOnboardingItem
                                                ? 'bg-primary-20'
                                                : '',
                                        ]"
                                        class="flex items-center gap-4 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
                                    >
                                        <span class="layout-menuitem-text">{{
                                            submenu.label
                                        }}</span>
                                    </router-link>
                                    <OnboardingToolTip
                                        v-if="
                                            (submenu ===
                                                currentOnboardingItem) &
                                            useOnBoarding.isAsideMenuOnboarding
                                        "
                                        :previous="previousWizard"
                                        :next="nextWizard"
                                        :title="submenu.title"
                                        :description="submenu.description"
                                        @nextClick="nextWizard"
                                        @onboardingAsideChange="
                                            handleOnboardingAsideChange
                                        "
                                        @prevClick="previousWizard"
                                    />
                                </li>
                            </template>
                        </ul>
                    </li>
                </template>
                <li class="group relative">
                    <div
                        @click="agenciesToggler = !agenciesToggler"
                        class="fixed agency-toggle-button bottom-0 w-[240px] z-[9999999] bg-[#EEF4F9] border-t border-base-30 cursor-pointer font-semibold text-base-70 hyphen"
                    >
                        <span
                            class="flex items-center justify-between transition-all duration-300 rounded-lg ease-in-out py-2.5 mt-1 mb-2 px-3 hover:text-primary-100 hover:bg-primary-20 group"
                        >
                            <span class="inline-flex items-center gap-3">
                                <span
                                    class="text-base-50 group-hover:text-primary-100 transition-all duration-300 ease-in-out scale-100 group-hover:scale-110 icon"
                                >
                                    <LayoutAltSvg />
                                </span>
                                <span class="layout-menuitem-text"
                                    >Choose Workspace</span
                                >
                            </span>
                            <span
                                class="text-base-50 rotate-90 group-hover:text-primary-100 transition-transform duration-300"
                            >
                                <ChevronDownSvg />
                            </span>
                        </span>
                    </div>
                    <ul
                        v-if="agenciesToggler"
                        class="fixed agencies-toggler w-[250px] max-h-[490px] small-scroll overflow-y-auto transition-all duration-300 ease-linear bottom-2 p-1 [box-shadow:_0px_8px_24px_0px_rgba(16,_24,_40,_0.10)] bg-white rounded-lg left-[260px]"
                    >
                        <li class="mb-1">
                            <span
                                class="block text-base-50 pt-2.5 px-3 text-[12px] font-medium"
                            >
                                WORKSPACE
                            </span>
                        </li>
                        <li
                            v-for="(agency, index) in agencies"
                            :key="agency.id"
                        >
                            <a
                                href="#"
                                @click.prevent="switchUserAgency(agency, index)"
                                :class="
                                    userAgency?.id === agency.id
                                        ? 'bg-[#F8F8FA]'
                                        : ''
                                "
                                class="flex items-center gap-4 transition-all font-medium duration-300 rounded ease-in-out py-3 px-3 hover:bg-[#F8F8FA]"
                            >
                                <spinner-svg1
                                    v-if="switch_agency_submitting === index"
                                    class="mt-0.5"
                                />{{ agency.title }}
                            </a>
                        </li>
                        <li class="border-t border-base-30">
                            <button
                                @click.prevent="addNewAgency"
                                class="inline-flex block transition-all duration-300 font-medium rounded ease-in-out py-3 px-3 text-primary-100 underline underline-offset-4 hover:underline-offset-[6px]"
                            >
                                <SpinnerSvg1
                                    v-if="add_agency_submitting"
                                    class="mt-0.5 mr-1"
                                />
                                Create New
                            </button>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </aside>
</template>

<style lang="scss" scoped>
// .d-menu-list-content:hover .icon {
//     animation: pulse 1s infinite;
// }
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
    @apply px-4 ml-6 relative;

    &:before {
        @apply absolute content-[''] top-2 -left-1 bottom-7 w-0.5 bg-[#DBE9F4] rounded;
    }

    li {
        @apply relative;

        &:before {
            content: "";
            position: absolute;
            height: 14px;
            width: 14px;
            will-change: width;
            transition: width 0.9s ease-in-out;
            top: calc(50% - 2px);
            transform: translateY(-50%);
            left: -21px;
            background: url("data:image/svg+xml,%3Csvg width='16' height='8' viewBox='0 0 16 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.68011 1.01891C2.22909 3.6471 5.79766 8.43378 15.6801 6.55489' stroke='%23DBE9F4' stroke-width='2'/%3E%3C/svg%3E%0A")
                no-repeat 50% 50%/100% auto;
        }
    }
}

.d-menu-list .layout-submenu :has(.router-link-exact-active) {
    display: block !important;
}
.layout-submenu {
    padding-top: 0px;
    padding-bottom: 0px;
}

.layout-submenu.open {
    padding-top: 8px;
    padding-bottom: 8px;
}
</style>
