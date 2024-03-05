function importPage(pageName) {
    return () => import(`../pages/${pageName}.vue`).then((m) => m.default || m);
}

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
        path: '/trip/settings/info',
        name: 'tripinfo',
        component: importFromTripsDir('TripInfo', 'Index'),
        meta: {
            title: 'Trip Info',
        },
    },
    {
        path: '/trip-activities',
        name: 'activity',
        component: importFromTripsDir('Activity', 'Index'),
        meta: {
            title: 'Activity',
        },
    },
    {
        path: '/trip-activity/create',
        name: 'create-activity',
        component: importFromTripsDir('Activity', 'Create'),
        meta: {
            title: 'Create-Activity',
        },
    },
    {
        path: '/trip-activity/edit/:slug',
        name: 'update-activity',
        component: importFromTripsDir('Activity', 'Create'),
        meta: {
            title: 'Update-Activity',
        },
    },
    {
        path: '/trip-destinations',
        name: 'destination',
        component: importFromTripsDir('Destination', 'Index'),
        meta: {
            title: 'Destination',
        },
    },
    {
        path: '/trip-destination/create',
        name: 'create-destination',
        component: importFromTripsDir('Destination', 'Create'),
        meta: {
            title: 'Create-Destination',
        },
    },
    {
        path: '/trip-destination/edit/:slug',
        name: 'update-destination',
        component: importFromTripsDir('Destination', 'Update'),
        meta: {
            title: 'Update-Destination',
        },
    },
    {
        path: '/trip/settings/difficulties',
        name: 'difficulty-level',
        component: importFromTripsDir('Setting', 'DifficultyLevel'),
        meta: {
            title: 'Difficulty Level',
        },
    },
    {
        path: '/trips',
        name: 'trips-list',
        component: importFromTrips('TripsList'),
        meta: {
            title: 'All Trips',
        },
    },
    {
        path: '/trips/create',
        name: 'trips-create',
        component: importFromTrips('Create'),
        meta: {
            title: 'Create Trips',
        },
    },
    {
        path: '/trips/edit/:slug',
        name: 'trips-edit',
        component: importFromTrips('Edit'),
        meta: {
            title: 'Edit Trips',
        },
    },
    {
        path: '/trip/trip-itinerary',
        name: 'trip-itinerary',
        component: importFromTrips('TripItinerarySetting'),
        meta: {
            title: 'Trip Itinerary',
        },
    },
    {
        path: '/trip/trip-include-exclude',
        name: 'trip-include-exclude',
        component: importFromTrips('TripIncludesSetting'),
        meta: {
            title: 'Trip Include-Exclude',
        },
    },
    {
        path: '/trip/trip-map',
        name: 'trip-map',
        component: importFromTrips('TripMapSetting'),
        meta: {
            title: 'Trip Map',
        },
    },
    {
        path: '/trip/settings/seo',
        name: 'seo',
        component: importFromTripsDir('Setting', 'Seo'),
        meta: {
            title: 'SEO',
        },
    },
    {
        path: '/trip/trip-name',
        name: 'trip-name',
        component: importFromTrips('TripDetail'),
        meta: {
            title: 'Trip Detail',
        },
    },
    {
        path: '/trip/list',
        name: 'trip-list',
        component: importFromTrips('TripListing'),
        meta: {
            title: 'Trip Listing',
        },
    },
    {
        path: '/trip/destination',
        name: 'destination-view',
        component: importFromTrips('Destination'),
        meta: {
            title: 'Destination',
        },
    },
    {
        path: '/trip/currency',
        name: 'currency-setting',
        component: importFromTrips('CurrencySetting'),
        meta: {
            title: 'Currency',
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
        path: '/trip/settings/price-categories',
        name: 'trip-pricing-category',
        component: importFromTripsDir('Setting', 'PriceCategory'),
        meta: {
            title: 'Pricing Category',
            auth: true,
        },
    },
    {
        path: '/trip/settings/extra-services/index',
        name: 'trip-extra-services',
        component: importFromTripsSettingDir('ExtraServices', 'Index'),
        meta: {
            title: 'Extra Services',
            auth: true,
        },
    },
    {
        path: '/trip/settings/extra-services/create',
        name: 'trip-extra-services-create',
        component: importFromTripsSettingDir('ExtraServices', 'Create'),
        meta: {
            title: 'Extra Services',
            auth: true,
        },
    },
    {
        path: '/trip/settings/extra-services/edit/:slug',
        name: 'trip-extra-services-edit',
        component: importFromTripsSettingDir('ExtraServices', 'Update'),
        meta: {
            title: 'Update - Extra Services',
            auth: true,
        },
    },
    {
        path: '/media',
        name: 'media',
        component: importFromTripsDir('Gallery', 'Index'),
        meta: {
            title: 'Media',
        },
    },

];
