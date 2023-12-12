function importPage(pageName) {
    return () => import(`../pages/${pageName}.vue`).then((m) => m.default || m);
}

let routes = [
    {
        path: "/",
        name: "login",
        component: importPage("Login"),
        meta: {
            title: "Login",
        },
    },
    {
        path: "/register",
        name: "register",
        component: importPage("Register"),
        meta: {
            title: "Register",
        },
    },
    {
        path: "/verify-email",
        name: "verify-email",
        component: importPage("VerifyEmail"),
        meta: {
            title: "Verify Email",
            middleware: "auth",
        },
    },
    {
        path: "/agency-info",
        name: "agency-details",
        component: importPage("LoginAgency"),
        meta: {
            title: "Agency Informations",
            middleware: "auth",
        },
    },
    {
        path: "/change-password",
        name: "change-password",
        component: importPage("ChangePassword"),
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
];

export default routes;
