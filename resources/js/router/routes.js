import tripRoutes from './tripRoutes.js';
import {
    importPage,
    importPageFromDir,
} from '@/composables/useRouteImporter.js';

// function importPage(pageName) {
//     return () => import(`../pages/${pageName}.vue`).then((m) => m.default || m);
// }

let routes = [
    {
        path: '/',
        name: 'login',
        component: importPageFromDir('Auth', 'Login'),
        meta: {
            title: 'Login',
            auth: false,
        },
    },
    {
        path: '/register',
        name: 'register',
        component: importPageFromDir('Auth', 'Register'),
        meta: {
            title: 'Register',
            auth: false,
        },
    },
    {
        path: '/verify-email',
        name: 'verify-email',
        component: importPageFromDir('Auth', 'VerifyEmail'),
        meta: {
            title: 'Verify Email',
            auth: true,
        },
    },
    {
        path: '/agency-info',
        name: 'agency-details',
        component: importPageFromDir('Auth', 'LoginAgency'),
        meta: {
            title: 'Agency Information',
            auth: true,
        },
    },
    {
        path: '/change-password',
        name: 'change-password',
        component: importPageFromDir('Auth', 'ChangePassword'),
        meta: {
            title: 'Change Password',
            auth: true,
        },
    },
    {
        path: '/dashboard',
        name: 'dashboard',
        component: importPage('Dashboard'),
        meta: {
            title: 'Dashboard',
            auth: true,
        },
    },
    {
        path: '/integration',
        name: 'integration',
        component: importPage('Integration'),
        meta: {
            title: 'Integration',
            auth: true,
        },
    },
    {
        path: '/integration/integration-detail',
        name: 'integration-detail',
        component: importPage('IntegrationDetail'),
        meta: {
            title: 'Integration Detail',
            auth: true,
        },
    },
    {
        path: '/checkout',
        name: 'checkout',
        component: importPage('Checkout'),
        meta: {
            title: 'Checkout',
            auth: true,
        },
    },
    {
        path: '/payment-gateways',
        name: 'payment-gateways',
        component: importPageFromDir('PaymentGateway', 'Index'),
        meta: {
            title: 'Payment Gateway',
            auth: true,
        },
    },
    {
        path: '/payment-gateways/configure/:paymentGatewayType',
        name: 'payment-gateways-configure',
        component: importPageFromDir('PaymentGateway', 'Configure'),
        meta: {
            title: 'Payment Gateway Configure',
            auth: true,
        },
    },
    {
        path: '/payment-unsuccessful',
        name: 'payment-unsuccessful',
        component: importPage('PaymentUnsuccessful'),
        meta: {
            title: 'Checkout Unsuccessful',
            auth: true,
        },
    },
    {
        path: '/payment-successful',
        name: 'payment-successful',
        component: importPage('PaymentSuccessful'),
        meta: {
            title: 'Checkout Successful',
            auth: true,
        },
    },

];

routes = [...routes, ...tripRoutes];

export default routes;
