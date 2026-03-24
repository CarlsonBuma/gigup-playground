'use strict';
import { defineStore } from "pinia";

const useUserStore = defineStore('user', {
    state: () => ({
        access: {
            authenticated: false,   // Access to memberarea
            tokens: []              // Access to features
        },
        
        user: {
            id: 0,
            name: 'User',
            avatar_src: '',
            email: '',
        },

        // App-Shortcut Entities
        shortcuts: []               
    }),
    
    actions: {

        // User Session
        setUser(userID, userName, userAvatarSrc, userEmail) {
            this.access.authenticated = true;
            this.user.id = userID;
            this.user.name = userName;
            this.user.avatar_src = userAvatarSrc;
            this.user.email = userEmail;
        },
        
        removeSession() {
            this.user = {};
            this.access.authenticated = false;
            this.access.tokens = {};
        },

        // Access to Features
        setAccessToken(access) {
            if(!access?.access_token) return;
            this.access.tokens[access.access_token] = access
        },

        removeAccessToken(accessToken) {
            this.access.tokens[accessToken] = null;
        },

        // Shortcuts
        setShortcuts(shortcuts) {
            this.shortcuts = shortcuts
        },

        addShortcut(shortcut) {
            this.shortcuts.unshift(shortcut)
        },

        removeShortcut(id) {
            this.shortcuts.forEach((shortcut, index) => {
                if(shortcut.id === id)
                    this.shortcuts.splice(index, 1)
            })
        }
    }
});

export default useUserStore
