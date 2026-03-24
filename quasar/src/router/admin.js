'use strict';
import store from "src/stores/user.js";

const fallBackRouteBackpanel = '/';
const routesAdmin = [
    {
        path: '/admin',
        component: () => import('src/layouts/AdminLayout.vue'),
        beforeEnter: (to, from, next) => {
            if (!store().access.tokens[process.env.APP_ACCESS_ADMIN]) next(fallBackRouteBackpanel);
            else next();
        },
        
        children: [
            {
                path: '',
                name: 'Dashboard',
                component: () => import('src/pages/admin/Dashboard.vue'),
                
            }, {
                path: 'newsfeed',
                name: 'Newsfeeder',
                component: () => import('src/pages/admin/Newsfeeder.vue'),
            }, {
                path: 'access',
                name: 'AdminAccessManagement',
                component: () => import('src/pages/admin/AccessManagement.vue'),
            }
        ]
    },
];

export default routesAdmin;
