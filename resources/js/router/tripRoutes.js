import checkPermission from "@/middleware/checkPermission.js";

function importFromTripsDir(dir, pageName) {
    return () =>
        import(`../pages/Trips/${dir}/${pageName}.vue`).then(
            (m) => m.default || m,
        );
}
function importFromTripsSettingDir(dir, pageName) {
    return () =>
        import(`../pages/Trips/Setting/${dir}/${pageName}.vue`).then(
            (m) => m.default || m,
        );
}

function importFromTrips(pageName) {
    return () =>
        import(`../pages/Trips/${pageName}.vue`).then((m) => m.default || m);
}

export default [
    {
        path: "/tours/info/settings",
        name: "tripinfo",
        component: importFromTripsDir("TripInfo", "Index"),
        meta: {
            title: "Tour Info",
        },
    },
    {
        path: "/activity-listing",
        name: "activity-listing",
        component: importFromTripsDir("Activity", "Index"),
        meta: {
            title: "Activity",
        },
    },
    {
        path: "/tours/activities/create",
        name: "create-activity",
        component: importFromTripsDir("Activity", "Create"),
        meta: {
            title: "Create-Activity",
        },
    },
    {
        path: "/tours/activities/edit/:slug",
        name: "update-activity",
        component: importFromTripsDir("Activity", "Create"),
        meta: {
            title: "Update-Activity",
        },
    },
    {
        path: "/tours/destinations/create",
        name: "create-destination",
        component: importFromTripsDir("Destination", "Create"),
        meta: {
            title: "Create-Destination",
        },
    },
    {
        path: "/tours/destinations/edit/:slug",
        name: "update-destination",
        component: importFromTripsDir("Destination", "Update"),
        meta: {
            title: "Update-Destination",
        },
    },
    {
        path: "/tours/difficulties/settings",
        name: "difficulty-level",
        component: importFromTripsDir("Setting", "DifficultyLevel"),
        meta: {
            title: "Difficulty Level",
        },
    },
    {
        path: "/tour-listing",
        name: "tour-listing",
        component: importFromTrips("TripsList"),
        meta: {
            title: "All Tours",
            middleware: [checkPermission],
            permissions: ["manage_tours"],
        },
    },
    {
        path: "/tours/create",
        name: "trips-create",
        component: importFromTrips("Create"),
        meta: {
            title: "Create Tours",
            middleware: [checkPermission],
            permissions: ["manage_tours"],
        },
    },
    {
        path: "/tours/edit/:slug",
        name: "trips-edit",
        component: importFromTrips("Edit"),
        meta: {
            title: "Edit Tours",
            middleware: [checkPermission],
            permissions: ["manage_tours"],
        },
    },
    {
        path: "/tours/trip-itinerary",
        name: "trip-itinerary",
        component: importFromTrips("TripItinerarySetting"),
        meta: {
            title: "Trip Itinerary",
        },
    },
    {
        path: "/tours/trip-include-exclude",
        name: "trip-include-exclude",
        component: importFromTrips("TripIncludesSetting"),
        meta: {
            title: "Trip Include-Exclude",
        },
    },
    {
        path: "/tours/trip-map",
        name: "trip-map",
        component: importFromTrips("TripMapSetting"),
        meta: {
            title: "Trip Map",
        },
    },
    {
        path: "/site/seo/settings",
        name: "seo",
        component: importFromTripsDir("Setting", "Seo"),
        meta: {
            title: "SEO",
        },
    },
    {
        path: "/notifications/settings",
        name: "notifications",
        component: importFromTripsSettingDir("Email", "Index"),
        meta: {
            title: "Notifications",
        },
    },
    {
        path: "/tours/settings/miscellaneous",
        name: "miscellaneous",
        component: importFromTripsDir("Setting", "Miscellaneous"),
        meta: {
            title: "Miscellaneous",
        },
    },
    {
        path: "/tours/trip-name",
        name: "trip-name",
        component: importFromTrips("TripDetail"),
        meta: {
            title: "Trip Detail",
        },
    },
    {
        path: "/destination-listing",
        name: "destination-listing",
        component: importFromTripsDir("Destination", "Index"),
        meta: {
            title: "Destination",
        },
    },
    {
        path: "/tours/settings/currency",
        name: "currency-setting",
        component: importFromTrips("CurrencySetting"),
        meta: {
            title: "Currency",
        },
    },
    {
        path: "/tours/settings/block-dates",
        name: "block-dates",
        component: importFromTrips("BlockDates"),
        meta: {
            title: "Block Dates",
        },
    },

    {
        path: "/tours/settings/price-categories",
        name: "trip-pricing-category",
        component: importFromTripsDir("Setting", "PriceCategory"),
        meta: {
            title: "Pricing Category",
            auth: true,
        },
    },
    {
        path: "/tours/extra-services/settings",
        name: "trip-extra-services",
        component: importFromTripsSettingDir("ExtraServices", "Index"),
        meta: {
            title: "Add-ons",
            auth: true,
        },
    },
    {
        path: "/tours/extra-services/create",
        name: "trip-extra-services-create",
        component: importFromTripsSettingDir("ExtraServices", "Create"),
        meta: {
            title: "Create- Add-ons",
            auth: true,
        },
    },
    {
        path: "/tours/extra-services/edit/:slug",
        name: "trip-extra-services-edit",
        component: importFromTripsSettingDir("ExtraServices", "Update"),
        meta: {
            title: "Update - Add-ons",
            auth: true,
        },
    },
    {
        path: "/tours/global-room-setting",
        name: "trip-global-room-setting",
        component: importFromTripsSettingDir("GlobalRoomSetting", "Index"),
        meta: {
            title: "Global Room Setting",
            auth: true,
        },
    },
    {
        path: "/media-listing",
        name: "media",
        component: () => import("../pages/Gallery/Index.vue"),
        meta: {
            title: "Media",
        },
    },
    {
        path: "/deposit-payment",
        name: "deposit-payment",
        component: importFromTripsDir("Setting", "DepositPayment"),
        meta: {
            title: "Deposit Payment",
        },
    },
];
