'use strict';
import store from "src/stores/user.js";

const routesAuth = [
    {
        path: '/',
        component: () => import('src/layouts/InitialLayout.vue'),
        
        children: [

            {   // Authenticate Client
                path: "login",
                name: "UserLogin",
                component: () => import('src/pages/auth/UserLogin.vue'),
            },
            
            {   // User Account Settings
                path: "account/settings",
                name: "UserAccount",
                component: () => import('src/pages/auth/UserAccount.vue'),
                beforeEnter: (to, from, next) => {
                    if (!store().access.authenticated) next('/');
                    else next();
                },
            }, 
            
            {   // Registration
                path: "account/register",
                name: "CreateAccount",
                component: () => import('src/pages/auth/UserRegistration.vue'),
            }, 
            
            {   // Password Reset
                path: "account/password-reset-request",
                name: "PasswordResetRequest",
                component: () => import('src/pages/auth/PasswordResetRequest.vue'),
            }, {
                path: "account/password-reset/:email/:token",
                name: "PasswordReset",
                component: () => import('src/pages/auth/PasswordReset.vue'),
            }, 
            
            {   // Email Verification
                path: "account/email-verification-request/:email",
                name: "EmailVerificationRequest",
                component: () => import('src/pages/auth/EmailVerificationRequest.vue'),
            }, {
                path: "account/email-verification/:id/:token",
                name: "EmailVerification",
                component: () => import('src/pages/auth/EmailVerification.vue'),
            }, 
            
            {   // Transfer Account
                path: "account/transfer/:id/:token/:email",
                name: "TransferAccount",
                component: () => import('src/pages/auth/TransferAccount.vue'),
            }
        ]
    },
];

export default routesAuth;
