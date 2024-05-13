import {
    importPage,
    importPageFromDir,
} from "@/composables/useRouteImporter.js";

import tripRoutes from "./tripRoutes.js";

let routes = [
    {
        path: "/",
        name: "login",
        component: importPageFromDir("Auth", "Login"),
        meta: {
            title: "Login",
            auth: false,
        },
    },
    {
        path: "/register",
        name: "register",
        component: importPageFromDir("Auth", "Register"),
        meta: {
            title: "Register",
            auth: false,
        },
    },
    {
        path: "/verify-email",
        name: "verify-email",
        component: importPageFromDir("Auth", "VerifyEmail"),
        meta: {
            title: "Verify Email",
            auth: true,
        },
    },
    {
        path: "/agency-info",
        name: "agency-details",
        component: importPageFromDir("Auth", "LoginAgency"),
        meta: {
            title: "Agency Information",
            auth: true,
        },
    },
    {
        path: "/change-password",
        name: "change-password",
        component: importPageFromDir("Auth", "ChangePassword"),
        meta: {
            title: "Change Password",
            auth: true,
        },
    },
    {
        path: "/dashboard",
        name: "dashboard",
        component: importPage("Dashboard"),
        meta: {
            title: "Dashboard",
            auth: true,
        },
    },
    {
        path: "/domain-setting",
        name: "domain-setting",
        component: importPage("DomainSetting"),
        meta: {
            title: "Domain Setting",
            auth: true,
        },
    },

    {
        path: "/checkout",
        name: "checkout",
        component: importPage("Checkout"),
        meta: {
            title: "Checkout",
            auth: true,
        },
    },
    {
        path: "/integration",
        name: "payment-gateways",
        component: importPageFromDir("PaymentGateway", "Index"),
        meta: {
            title: "Integration",
            auth: true,
        },
    },
    {
        path: "/editor",
        name: "editor",
        component: importPageFromDir("Editor", "Index"),
        meta: {
            title: "Editor",
            auth: true,
        },
    },
    {
        path: "/integration",
        name: "payment-gateways",
        component: importPageFromDir("PaymentGateway", "Index"),
        meta: {
            title: "Integration",
            auth: true,
        },
    },
    {
        path: "/navigations",
        name: "navigation",
        component: importPageFromDir("Navigation", "Index"),
        meta: {
            title: "Navigation",
            auth: true,
        },
    },
    {
        path: "/navigations/create",
        name: "navigation-create",
        component: importPageFromDir("Navigation", "Create"),
        meta: {
            title: "Navigation",
            auth: true,
        },
    },
    {
        path: "/navigations/edit/:slug",
        name: "navigation-update",
        component: importPageFromDir("Navigation", "Edit"),
        meta: {
            title: "Navigation",
            auth: true,
        },
    },
    {
        path: "/integration/configure/:paymentGatewayType",
        name: "payment-gateways-configure",
        component: importPageFromDir("PaymentGateway", "Configure"),
        meta: {
            title: "Payment Gateway Configure",
            auth: true,
        },
    },
    {
        path: "/bookings",
        name: "booking-report",
        component: importPageFromDir("Booking", "Index"),
        meta: {
            title: "Booking Report",
        },
    },
    {
        path: "/bookings/:slug",
        name: "single-booking-report",
        component: importPageFromDir("Booking", "Show"),
        meta: {
            title: "Booking Report",
        },
    },
    {
        path: "/payment-unsuccessful",
        name: "payment-unsuccessful",
        component: importPage("PaymentUnsuccessful"),
        meta: {
            title: "Checkout Unsuccessful",
            auth: true,
        },
    },
    {
        path: "/payment-successful",
        name: "payment-successful",
        component: importPage("PaymentSuccessful"),
        meta: {
            title: "Checkout Successful",
            auth: true,
        },
    },
    {
        path: "/:pathMatch(.*)*",
        redirect: "/404",
    },
    {
        name: "404",
        path: "/404",
        component: importPage("404"),
        meta: {
            title: "404 - Not Found",
            auth: false,
        },
    },
    {
        path: "/page",
        name: "page",
        component: importPageFromDir("Page", "Index"),
        meta: {
            title: "Pages",
        },
    },
    {
        path: "/page/create",
        name: "page-create",
        component: importPageFromDir("Page", "Create"),
        meta: {
            title: "Pages",
        },
    },
    {
        path: "/post",
        name: "post",
        component: importPageFromDir("Post", "Index"),
        meta: {
            title: "Post",
        },
    },
    {
        path: "/post/create",
        name: "post-create",
        component: importPageFromDir("Post", "Create"),
        meta: {
            title: "Post",
        },
    },
    {
        path: "/post/edit/:slug",
        name: "update-post",
        component: importPageFromDir("Post", "Create"),
        meta: {
            title: "Update Post",
        },
    },
    {
        path: "/post-category",
        name: "post-category",
        component: importPageFromDir("PostCategory", "Index"),
        meta: {
            title: "Post Category",
        },
    },
    {
        path: "/post-category/create",
        name: "post-category-create",
        component: importPageFromDir("PostCategory", "Create"),
        meta: {
            title: "Post Category",
        },
    },
    {
        path: "/post-category/edit/:slug",
        name: "update-post-category",
        component: importPageFromDir("PostCategory", "Update"),
        meta: {
            title: "Update PostCategory",
        },
    },
];

routes = [...routes, ...tripRoutes];

export default routes;
