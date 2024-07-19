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
        path: "/tour/settings/info",
        name: "tripinfo",
        component: importFromTripsDir("TripInfo", "Index"),
        meta: {
            title: "Tour Info",
        },
    },
    {
        path: "/tours/activities",
        name: "activity",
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
        path: "/tours/destinations",
        name: "destination",
        component: importFromTripsDir("Destination", "Index"),
        meta: {
            title: "Destination",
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
        path: "/trip/settings/difficulties",
        name: "difficulty-level",
        component: importFromTripsDir("Setting", "DifficultyLevel"),
        meta: {
            title: "Difficulty Level",
        },
    },
    {
        path: "/tours/all",
        name: "trips-list",
        component: importFromTrips("TripsList"),
        meta: {
            title: "All Tours",
        },
    },
    {
        path: "/tours/create",
        name: "trips-create",
        component: importFromTrips("Create"),
        meta: {
            title: "Create Tours",
        },
    },
    {
        path: "/tours/edit/:slug",
        name: "trips-edit",
        component: importFromTrips("Edit"),
        meta: {
            title: "Edit Tours",
        },
    },
    {
        path: "/trip/trip-itinerary",
        name: "trip-itinerary",
        component: importFromTrips("TripItinerarySetting"),
        meta: {
            title: "Trip Itinerary",
        },
    },
    {
        path: "/trip/trip-include-exclude",
        name: "trip-include-exclude",
        component: importFromTrips("TripIncludesSetting"),
        meta: {
            title: "Trip Include-Exclude",
        },
    },
    {
        path: "/trip/trip-map",
        name: "trip-map",
        component: importFromTrips("TripMapSetting"),
        meta: {
            title: "Trip Map",
        },
    },
    {
        path: "/trip/settings/seo",
        name: "seo",
        component: importFromTripsDir("Setting", "Seo"),
        meta: {
            title: "SEO",
        },
    },
    {
        path: "/trip/settings/notifications",
        name: "notifications",
        component: importFromTripsSettingDir("Email", "Index"),
        meta: {
            title: "Notifications",
        },
    },
    {
        path: "/trip/settings/miscellaneous",
        name: "miscellaneouss",
        component: importFromTripsDir("Setting", "Miscellaneous"),
        meta: {
            title: "Miscellaneous",
        },
    },
    {
        path: "/trip/trip-name",
        name: "trip-name",
        component: importFromTrips("TripDetail"),
        meta: {
            title: "Trip Detail",
        },
    },
    {
        path: "/tour/list",
        name: "trip-list",
        component: importFromTrips("TripListing"),
        meta: {
            title: "Trip Listing",
        },
    },
    {
        path: "/trip/destination",
        name: "destination-view",
        component: importFromTrips("Destination"),
        meta: {
            title: "Destination",
        },
    },
    {
        path: "/tour/currency",
        name: "currency-setting",
        component: importFromTrips("CurrencySetting"),
        meta: {
            title: "Currency",
        },
    },
    // {
    //     path: '/trip/activities',
    //     name: 'activities-view',
    //     component: importFromTrips('Activities'),
    //     meta: {
    //         title: 'Activities',
    //     },
    // },
    {
        path: "/trip/settings/price-categories",
        name: "trip-pricing-category",
        component: importFromTripsDir("Setting", "PriceCategory"),
        meta: {
            title: "Pricing Category",
            auth: true,
        },
    },
    {
        path: "/trip/settings/extra-services/index",
        name: "trip-extra-services",
        component: importFromTripsSettingDir("ExtraServices", "Index"),
        meta: {
            title: "Add-ons",
            auth: true,
        },
    },
    {
        path: "/trip/settings/extra-services/create",
        name: "trip-extra-services-create",
        component: importFromTripsSettingDir("ExtraServices", "Create"),
        meta: {
            title: "Create- Add-ons",
            auth: true,
        },
    },
    {
        path: "/trip/settings/extra-services/edit/:slug",
        name: "trip-extra-services-edit",
        component: importFromTripsSettingDir("ExtraServices", "Update"),
        meta: {
            title: "Update - Add-ons",
            auth: true,
        },
    },
    {
        path: "/media",
        name: "media",
        component: () => import("../pages/Gallery/Index.vue"),
        meta: {
            title: "Media",
        },
    },
];
