<template>

    <PageWrapper 
        :rendering="loading"
        renderText="Connecting..."
    >
        <NoData 
            class="w-card"
            :icon="success ? 'check_circle_outline' : 'dangerous'"
            :text="success ? 'Membership added' : 'Community not found'"
            :color="success ? 'green' : 'red'"
            :cta="success 
                ? 'You have successfully joined this community. You can manage your participation anytime in the Memberships section.'
                : 'The provided token is invalid or has been revoked. Please check the link or request a new invitation.'"
        />
     </PageWrapper>

</template>

<script>
import { ref } from 'vue';

export default {
    name: 'CommunityAccess',
    components: {
        // Components
    },

    setup() {
        return {
            success: ref(false),
            loading: ref(false)
        }
    },

    data() {
        return {
            token: this.$route.params.token,
        }
    },

    mounted() {
        this.joinCommunity(this.token)
    },

    methods: {
        async joinCommunity(token) {
            try {
                this.loading = true
                await this.$axios.put(`api/membership/join/${token}`)
                this.$toast.success("Membership added.")
                this.success = true;
            } catch (error) {
                this.$toast.error(error.response ?? error)
                this.success = false
            } finally {
                this.loading = false
            }
        },
    }
};
</script>
