<template>

    <q-list>

        <q-item class="q-py-md">
            <q-item-section avatar>
                <q-img 
                    fit="fill" 
                    loading="eager"
                    size="12px"
                    :ratio="1" 
                    src="/icons/icon-180.png"
                    alt="localbeat-logo"
                ></q-img>
            </q-item-section>
            <q-item-section>
                <q-item-label overline>{{ $env.APP_NAME }}</q-item-label>
                <q-item-label caption>The Webapp Playground</q-item-label>
            </q-item-section>
        </q-item>
        <q-separator />
        
        <!-- Main -->
        <q-item 
            clickable 
            class="text-primary"
            v-close-popup 
            @click="$router.push('/user/dashboard')"
            :disable="!$user?.access?.authenticated"
        >
            <q-item-section avatar>
                <q-icon name="share_location" />
            </q-item-section>
            <q-item-section>
                <span class="cursor-pointer">Dashboard</span>
            </q-item-section>
        </q-item>

        <!-- Main -->
        <q-item 
            clickable 
            v-close-popup 
            @click="$router.push('/community/memberships')"
            v-if="$user?.access?.authenticated"
        >
            <q-item-section avatar>
                <q-icon name="interests" />
            </q-item-section>
            <q-item-section>
                <span class="cursor-pointer">Memberships</span>
            </q-item-section>
        </q-item>

        <!-- My Community -->
        <q-item v-if="$user?.access?.authenticated">
            <q-item-section>
                <q-item-label caption>
                    My Community
                </q-item-label>
            </q-item-section>
        </q-item>
        <q-separator v-if="$user?.access?.authenticated" />
        <q-item 
            clickable 
            v-close-popup 
            @click="$router.push('/community/dashboard')"
            v-if="$user?.access?.authenticated"
        >
            <q-item-section avatar>
                <q-icon name="diversity_1" />
            </q-item-section>
            <q-item-section>
                <span class="cursor-pointer">My Community</span>
            </q-item-section>
        </q-item>
        <q-item 
            clickable 
            v-close-popup 
            @click="$router.push('/event/dashboard')"
            v-if="$user?.access?.authenticated"
        >
            <q-item-section avatar>
                <q-icon name="share_location" color="primary" />
            </q-item-section>
            <q-item-section>
                <span class="cursor-pointer">Promote Events</span>
            </q-item-section>
        </q-item>

        <!-- Login -->
        <q-item 
            clickable 
            v-close-popup 
            @click="$emit('setSession')" 
            v-if="!$user?.access?.authenticated"
        >
            <q-item-section avatar>
                <q-icon name="login" />
            </q-item-section>
            <q-item-section>
                <span class="q-ml-xs cursor-pointer">Login</span>
            </q-item-section>
        </q-item>
        
        <!-- Account -->
        <q-item v-if="$user?.access?.authenticated">
            <q-item-section>
                <q-item-label caption>
                    My Account
                </q-item-label>
            </q-item-section>
        </q-item>
        <q-separator v-if="$user?.access?.authenticated"/>
        <q-item 
            clickable
            v-if="$user?.access?.authenticated"
            @click="$router.push('/account/settings')"  
        >
            <q-item-section avatar>
                <q-icon name="settings" />
            </q-item-section>
            <q-item-section>
                <q-item-label>Settings</q-item-label>
            </q-item-section>
        </q-item>

        <!-- Logout -->
        <q-item 
            clickable
            v-if="$user?.access?.authenticated"
            @click="$emit('removeSession')"
        >
            <q-item-section avatar>
                <q-icon name="logout" />
            </q-item-section>
            <q-item-section>
                <q-item-label>Logout</q-item-label>
            </q-item-section>
        </q-item>

        <!-- Admin -->
        <!-- Backpanel -->
        <q-item 
            clickable v-ripple
            v-if="$user.access?.tokens[accessTokenAdmin]" 
            @click="$router.push('/admin')"
        >
            <q-item-section avatar>
                <q-icon name="admin_panel_settings" class="q-mr-sm" />
            </q-item-section>
            <q-item-section>
                <q-item-label>Backpanel</q-item-label>
            </q-item-section>
        </q-item>

        <!-- About -->
        <q-item>
            <q-item-section>
                <q-item-label caption>
                    About
                </q-item-label>
            </q-item-section>
        </q-item>
        <q-separator />
        <q-item clickable v-close-popup @click="$router.push('/welcome')">
            <q-item-section avatar>
                <q-icon name="compost" />
            </q-item-section>
            <q-item-section>
                <span class="q-ml-xs cursor-pointer">Welcome</span>
            </q-item-section>
        </q-item>
        <q-item clickable v-close-popup @click="$router.push('/about')">
            <q-item-section avatar>
                <q-icon name="store" />
            </q-item-section>
            <q-item-section>
                <span class="q-ml-xs cursor-pointer">About us</span>
            </q-item-section>
        </q-item>
        <q-item clickable v-close-popup @click="$router.push('/newsfeed')">
            <q-item-section avatar>
                <q-icon name="feed" />
            </q-item-section>
            <q-item-section>
                <span class="q-ml-xs cursor-pointer">Newsfeed</span>
            </q-item-section>
        </q-item>
        <q-item clickable v-close-popup @click="$router.push('/legal')">
            <q-item-section avatar>
                <q-icon name="policy" />
            </q-item-section>
            <q-item-section>
                <span class="q-ml-xs cursor-pointer">Legal &amp; Compliance</span>
            </q-item-section>
        </q-item>
    </q-list>

</template>

<script>
export default {
    name: 'NavUser',
    props: {
        title: String,
    },

    emits: [
        'setSession',
        'removeSession',
    ],

    setup() {
        return {
            accessTokenAdmin: process.env.APP_ACCESS_ADMIN,
        };
    },

    methods: {
        //
    }
};
</script>
