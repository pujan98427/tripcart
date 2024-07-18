import {
    importPage,
    importPageFromDir,
} from "@/composables/useRouteImporter.js";

import tripRoutes from "./tripRoutes.js";
import accountRoutes from "./accountRoutes.js";

let routes = [
    {
        path: "/login",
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
        path: "/forget-password",
        name: "forget-password",
        component: importPageFromDir("Auth", "ForgetPassword"),
        meta: {
            title: "Forget Password",
            auth: false,
        },
    },
    {
        path: "/password-notification",
        name: "password-notification",
        component: importPageFromDir("Auth", "PasswordNotification"),
        meta: {
            title: "Password Reset Successful",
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
        path: "/account/custom-domain",
        name: "custom-domain",
        component: () => import("../pages/DomainSetting/Index.vue"),
        meta: {
            title: "Custom Domain",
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
        component: importPageFromDir("DomainSetting", "Index"),
        meta: {
            title: "Domain Setting",
            auth: true,
        },
    },
    {
        path: "/features",
        name: "features",
        component: importPageFromDir("Features", "Index"),
        meta: {
            title: "Features",
            auth: true,
        },
    },
    {
        path: "/features/redirection",
        name: "redirection",
        component: importPageFromDir("Features", "ReDirection"),
        meta: {
            title: "Redirection",
            auth: true,
        },
    },
    {
        path: "/features/custom-scripts",
        name: "custom-scripts",
        component: importPageFromDir("Features", "CustomScript"),
        meta: {
            title: "Custom Script",
            auth: true,
        },
    },
    {
        path: "/features/custom-css",
        name: "custom-css",
        component: importPageFromDir("Features", "CustomCss"),
        meta: {
            title: "Custom Css",
            auth: true,
        },
    },
    {
        path: "/features/recaptcha",
        name: "recaptcha",
        component: importPageFromDir("Features", "ReCaptcha"),
        meta: {
            title: "reCaptcha",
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
        path: "/blog-page",
        name: "blog-page",
        component: importPageFromDir("BlogPage", "Index"),
        meta: {
            title: "Blog Pages",
        },
    },
    {
        path: "/blog-page/create",
        name: "blog-page-create",
        component: importPageFromDir("BlogPage", "Create"),
        meta: {
            title: "Blog Pages",
        },
    },
    {
        path: "/blog-page/edit/:slug",
        name: "update-blog-page",
        component: importPageFromDir("BlogPage", "Create"),
        meta: {
            title: "Update Blog Page",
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
    {
        path: "/form/index",
        name: "form",
        component: importPageFromDir("Form", "Index"),
        meta: {
            title: "Form",
        },
    },
    {
        path: "/form/create",
        name: "form-create",
        component: importPageFromDir("Form", "Create"),
        meta: {
            title: "Form Create",
        },
    },{
        path: "/form/:slug/edit",
        name: "form-edit",
        component: importPageFromDir("Form", "Create"),
        meta: {
            title: "Form Create",
        },
    },
    {
        path: "/:pathMatch(.*)*",
        redirect: "/not-found",
    },
    {
        name: "not-found",
        path: "/not-found",
        component: () => import("@/pages/Errors/404.vue"),
        meta: {
            title: "404 - Not Found",
            auth: false,
        },
    },
    {
        name: "forbidden",
        path: "/forbidden",
        component: () => import("@/pages/Errors/403.vue"),
        meta: {
            title: "403 - Forbidden",
            auth: false,
        },
    },
];

routes = [...routes, ...tripRoutes, ...accountRoutes];

export default routes;
