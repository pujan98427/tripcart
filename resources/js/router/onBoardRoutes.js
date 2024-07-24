import Index from "@/pages/Auth/OnBoard/Index.vue";
import AgencyInfo from "@/pages/Auth/OnBoard/AgencyInfo.vue";
const routes = [
    {
        path: "/test",
        component: Index,
        children: [
            { path: "/test", component: AgencyInfo },

        ],
    },
];
export default routes;
