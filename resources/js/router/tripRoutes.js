function importPage(pageName) {
    return () => import(`../pages/${pageName}.vue`).then((m) => m.default || m);
}

function importFromTripsDir(dir, pageName) {
    return () =>
        import(`../pages/Trips/${dir}/${pageName}.vue`).then(
            (m) => m.default || m,
        );
}
function importFromTrips(pageName) {
    return () =>
        import(`../pages/Trips/${pageName}.vue`).then((m) => m.default || m);
}

export default [
    {
        path: '/trip-activities',
        name: 'activity',
        component: importFromTripsDir('Activity', 'Index'),
        meta: {
            title: 'Activity',
        },
    },
    /*{
        path: "/trips/create",
        name: "trips-create",
        component: importFromTrips('Activity','Index'),
        meta: {
            title: 'Create Trips'
        }
    },*/
];
