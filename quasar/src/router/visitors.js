'use strict';

const routesVisitors = [
    {
        path: '/',
        component: () => import('src/layouts/InitialLayout.vue'),
        children: [
            {   // Website
                path: 'welcome',
                name: 'IndexPage',
                component: () => import('src/pages/IndexPage.vue'),
            }, {
                path: "about",
                name: "WebAbout",
                component: () => import('src/pages/visitor/WebAbout.vue'),
            }, {
                path: "newsfeed",
                name: "WebNewsfeed",
                component: () => import('src/pages/visitor/WebNewsfeed.vue'),
            }, {
                path: "legal",
                name: "WebLegal",
                component: () => import('src/pages/visitor/WebLegal.vue'),
            } 
        ]
    },
];

export default routesVisitors;
