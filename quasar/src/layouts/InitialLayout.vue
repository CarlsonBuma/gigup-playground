<template>
    <q-layout view="lHh LpR lff">
        
        <!-- Header -->
        <q-header 
            :class="{
                'bg-dark': $q.dark.isActive,
                'bg-design shadow-4': !$q.dark.isActive,
            }"
        >
            <q-toolbar>
                <NavHead 
                    :render="render"
                    @logoClick="toggleDrawerLeft" 
                    @setSession="(redirect) => $emit('setSession', redirect)"
                />
                <q-separator color="white" />
            </q-toolbar>
        </q-header>

        <!-- Leftdrawer-->
        <q-drawer
            v-model="showDrawerLeft"
            show-if-above
            bordered
        >
            <NavApp 
                @setSession="(redirect) => $emit('setSession', redirect)"
                @removeSession="$emit('removeSession')"
            />
        </q-drawer>

        <!-- Content -->
        <q-page-container>
            <router-view 
                :render="render"
                @addCommunity="(community) => $emit('addCommunity', community)"
                @deleteCommunity="(community) => $emit('deleteCommunity', community)"
                @setSession="(redirect) => $emit('setSession', redirect)"
                @removeSession="$emit('removeSession')"
            />
        </q-page-container>

        <!-- Cookies -->
        <CookieConsent />
    </q-layout>
</template>

<script>
import { defineComponent, ref } from 'vue'
import NavHead from './navigation/NavHead.vue'
import NavApp from './navigation/NavApp.vue'
import CookieConsent from 'components/plugins/CookieConsent.vue'

export default defineComponent({
    name: 'InitialLayout',
    components: {
        NavHead, NavApp, CookieConsent
    },

    props: {
        render: Boolean,
    },

    emits: [
        'addCommunity',
        'deleteCommunity',
        'setSession',
        'removeSession'
    ],

    setup () {
        const showDrawerLeft = ref(false)
        const toggleDrawerLeft = () => {
            showDrawerLeft.value = !showDrawerLeft.value
        }

        return {
            showDrawerLeft,
            toggleDrawerLeft
        }
    },

    methods: {
        //
    },
})
</script>
