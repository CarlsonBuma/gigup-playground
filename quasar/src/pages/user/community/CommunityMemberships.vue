<template>

    <PageWrapper :rendering="render">

        <!-- Header -->
        <template #nav>
            <q-tabs v-model="tab">
                <q-tab name="index" label="Manage" />
            </q-tabs>
            <q-separator class="w-100" />
        </template>

        <CardSimple 
            class="w-card-xl" 
            title="Active Memberships:"
        >
            <q-list separator>
                <!-- Empty -->
                <q-item v-if="memberships.length === 0">
                    <q-item-section>
                        <NoData 
                            text="No active participation" 
                            cta="Add a new membership using a community link or QR code."
                        />
                    </q-item-section>
                </q-item>

                <!-- membership List -->
                <q-item 
                    v-else
                    v-for="membership, index in memberships" 
                    :key="index" 
                    clickable  
                >
                    <q-item-section class="q-py-md">
                        
                        <!-- Details --> 
                        <q-item-label lines="1">{{ membership.name }}</q-item-label>
                        <q-item-label lines="3" class="q-pt-xs" caption>{{ membership.description }}</q-item-label>

                        <!-- Stats -->
                        <div class="row items-center justify-between no-wrap q-pt-md">

                            <!-- Upcomming Events -->
                            <div class="row items-center">
                                <q-icon name="share_location" color="primary" class="q-mr-sm" size="18px" />
                                <q-skeleton type="text" width="30px" />
                            </div>

                            <!-- Settings -->
                            <div class="row items-center">
                                <q-btn-dropdown 
                                    color="grey"
                                    dense size="9px" outline
                                    dropdown-icon="settings"
                                >
                                    <q-list separator class="w-card-md">
                                        <q-item clickable>
                                            <q-item-section avatar>
                                                <q-toggle 
                                                    :disable="loading"
                                                    v-model="membership.privacy_enabled"
                                                    @click="setMembershipPrivacy(membership)"
                                                />
                                            </q-item-section>
                                            <q-item-section>
                                                <q-item-label overline>Privacy Mode</q-item-label>
                                                <q-item-label caption>
                                                    Participate quietly. 
                                                    No contact information will be shared.
                                                </q-item-label>
                                            </q-item-section>
                                        </q-item>
                                    
                                        <q-item 
                                            clickable v-close-popup
                                            @click="confimRemoveMembership(membership)"
                                        >
                                            <q-item-section avatar>
                                                <q-icon name="delete" class="q-mx-md" color="red" />
                                            </q-item-section>
                                            <q-item-section>
                                                <q-item-label overline>Remove</q-item-label>
                                            </q-item-section>
                                        </q-item>
                                    </q-list>
                                </q-btn-dropdown>
                            </div>

                            <!-- Memberships -->
                            <div class="row items-center">
                                <q-icon name="diversity_1" color="purple" class="q-mr-sm" size="18px" />
                                <span class="text-overline text-purple"><b>{{ membership.members }}</b></span>
                            </div>
                        </div>
                    </q-item-section>

                    <!-- QR Code -->
                    <q-item-section avatar>
                        <div class="q-mx-sm">
                            <q-btn 
                                :disable="!membership.is_public"
                                icon="qr_code" 
                                flat dense size="lg"
                                @click="shareCommunity(membership)" 
                            >
                                <q-tooltip v-if="!membership.is_public">Invitation only by owner.</q-tooltip>
                            </q-btn>
                        </div>
                    </q-item-section>
                </q-item>
            </q-list>
        </CardSimple>

        <!-- QR Code -->
        <DialogWrapper v-model="openDialog" v-if="selectedCommunity?.id">
            <QrCode 
                :redirect="redirectCommunityLink + selectedCommunity.access_token"
                cta="Help build this community and share it with your friends 🤖." 
            />
        </DialogWrapper>
    </PageWrapper>

</template>

<script>
import { ref, getCurrentInstance } from 'vue';
import QrCode from 'components/plugins/QrCode.vue';

export default {
    name: 'CommunityMemberships',
    components: {
        QrCode 
    },
    
    setup() {
        // Init
        const { proxy } = getCurrentInstance();
        const render = ref(false);
        const loading = ref(false)
        const tab = ref('index')

        // Redirects
        const redirectCommunityLink = proxy.$globals.redirects.communityQrCode

        // membership
        const openDialog = ref(false)
        const selectedCommunity = ref(null)
        const shareCommunity = (membership) => {
            selectedCommunity.value = membership
            openDialog.value = true
        }

        return {
            redirectCommunityLink,
            render,
            loading,
            tab,
            openDialog,
            selectedCommunity,
            shareCommunity
        }
    },

    data() {
        return {
            memberships: [],
        }
    },

    mounted() {
        this.loadMemberships();
    },  

    methods: {

        async loadMemberships() {
            try {
                this.render = true
                const response = await this.$axios.get('api/memberships')
                this.memberships = response.data.memberships
            } catch (error) {
                this.$toast.error(error.response ?? error)
            } finally {
                this.render = false
            }
        },

        async setMembershipPrivacy(membership) {
            try {
                this.$toast.load()
                this.loading = true
                await this.$axios.put(`api/membership/${membership.id}/set-privacy`, membership)
                this.$toast.success("Privacy updated.")
            } catch (error) {
                this.$toast.error(error.response ?? error)
            } finally {
                this.loading = false
            }
        },

        async removeMembership(membership) {
            try {
                this.$toast.load()
                await this.$axios.delete(`api/membership/${membership.id}`)
                this.$toast.success("Membership removed.")
                this.memberships = this.memberships.filter(
                    entry => entry.id !== membership.id
                );
            } catch (error) {
                this.$toast.error(error.response ?? error)
            }
        },

        confimRemoveMembership(membership) {
            this.$q.dialog({
                title: membership.name,
                message: 'Please confirm removal of membership.',
                cancel: true,
            }).onOk(() => {
                this.removeMembership(membership)
            })
        },
    }
};
</script>
