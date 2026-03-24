'use strict';
import store from "src/stores/user.js";

const routesUser = [

    {   // Events
        path: '/event',
        component: () => import('src/layouts/InitialLayout.vue'),
        beforeEnter: (to, from, next) => {
            if (!store().access.authenticated) {
                next({
                    path: '/login',
                    query: { redirect: to.fullPath }
                });
            } else {
                next();
            }
        },

        children: [
            {
                path: "dashboard",
                name: "EventDashboard",
                component: () => import('src/pages/user/events/EventDashboard.vue'),
            },
        ]
    },
    
    {   // Community
        path: '/community',
        component: () => import('src/layouts/InitialLayout.vue'),
        beforeEnter: (to, from, next) => {
            if (!store().access.authenticated) {
                next({
                    path: '/login',
                    query: { redirect: to.fullPath }
                });
            } else {
                next();
            }
        },

        children: [
            {
                path: "memberships",
                name: "CommunityMemberships",
                component: () => import('src/pages/user/community/CommunityMemberships.vue'),
            },
            {
                path: "dashboard",
                name: "CommunityDashboard",
                component: () => import('src/pages/user/community/CommunityDashboard.vue'),
            },  
            {
                path: "join/:token",
                name: "CommunityAccess",
                component: () => import('src/pages/user/community/CommunityAccess.vue'),
            },
        ]
    }, 
    
    {   // User Settings
        path: '/user',
        component: () => import('src/layouts/InitialLayout.vue'),
        beforeEnter: (to, from, next) => {
            if (!store().access.authenticated) next('/');
            else next();
        },
        
        children: [

            {   // User Account Settings
                path: "dashboard",
                redirect: "/user/map"
            },

            {   // Leaflet Maps
                path: "map",
                name: "UserMap",
                component: () => import('src/pages/user/UserMap.vue'),
            }, 

            {   // Form Editing Init
                path: "formeditor",
                name: "UserFormEditor",
                component: () => import('src/pages/user/UserFormEditor.vue'),
            }, 
        ]
    }
]

export default routesUser;
