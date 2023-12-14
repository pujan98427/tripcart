function importPage(pageName) {
    return () => import(`../pages/${pageName}.vue`).then((m) => m.default || m);
}

function importFromTrips(dir,pageName) {
    return () => import(`../pages/Trips/${dir}/${pageName}.vue`).then((m) => m.default || m);
}

export default [
    {
        path: "/trip-activities",
        name: "activity",
        component: importFromTrips('Activity','Index'),
        meta: {
            title: 'Activity'
        }
    }
];
