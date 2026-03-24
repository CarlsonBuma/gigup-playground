<template>
    <router-view 
        :render="loading"
        @addCommunity="(community) => communitiesExample.push(community)"
        @deleteCommunity="(community) => deleteCommunity(community)"
        @setSession="(redirect) => authUser(redirect)"
        @removeSession="removeSession()"
        :class="{
            'bg-bright': !$q.dark.isActive,
            'bg-dark': $q.dark.isActive
        }"
    />
</template>

<script>
import { ref } from 'vue';

export default {
    name: 'app',

    setup () {
        return {
            loading: ref(false)
        }
    },

    mounted() {
        // this.authUser()    
    },
    
    methods: {

        async authUser(redirect) {

            // Check if already authorized user
            if(this.$user?.access?.authenticated) return;

            try {
                // CSRF-Cookie from Laravel Sanctum
                // see "/boot/axios.js
                this.$toast.load()

                // Fetch Data
                const auth = await this.$axios.get('/api/authorize')
                const communitties = await this.$axios.get("api/user/communities")

                // Initialize Session Storage
                const user = auth.data.user;
                this.$user.setUser(
                    user.id,
                    user.name,
                    user.avatar,
                    user.email
                )

                // Set App Access
                // Define Access Tokens within .env-file
                auth.data?.access_tokens.forEach(access => {
                    this.$user.setAccessToken(access)
                });

                // Shortcuts
                this.$user.setShortcuts(communitties.data.communities)

                // Start Session
                this.$toast.done()
                if(redirect) this.$router.push(redirect)
                else this.$router.push('/')
            } catch {
                const target = redirect 
                    ? '/login?redirect=' + encodeURIComponent(redirect)
                    : '/login';

                this.$toast.done()
                this.$router.push(target);
            }
        },

        async removeSession() {
            try {
                this.$toast.load()
                const response = await this.$axios.post('/logout')
                this.$toast.success(response.data.message)
                this.$user.removeSession()
                this.$router.push('/')
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        showLogs() {
            console.log('quasar', this.$q);
            console.log('axios', this.$axios);
            console.log('env', this.$env);
            console.log('user-store', this.$user);
            console.log('toast', this.$toast);
        }
    }
}
</script>